<?php

namespace App\Console\Commands;

use App\Models\Kolam;
use App\Models\KolamAlertAcknowledgement;
use App\Models\KolamParamAlertState;
use App\Support\Telegram;
use App\Support\TelegramFormatter;
use Illuminate\Console\Command;

class TelegramCheckAlerts extends Command
{
    protected $signature = 'telegram:check-alerts';

    protected $description = 'Deteksi masalah per-parameter kolam secara real-time: notif langsung saat masalah baru muncul, diingatkan ulang tiap 5 menit selama belum ditangani, dan otomatis berhenti kalau parameternya sudah normal lagi.';

    /** Jarak minimal antar-pengingat untuk masalah yang sama & belum ditangani */
    protected const REMINDER_COOLDOWN_MINUTES = 5;

    public function handle(): int
    {
        if (!config('services.telegram.bot_token')) {
            $this->warn('Telegram belum dikonfigurasi. Isi TELEGRAM_BOT_TOKEN di file .env.');
            return self::SUCCESS;
        }

        $kolams = Kolam::orderBy('kode')->get();
        $now = now();
        $sent = 0;

        foreach ($kolams as $kolam) {
            $activeParams = $kolam->problems(); // misal: ['ph', 'suhu']

            $existingStates = KolamParamAlertState::where('kolam_id', $kolam->id)
                ->get()
                ->keyBy('param_key');

            // Parameter yang tadinya bermasalah tapi sekarang sudah normal -> hapus pelacakannya (dianggap selesai)
            foreach ($existingStates as $key => $state) {
                if (!in_array($key, $activeParams)) {
                    $state->delete();
                }
            }

            if (empty($activeParams)) {
                // Kolam ini sepenuhnya normal -> hapus juga tanda "sudah ditangani" supaya kalau kambuh dianggap kejadian baru
                KolamAlertAcknowledgement::where('kolam_id', $kolam->id)->delete();
                continue;
            }

            // Kalau kolam ini sudah ditandai "Sudah Ditangani", jangan kirim apapun dulu (tapi state parameter tetap dilacak di atas)
            if (KolamAlertAcknowledgement::where('kolam_id', $kolam->id)->exists()) {
                continue;
            }

            $adaYangBaru = false;
            $adaYangPerluDiingatkan = false;

            foreach ($activeParams as $key) {
                $state = $existingStates->get($key);

                if (!$state) {
                    // Parameter baru terdeteksi bermasalah -> catat & tandai perlu notif SEKARANG JUGA
                    KolamParamAlertState::create([
                        'kolam_id' => $kolam->id,
                        'param_key' => $key,
                        'detected_at' => $now,
                        'last_notified_at' => null,
                    ]);
                    $adaYangBaru = true;
                } elseif (
                    !$state->last_notified_at ||
                    $state->last_notified_at->diffInMinutes($now) >= self::REMINDER_COOLDOWN_MINUTES
                ) {
                    $adaYangPerluDiingatkan = true;
                }
            }

            if (!$adaYangBaru && !$adaYangPerluDiingatkan) {
                continue; // semua masalah sudah pernah dinotif & belum lewat 5 menit -> tunggu dulu
            }

            $buttons = [
                [['text' => '✅ Sudah Ditangani', 'callback_data' => "ack:{$kolam->id}"]],
                [['text' => '🔄 Cek Kondisi', 'callback_data' => 'check_status']],
            ];

            $label = $adaYangBaru ? '🚨 <b>MASALAH BARU TERDETEKSI</b>' : '🚨 <b>PENGINGAT PERINGATAN</b>';
            $text = "{$label}\n\n" . TelegramFormatter::laporanKesehatan($kolam);

            $sent += Telegram::sendToKolamSubscribers($kolam, $text, $buttons);

            // Reset cooldown untuk SEMUA parameter yang sedang aktif di kolam ini (1 notif mewakili semua masalah yang sedang berlangsung)
            KolamParamAlertState::where('kolam_id', $kolam->id)
                ->whereIn('param_key', $activeParams)
                ->update(['last_notified_at' => $now]);
        }

        $this->info("{$sent} notifikasi terkirim.");

        return self::SUCCESS;
    }
}
