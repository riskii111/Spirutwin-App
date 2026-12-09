<?php

namespace App\Console\Commands;

use App\Support\Telegram;
use Illuminate\Console\Command;

class TelegramSetWebhook extends Command
{
    protected $signature = 'telegram:set-webhook {url : URL HTTPS publik ke aplikasi, misal dari ngrok, tanpa trailing slash}';

    protected $description = 'Daftarkan webhook Telegram supaya bot bisa menerima & membalas perintah (/status, /kolam, dll)';

    public function handle(): int
    {
        $base = rtrim($this->argument('url'), '/');
        $webhookUrl = $base . '/api/telegram/webhook';

        $result = Telegram::setWebhook($webhookUrl);

        $this->line("Mendaftarkan webhook ke: {$webhookUrl}");
        $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        if (($result['ok'] ?? false) === true) {
            $this->info('Webhook berhasil didaftarkan. Coba kirim /start ke bot Anda di Telegram.');
        } else {
            $this->error('Gagal mendaftarkan webhook. Pastikan URL bisa diakses publik lewat HTTPS (contoh: ngrok).');
        }

        return self::SUCCESS;
    }
}
