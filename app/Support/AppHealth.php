<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AppHealth
{
    private static array $tableExists = [];

    public static function tableExists(string $table): bool
    {
        if (array_key_exists($table, self::$tableExists)) {
            return self::$tableExists[$table];
        }

        try {
            return self::$tableExists[$table] = Schema::hasTable($table);
        } catch (\Throwable) {
            return self::$tableExists[$table] = false;
        }
    }

    public static function notificationsAvailable(): bool
    {
        return self::tableExists('notifications');
    }

    public static function conversationsMessagingAvailable(): bool
    {
        return self::tableExists('conversations')
            && self::tableExists('conversation_reads')
            && self::tableExists('messages')
            && self::tableExists('shops');
    }

    public static function midtransReady(): bool
    {
        return (string) config('ilmishop.midtrans.server_key', '') !== ''
            && (string) config('ilmishop.midtrans.client_key', '') !== '';
    }

    public static function rajaOngkirReady(): bool
    {
        return (string) config('ilmishop.rajaongkir.key', '') !== '';
    }

    public static function agoraAudienceReady(): bool
    {
        return (string) config('services.agora.app_id', '') !== '';
    }

    public static function agoraHostReady(): bool
    {
        return (string) config('services.agora.app_id', '') !== ''
            && (string) config('services.agora.app_certificate', '') !== '';
    }

    public static function schedulerHeartbeatKey(string $command): string
    {
        return 'scheduler.heartbeat.' . $command;
    }

    public static function markSchedulerHeartbeat(string $command): void
    {
        Cache::forever(self::schedulerHeartbeatKey($command), now()->toISOString());
    }

    public static function schedulerLastRun(string $command): ?Carbon
    {
        $raw = Cache::get(self::schedulerHeartbeatKey($command));
        if (! $raw) {
            return null;
        }

        try {
            return Carbon::parse($raw);
        } catch (\Throwable) {
            return null;
        }
    }

    public static function schedulerIsFresh(string $command, int $maxAgeMinutes = 35): bool
    {
        $last = self::schedulerLastRun($command);
        if (! $last) {
            return false;
        }

        return $last->gte(now()->subMinutes($maxAgeMinutes));
    }
}