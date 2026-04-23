<?php

namespace App\Http\Controllers;

use App\Models\LiveStream;
use App\Services\AgoraTokenService;
use App\Support\AppHealth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveStreamController extends Controller
{
    protected function ensureOperationalLive(LiveStream $live): void
    {
        $live->loadMissing('shop.user');

        abort_unless($live->shop && $live->shop->isOperational(), 404);
    }

    public function index()
    {
        $streams = LiveStream::with('shop.user')
            ->whereIn('status', ['scheduled', 'live'])
            ->whereHas('shop', fn ($q) => $q->publicVisible())
            ->orderByRaw("FIELD(status, 'live', 'scheduled')")
            ->orderByDesc('like_count')
            ->latest()
            ->paginate(12);

        return view('live.index', compact('streams'));
    }

    public function show(LiveStream $live)
    {
        $this->ensureOperationalLive($live);

        $live->load(['shop.user', 'products.images']);

        $comments = $live->comments()
            ->with('user')
            ->latest()
            ->limit(100)
            ->get();

        $userLiked = auth()->check()
            ? $live->isLikedBy(auth()->id())
            : false;

        return view('live.show', compact('live', 'comments', 'userLiked'));
    }

    public function active(): JsonResponse
    {
        $streams = LiveStream::with('shop.user')
            ->where('status', 'live')
            ->whereHas('shop', fn ($q) => $q->publicVisible())
            ->orderByDesc('like_count')
            ->latest()
            ->get();

        return response()->json($streams);
    }

    public function like(LiveStream $live): JsonResponse
    {
        $this->ensureOperationalLive($live);

        $userId = auth()->id();
        $existing = $live->likes()->where('user_id', $userId)->first();

        if ($existing) {
            $existing->delete();
            $live->decrement('like_count');
            $liked = false;
        } else {
            $live->likes()->create(['user_id' => $userId]);
            $live->increment('like_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'count' => $live->fresh()->like_count,
        ]);
    }

    public function share(LiveStream $live): JsonResponse
    {
        $this->ensureOperationalLive($live);

        $live->increment('share_count');

        return response()->json([
            'count' => $live->fresh()->share_count,
        ]);
    }

    public function comment(Request $request, LiveStream $live): JsonResponse
    {
        $this->ensureOperationalLive($live);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:300'],
        ]);

        $comment = $live->comments()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);

        return response()->json([
            'name' => auth()->user()->name,
            'body' => $comment->body,
            'created_at' => $comment->created_at->toISOString(),
        ]);
    }

    public function poll(LiveStream $live): JsonResponse
    {
        $this->ensureOperationalLive($live);

        $live->refresh();

        $since = request('since');

        $commentsQuery = $live->comments()->with('user');
        if ($since) {
            $commentsQuery->where('created_at', '>', $since);
        } else {
            $commentsQuery->latest()->limit(50);
        }

        $newComments = $commentsQuery
            ->latest('created_at')
            ->get()
            ->map(fn ($comment) => [
                'name' => $comment->user->name ?? 'Anonim',
                'body' => $comment->body,
                'created_at' => $comment->created_at->toISOString(),
            ]);

        $viewerCount = $live->status === 'live'
            ? $live->liveViewerCount()
            : 0;

        return response()->json([
            'status' => $live->status,
            'like_count' => (int) $live->like_count,
            'viewer_count' => $viewerCount,
            'share_count' => (int) $live->share_count,
            'comments' => $newComments,
            'scheduled_at' => optional($live->scheduled_at)->toISOString(),
        ]);
    }

    public function heartbeat(LiveStream $live, Request $request): JsonResponse
    {
        $this->ensureOperationalLive($live);

        if ($live->status !== 'live') {
            return response()->json([
                'viewer_count' => 0,
                'status' => $live->status,
            ]);
        }

        $token = $request->cookie('live_viewer_token');
        if (! $token) {
            $token = Str::uuid()->toString();
        }

        $viewerCount = $live->heartbeat($token);

        return response()->json([
            'viewer_count' => $viewerCount,
            'status' => $live->status,
        ])->cookie('live_viewer_token', $token, 60 * 24 * 7);
    }

    public function agoraToken(LiveStream $live, Request $request): JsonResponse
    {
        $this->ensureOperationalLive($live);

        if (! AppHealth::agoraAudienceReady()) {
            return response()->json([
                'message' => 'Live video belum dikonfigurasi. Isi AGORA_APP_ID terlebih dahulu.',
            ], 503);
        }

        $role = $request->query('role', 'audience');
        $uid = (int) $request->query('uid', 0);
        $channel = AgoraTokenService::channelName($live->id);

        $token = app(AgoraTokenService::class)->buildRtcToken($channel, $uid, $role);

        return response()->json([
            'appId' => config('services.agora.app_id', ''),
            'token' => $token,
            'channel' => $channel,
            'uid' => $uid,
        ]);
    }
}