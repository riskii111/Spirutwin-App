<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kolam;
use App\Models\TelegramSubscriber;
use App\Support\Alerts;
use App\Support\Telegram;
use App\Support\TelegramFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TelegramWebhookController extends Controller
{
    protected const BTN_CHECK_STATUS = 'check_status';
    protected const BTN_LABEL = '🔄 Cek Kondisi Saat Ini';

    /** Endpoint yang didaftarkan sebagai webhook Telegram (lihat: php artisan telegram:set-webhook) */
    public function handle(Request $request): JsonResponse
    {
        if ($request->has('callback_query')) {
            return $this->handleCallbackQuery($request);
        }

        $message = $request->input('message');
        $text = trim((string) ($message['text'] ?? ''));
        $chat = $message['chat'] ?? null;
        $chatId = $chat['id'] ?? null;

        if ($text === '' || !$chatId) {
            return response()->json(['ok' => true]);
        }

        [$command, $arg] = array_pad(explode(' ', $text, 2), 2, null);
        $command = strtolower(explode('@', $command)[0]); // buang @namabot kalau ada
        $arg = $arg ? trim($arg) : null;

        $reply = match (true) {
            $command === '/start' => $this->subscribe($chat),
            in_array($command, ['/stop', '/berhenti']) => $this->unsubscribe((string) $chatId),
            $command === '/help' => $this->help(),
            in_array($command, ['/status', '/kolam']) && !$arg => $this->statusForSubscriber((string) $chatId),
            in_array($command, ['/status', '/kolam']) && $arg => $this->kolamDetail($arg),
            in_array($command, ['/alert', '/peringatan']) => $this->activeAlerts(),
            default => "🤔 Perintah tidak dikenali.\nKetik /help untuk melihat daftar perintah, atau tekan tombol di bawah.",
        };

        // Tombol "Cek Kondisi Saat Ini" selalu nempel di setiap balasan bot, biar tidak perlu ketik ulang perintah
        Telegram::sendMessage($reply, (string) $chatId, $this->checkStatusButton());

        return response()->json(['ok' => true]);
    }

    /** Menangani penekanan tombol inline (Cek kondisi / Sudah ditangani) */
    protected function handleCallbackQuery(Request $request): JsonResponse
    {
        $callback = $request->input('callback_query');
        $callbackId = $callback['id'] ?? null;
        $data = $callback['data'] ?? null;
        $chatId = $callback['message']['chat']['id'] ?? null;
        $fromName = $callback['from']['first_name'] ?? null;

        if ($data === self::BTN_CHECK_STATUS && $chatId) {
            if ($callbackId) {
                Telegram::answerCallbackQuery($callbackId, 'Memuat data terbaru…');
            }
            Telegram::sendMessage($this->statusForSubscriber((string) $chatId), (string) $chatId, $this->checkStatusButton());
        } elseif (is_string($data) && str_starts_with($data, 'ack:')) {
            $kolamId = (int) substr($data, 4);
            $kolam = Kolam::find($kolamId);

            if ($kolam) {
                \App\Models\KolamAlertAcknowledgement::updateOrCreate(
                    ['kolam_id' => $kolam->id],
                    ['acknowledged_by' => $fromName, 'acknowledged_at' => now()]
                );

                if ($callbackId) {
                    Telegram::answerCallbackQuery($callbackId, "✅ {$kolam->nama} ditandai sudah ditangani.");
                }
                if ($chatId) {
                    Telegram::sendMessage(
                        "✅ <b>{$kolam->nama}</b> ditandai sudah ditangani.\n\nNotifikasi untuk kolam ini akan berhenti sampai kondisinya berubah lagi (membaik lalu bermasalah ulang).",
                        (string) $chatId,
                        $this->checkStatusButton()
                    );
                }
            } elseif ($callbackId) {
                Telegram::answerCallbackQuery($callbackId, 'Kolam tidak ditemukan.');
            }
        } elseif ($callbackId) {
            Telegram::answerCallbackQuery($callbackId);
        }

        return response()->json(['ok' => true]);
    }

    protected function checkStatusButton(): array
    {
        return [[['text' => self::BTN_LABEL, 'callback_data' => self::BTN_CHECK_STATUS]]];
    }

    /** Daftarkan chat ini sebagai penerima notifikasi otomatis */
    protected function subscribe(array $chat): string
    {
        TelegramSubscriber::updateOrCreate(
            ['chat_id' => (string) $chat['id']],
            [
                'username' => $chat['username'] ?? null,
                'first_name' => $chat['first_name'] ?? null,
                'is_active' => true,
            ]
        );

        $sapaan = $chat['first_name'] ? ", {$chat['first_name']}" : '';

        return "👋 Halo{$sapaan}, saya <b>SPIRUTWIN Bot</b> 🌿\n\n"
            . "Saya akan memantau kondisi kolam Spirulina Anda dan mengirim notifikasi otomatis <b>hanya untuk kolam yang Anda pegang</b>, kapan pun parameternya menyimpang dari rentang ideal.\n\n"
            . "📋 <b>Perintah yang tersedia:</b>\n"
            . "/status — cek kondisi kolam Anda sekarang\n"
            . "/peringatan — lihat semua peringatan aktif\n"
            . "/berhenti — berhenti terima notifikasi\n"
            . "/help — bantuan\n\n"
            . "Ketik \"/\" kapan saja untuk melihat menu perintah, atau tinggal pakai tombol di bawah 👇";
    }

    /** Berhenti berlangganan notifikasi otomatis (tetap bisa pakai perintah lain) */
    protected function unsubscribe(string $chatId): string
    {
        TelegramSubscriber::where('chat_id', $chatId)->update(['is_active' => false]);

        return "🔕 Anda sudah berhenti menerima notifikasi otomatis.\n\nKirim /start kapan saja untuk berlangganan lagi.";
    }

    protected function help(): string
    {
        return "📋 <b>Bantuan SPIRUTWIN Bot</b>\n"
            . "━━━━━━━━━━━━━━━━━━━\n\n"
            . "/status — kondisi kolam Anda saat ini\n"
            . "/kolam K01 — detail kolam tertentu (ganti K01 dengan kode kolam)\n"
            . "/peringatan — daftar semua peringatan yang sedang aktif\n"
            . "/berhenti — berhenti menerima notifikasi otomatis\n"
            . "/start — mulai lagi / daftar ulang\n\n"
            . "💡 Tips: tekan tombol \"" . self::BTN_LABEL . "\" di bawah pesan bot kapan saja untuk cek cepat tanpa perlu mengetik.";
    }

    /** Laporan kesehatan kolam yang di-assign KHUSUS untuk chat ini. Kalau belum di-assign kolam apapun, tampilkan semua (mis. admin). */
    protected function statusForSubscriber(string $chatId): string
    {
        $subscriber = TelegramSubscriber::where('chat_id', $chatId)->first();
        $kolams = $subscriber?->kolam ? collect([$subscriber->kolam]) : collect();

        if ($kolams->isEmpty()) {
            $kolams = Kolam::orderBy('kode')->get();

            if ($kolams->isEmpty()) {
                return 'Belum ada data kolam di sistem.';
            }

            $prefix = "ℹ️ Anda belum ditugaskan ke kolam tertentu oleh admin. Berikut semua kolam yang ada:\n\n";
        } else {
            $prefix = '';
        }

        return $prefix . TelegramFormatter::laporanBanyakKolam($kolams);
    }

    protected function kolamDetail(string $kode): string
    {
        $kolam = Kolam::whereRaw('UPPER(kode) = ?', [strtoupper(trim($kode))])->first();

        if (!$kolam) {
            return "❌ Kolam dengan kode \"{$kode}\" tidak ditemukan.\nCoba /status untuk melihat kolam yang Anda pegang.";
        }

        return TelegramFormatter::laporanKesehatan($kolam);
    }

    protected function activeAlerts(): string
    {
        $kolams = Kolam::orderBy('kode')->get();
        $alerts = Alerts::all($kolams);

        if ($alerts->isEmpty()) {
            return "✅ <b>Tidak ada peringatan aktif</b>\n\nSemua kolam dalam kondisi optimal. 🌿";
        }

        $lines = $alerts->map(fn ($a) => "⚠️ <b>{$a['kolam']->nama}</b> ({$a['kolam']->kode})\n{$a['message']}\nNilai: <b>{$a['value']}</b> · Ideal: {$a['ideal']}");

        return "🚨 <b>Peringatan Aktif (" . $alerts->count() . ")</b>\n"
            . "━━━━━━━━━━━━━━━━━━━\n\n"
            . $lines->implode("\n\n");
    }
}
