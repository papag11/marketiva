<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\LiveStream;
use App\Models\Product;
use App\Services\AgoraTokenService;
use App\Support\AppHealth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveStreamController extends Controller
{
    public function index()
    {
        $shopId  = auth()->user()->shop->id;
        $streams = LiveStream::where('shop_id', $shopId)->latest()->paginate(10);

        return view('seller.live.index', compact('streams'));
    }

    public function create()
    {
        $shopId   = auth()->user()->shop->id;
        $products = Product::where('shop_id', $shopId)
            ->where('is_active', true)
            ->latest()
            ->limit(200)
            ->get();

        return view('seller.live.create', compact('products'));
    }

    public function store(Request $request)
    {
        $shopId = auth()->user()->shop->id;

        $data = $request->validate([
            'title'         => ['required', 'string', 'max:180'],
            'description'   => ['nullable', 'string', 'max:2000'],
            'scheduled_at'  => ['nullable', 'date'],
            'thumbnail'     => ['nullable', 'image', 'max:3072'],
            'product_ids'   => ['nullable', 'array'],
            'product_ids.*' => ['integer'],
        ]);

        $stream = LiveStream::create([
            'shop_id'        => $shopId,
            'title'          => $data['title'],
            'description'    => $data['description'] ?? null,
            'scheduled_at'   => $data['scheduled_at'] ?? null,
            'status'         => 'scheduled',
            'thumbnail_path' => $request->file('thumbnail')
                ? $request->file('thumbnail')->store('live-thumbnails', 'public')
                : null,
        ]);

        $this->syncProducts($stream, $shopId, $data['product_ids'] ?? []);

        return redirect()
            ->route('seller.live.show', $stream)
            ->with('success', 'Live stream berhasil dibuat. Mulai live dari halaman ini.');
    }

    public function show(LiveStream $live)
    {
        abort_if($live->shop_id !== auth()->user()->shop->id, 403);

        $shopId = auth()->user()->shop->id;

        $live->load('products.images');

        $products = Product::where('shop_id', $shopId)
            ->where('is_active', true)
            ->latest()
            ->limit(200)
            ->get();

        $selectedIds = $live->products->pluck('id')->toArray();

        return view('seller.live.show', compact('live', 'products', 'selectedIds'));
    }

    public function updateStatus(Request $request, LiveStream $live)
    {
        abort_if($live->shop_id !== auth()->user()->shop->id, 403);

        $data   = $request->validate([
            'status' => ['required', 'in:draft,scheduled,live,ended'],
        ]);

        $target = $data['status'] === 'draft' ? 'scheduled' : $data['status'];

        // Mode tugas/demo:
        // cukup wajib AGORA_APP_ID.
        // AGORA_APP_CERTIFICATE tidak dipaksa.
        if ($target === 'live' && ! AppHealth::agoraAudienceReady()) {
            return back()->with('error', 'Live belum siap. Isi AGORA_APP_ID terlebih dahulu.');
        }

        $payload = ['status' => $target];

        if ($target === 'live' && ! $live->started_at) {
            $payload['started_at'] = now();
            $payload['ended_at'] = null;
        }

        if ($target === 'ended' && ! $live->ended_at) {
            $payload['ended_at'] = now();
        }

        if ($target === 'scheduled') {
            $payload['ended_at'] = null;
        }

        $live->update($payload);

        $message = 'Status live stream diperbarui.';
        if ($target === 'live' && ! AppHealth::agoraHostReady()) {
            $message = 'Status live diubah ke LIVE. Sistem sedang memakai mode demo tanpa certificate.';
        }

        return back()->with('success', $message);
    }

    public function updateProducts(Request $request, LiveStream $live)
    {
        abort_if($live->shop_id !== auth()->user()->shop->id, 403);

        $data = $request->validate([
            'product_ids'   => ['nullable', 'array'],
            'product_ids.*' => ['integer'],
        ]);

        $this->syncProducts($live, $live->shop_id, $data['product_ids'] ?? []);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diperbarui.',
            ]);
        }

        return back()->with('success', 'Produk live berhasil diperbarui.');
    }

    public function poll(LiveStream $live): JsonResponse
    {
        abort_if($live->shop_id !== auth()->user()->shop->id, 403);

        $live->refresh();

        return response()->json([
            'status'       => $live->status,
            'like_count'   => (int) $live->like_count,
            'share_count'  => (int) $live->share_count,
            'viewer_count' => $live->status === 'live' ? $live->liveViewerCount() : 0,
            'scheduled_at' => optional($live->scheduled_at)->toISOString(),
            'started_at'   => optional($live->started_at)->toISOString(),
        ]);
    }

    public function agoraToken(LiveStream $live, Request $request): JsonResponse
    {
        abort_if($live->shop_id !== auth()->user()->shop->id, 403);

        // Mode tugas/demo:
        // cukup AGORA_APP_ID, token boleh null jika certificate belum ada.
        if (! AppHealth::agoraAudienceReady()) {
            return response()->json([
                'message' => 'Live belum siap. Isi AGORA_APP_ID terlebih dahulu.',
            ], 503);
        }

        $role = $request->query('role', 'host');
        $uid = (int) $request->query('uid', 0);
        $channel = AgoraTokenService::channelName($live->id);

        // Jika certificate kosong, service akan mengembalikan null.
        // Itu dipakai sebagai demo mode tanpa token/certificate.
        $token = app(AgoraTokenService::class)->buildRtcToken($channel, $uid, $role);

        return response()->json([
            'appId'      => config('services.agora.app_id', ''),
            'token'      => $token,
            'channel'    => $channel,
            'uid'        => $uid,
            'demo_mode'  => ! AppHealth::agoraHostReady(),
            'host_ready' => AppHealth::agoraHostReady(),
        ]);
    }

    private function syncProducts(LiveStream $stream, int $shopId, array $ids): void
    {
        $productIds = Product::where('shop_id', $shopId)
            ->whereIn('id', $ids)
            ->pluck('id')
            ->values();

        $attach = [];
        foreach ($productIds as $i => $pid) {
            $attach[$pid] = ['sort_order' => $i];
        }

        $stream->products()->sync($attach);
    }
}