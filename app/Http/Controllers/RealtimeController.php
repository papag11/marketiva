<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Support\AppHealth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealtimeController extends Controller
{
    private const STREAM_RETRY_MS = 10000;
    private const STREAM_INTERVAL_SECONDS = 10;
    private const STREAM_MAX_SECONDS = 60 * 5;
    private const COUNTER_CACHE_SECONDS = 8;

    /**
     * Server-Sent Events stream for near real-time counters.
     * Enabled only on selected heavy pages so the rest of the app stays lighter.
     */
    public function stream(Request $request): StreamedResponse
    {
        $user = $request->user();

        $headers = [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ];

        return response()->stream(function () use ($user) {
            echo 'retry: ' . self::STREAM_RETRY_MS . "\n\n";
            @ob_flush();
            @flush();

            $startedAt = time();

            while ((time() - $startedAt) < self::STREAM_MAX_SECONDS) {
                if (connection_aborted()) {
                    break;
                }

                $payload = json_encode([
                    ...$this->counterPayload($user->id),
                    'ts' => now()->toIso8601String(),
                ]);

                echo "event: counters\n";
                echo "data: {$payload}\n\n";

                @ob_flush();
                @flush();
                sleep(self::STREAM_INTERVAL_SECONDS);
            }

            if (! connection_aborted()) {
                echo "event: bye\n";
                echo "data: {}\n\n";
                @ob_flush();
                @flush();
            }
        }, 200, $headers);
    }

    public function headerCounts(Request $request): JsonResponse
    {
        return response()->json($this->counterPayload($request->user()->id, includeCart: true));
    }

    private function counterPayload(int $userId, bool $includeCart = false): array
    {
        $payload = [
            'unread_notifications' => $this->cachedUnreadNotificationsCount($userId),
            'unread_messages' => $this->cachedUnreadConversationCount($userId),
        ];

        if ($includeCart) {
            $payload['cart_count'] = $this->cachedCartCount($userId);
        }

        return $payload;
    }

    private function cachedUnreadNotificationsCount(int $userId): int
    {
        if (! AppHealth::notificationsAvailable()) {
            return 0;
        }

        return (int) Cache::remember(
            "realtime:user:{$userId}:notif_count",
            now()->addSeconds(self::COUNTER_CACHE_SECONDS),
            function () use ($userId): int {
                try {
                    return (int) DB::table('notifications')
                        ->where('notifiable_type', 'App\\Models\\User')
                        ->where('notifiable_id', $userId)
                        ->whereNull('read_at')
                        ->count();
                } catch (\Throwable) {
                    return 0;
                }
            }
        );
    }

    private function cachedCartCount(int $userId): int
    {
        return (int) Cache::remember(
            "realtime:user:{$userId}:cart_count",
            now()->addSeconds(self::COUNTER_CACHE_SECONDS),
            function () use ($userId): int {
                try {
                    $cartId = Cart::query()
                        ->where('user_id', $userId)
                        ->value('id');

                    if (! $cartId) {
                        return 0;
                    }

                    return (int) DB::table('cart_items')
                        ->where('cart_id', $cartId)
                        ->sum('qty');
                } catch (\Throwable) {
                    return 0;
                }
            }
        );
    }

    private function cachedUnreadConversationCount(int $userId): int
    {
        if (! AppHealth::conversationsMessagingAvailable()) {
            return 0;
        }

        return (int) Cache::remember(
            "realtime:user:{$userId}:message_count",
            now()->addSeconds(self::COUNTER_CACHE_SECONDS),
            fn (): int => $this->unreadConversationCount($userId)
        );
    }

    private function unreadConversationCount(int $userId): int
    {
        $query = DB::table('conversations')
            ->leftJoin('conversation_reads', function ($join) use ($userId) {
                $join->on('conversation_reads.conversation_id', '=', 'conversations.id')
                    ->where('conversation_reads.user_id', '=', $userId);
            })
            ->leftJoin(DB::raw('(
                select m1.conversation_id, m1.sender_id, m1.created_at as last_msg_at
                from messages m1
                join (
                    select conversation_id, max(created_at) as created_at
                    from messages
                    group by conversation_id
                ) m2 on m1.conversation_id = m2.conversation_id and m1.created_at = m2.created_at
            ) lastmsg'), 'lastmsg.conversation_id', '=', 'conversations.id')
            ->where(function ($q) use ($userId) {
                $q->where('conversations.buyer_id', $userId)
                    ->orWhereExists(function ($sub) use ($userId) {
                        $sub->select(DB::raw(1))
                            ->from('shops')
                            ->whereColumn('shops.id', 'conversations.shop_id')
                            ->where('shops.user_id', $userId);
                    });
            })
            ->whereNotNull('conversations.last_message_at')
            ->whereRaw('conversations.last_message_at > COALESCE(conversation_reads.last_read_at, ?)', ['1970-01-01 00:00:00'])
            ->where(function ($q) use ($userId) {
                $q->whereNull('lastmsg.sender_id')
                    ->orWhere('lastmsg.sender_id', '<>', $userId);
            });

        return (int) $query->distinct('conversations.id')->count('conversations.id');
    }
}