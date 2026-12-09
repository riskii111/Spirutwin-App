<?php

namespace App\Support;

use App\Models\Kolam;
use Illuminate\Support\Facades\Cache;

class TelegramAlertNotifier
{
    protected const COOLDOWN_MINUTES = 5;

    public static function checkAndNotify(Kolam $kolam): int
    {
        $problems = $kolam->problems();
        $cacheKey = "telegram_alert_state:{$kolam->id}";

        if (empty($problems)) {
            Cache::forget($cacheKey);
            return 0;
        }

        sort($problems);
        $cached = Cache::get($cacheKey);

        $masalahSamaMasihBerlangsung = $cached && $cached['problems'] === $problems;

        if ($masalahSamaMasihBerlangsung) {
            if (now()->diffInMinutes($cached['notified_at']) < self::COOLDOWN_MINUTES) {
                return 0;
            }
        }

        $buttons = [
            [['text' => '✅ Sudah Ditangani', 'callback_data' => "ack:{$kolam->id}"]],
            [['text' => '🔄 Cek Kondisi', 'callback_data' => 'check_status']],
        ];

        $text = "🚨 <b>PERINGATAN OTOMATIS</b>\n\n" . TelegramFormatter::laporanKesehatan($kolam);
        $sent = Telegram::sendToKolamSubscribers($kolam, $text, $buttons);

        if ($sent > 0) {
            Cache::put($cacheKey, [
                'problems' => $problems,
                'notified_at' => now(),
            ], now()->addMinutes(self::COOLDOWN_MINUTES));
        }

        return $sent;
    }
}