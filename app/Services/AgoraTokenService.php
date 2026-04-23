<?php

namespace App\Services;

class AgoraTokenService
{
    const PRIV_JOIN_CHANNEL  = 1;
    const PRIV_PUBLISH_AUDIO = 2;
    const PRIV_PUBLISH_VIDEO = 3;
    const PRIV_PUBLISH_DATA  = 4;

    public function buildRtcToken(
        string $channel,
        int $uid = 0,
        string $role = 'audience',
        int $expireSec = 3600
    ): ?string {
        $appId = config('services.agora.app_id', '');
        $cert = config('services.agora.app_certificate', config('services.agora.certificate', ''));

        if (empty($appId) || empty($cert)) {
            return null;
        }

        $ts = time();
        $salt = random_int(1, 0x7fffffff);
        $expire = $ts + $expireSec;
        $uidStr = $uid === 0 ? '' : (string) $uid;

        $privileges = [self::PRIV_JOIN_CHANNEL => $expire];
        if ($role === 'host') {
            $privileges[self::PRIV_PUBLISH_AUDIO] = $expire;
            $privileges[self::PRIV_PUBLISH_VIDEO] = $expire;
            $privileges[self::PRIV_PUBLISH_DATA] = $expire;
        }

        $privPack = pack('v', count($privileges));
        foreach ($privileges as $key => $val) {
            $privPack .= pack('v', $key) . pack('V', $val);
        }

        $message = pack('V', $salt) . pack('V', $ts) . $privPack;
        $signature = hash_hmac('sha256', $appId . $channel . $uidStr . $message, $cert, true);
        $content = pack('v', strlen($signature)) . $signature . $message;

        $crcChannel = crc32($channel) & 0xffffffff;
        $crcUid = crc32($uidStr) & 0xffffffff;
        $header = pack('V', $crcChannel)
            . pack('V', $crcUid)
            . pack('v', strlen($content));

        return '006' . $appId . base64_encode($header . $content);
    }

    public static function channelName(int $liveId): string
    {
        return 'malikshop-live-' . $liveId;
    }
}