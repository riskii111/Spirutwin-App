<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Telegram
{
    protected static function token(): ?string
    {
        return config('services.telegram.bot_token');
    }

    protected static function defaultChatId(): ?string
    {
        return config('services.telegram.chat_id');
    }

    /** Apakah bot token sudah diisi di .env (chat_id kini opsional, hanya fallback admin) */
    public static function isConfigured(): bool
    {
        return filled(self::token());
    }

    /** Kirim pesan teks (mendukung HTML sederhana: <b>, <i>) ke chat_id tertentu, default ke TELEGRAM_CHAT_ID.
     *  $buttons: array BARIS tombol inline, tiap baris berisi array tombol.
     *  Contoh 1 baris: [[['text' => 'Cek Kondisi', 'callback_data' => 'check_status']]]
     *  Contoh 2 baris (bertumpuk): [[['text'=>'Sudah Ditangani','callback_data'=>'ack:1']], [['text'=>'Cek Kondisi','callback_data'=>'check_status']]] */
    public static function sendMessage(string $text, ?string $chatId = null, ?array $buttons = null): bool
    {
        $token = self::token();
        $chatId = $chatId ?? self::defaultChatId();

        if (!$token || !$chatId) {
            Log::warning('Telegram::sendMessage dilewati: bot_token/chat_id belum dikonfigurasi.');
            return false;
        }

        $payload = [
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ];

        if ($buttons) {
            $payload['reply_markup'] = [
                'inline_keyboard' => $buttons,
            ];
        }

        try {
            $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/sendMessage", $payload);

            if (!$response->successful()) {
                Log::warning('Telegram sendMessage gagal', ['body' => $response->body()]);
            }

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('Telegram sendMessage error: ' . $e->getMessage());
            return false;
        }
    }

    /** Daftarkan daftar perintah bot supaya muncul di menu "/" Telegram (tampil rapi dengan deskripsi) */
    public static function setMyCommands(): array
    {
        $token = self::token();
        if (!$token) {
            return ['ok' => false, 'description' => 'TELEGRAM_BOT_TOKEN belum diisi.'];
        }

        $commands = [
            ['command' => 'start', 'description' => 'Mulai & daftar sebagai penerima notifikasi'],
            ['command' => 'status', 'description' => 'Cek kondisi kolam Anda saat ini'],
            ['command' => 'peringatan', 'description' => 'Lihat semua peringatan aktif'],
            ['command' => 'berhenti', 'description' => 'Berhenti menerima notifikasi otomatis'],
            ['command' => 'help', 'description' => 'Bantuan & daftar perintah'],
        ];

        $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/setMyCommands", [
            'commands' => $commands,
        ]);

        return $response->json() ?? [];
    }

    /** Hilangkan status "loading" pada tombol inline setelah ditekan user */
    public static function answerCallbackQuery(string $callbackQueryId, ?string $text = null): void
    {
        $token = self::token();
        if (!$token) {
            return;
        }

        try {
            Http::timeout(10)->post("https://api.telegram.org/bot{$token}/answerCallbackQuery", array_filter([
                'callback_query_id' => $callbackQueryId,
                'text' => $text,
            ]));
        } catch (\Throwable $e) {
            Log::error('Telegram answerCallbackQuery error: ' . $e->getMessage());
        }
    }

    /** Kirim pesan ke pengguna yang ditugaskan memegang kolam tertentu saja (+ fallback TELEGRAM_CHAT_ID jika diisi) */
    public static function sendToKolamSubscribers(\App\Models\Kolam $kolam, string $text, ?array $buttons = null): int
    {
        $token = self::token();
        if (!$token) {
            Log::warning('Telegram::sendToKolamSubscribers dilewati: bot_token belum dikonfigurasi.');
            return 0;
        }

        $sent = 0;
        $chatIds = $kolam->telegramSubscribers()->where('is_active', true)->pluck('chat_id');

        if (self::defaultChatId() && !$chatIds->contains(self::defaultChatId())) {
            $chatIds->push(self::defaultChatId());
        }

        foreach ($chatIds as $chatId) {
            if (self::sendMessage($text, $chatId, $buttons)) {
                $sent++;
            }
        }

        return $sent;
    }

    /** Kirim pesan yang sama ke SEMUA pengguna yang berlangganan (tabel telegram_subscribers) */
    public static function broadcastMessage(string $text, ?array $buttons = null): int
    {
        $token = self::token();
        if (!$token) {
            Log::warning('Telegram::broadcastMessage dilewati: bot_token belum dikonfigurasi.');
            return 0;
        }

        $sent = 0;
        $chatIds = \App\Models\TelegramSubscriber::where('is_active', true)->pluck('chat_id');

        // Fallback: kalau belum ada satupun subscriber, kirim ke TELEGRAM_CHAT_ID (chat admin) kalau diisi
        if ($chatIds->isEmpty() && self::defaultChatId()) {
            $chatIds = collect([self::defaultChatId()]);
        }

        foreach ($chatIds as $chatId) {
            if (self::sendMessage($text, $chatId, $buttons)) {
                $sent++;
            }
        }

        return $sent;
    }

    /** Daftarkan URL webhook ke Telegram supaya bot bisa menerima perintah dari user */
    public static function setWebhook(string $url): array
    {
        $token = self::token();
        if (!$token) {
            return ['ok' => false, 'description' => 'TELEGRAM_BOT_TOKEN belum diisi.'];
        }

        $response = Http::timeout(10)->post("https://api.telegram.org/bot{$token}/setWebhook", [
            'url' => $url,
        ]);

        return $response->json() ?? [];
    }

    /** Ambil update terbaru (berguna untuk mencari chat_id Anda sendiri) */
    public static function getUpdates(): array
    {
        $token = self::token();
        if (!$token) {
            return ['ok' => false, 'description' => 'TELEGRAM_BOT_TOKEN belum diisi.'];
        }

        $response = Http::timeout(10)->get("https://api.telegram.org/bot{$token}/getUpdates");

        return $response->json() ?? [];
    }
}
