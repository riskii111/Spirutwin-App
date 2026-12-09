<?php

namespace App\Console\Commands;

use App\Support\Telegram;
use Illuminate\Console\Command;

class TelegramGetUpdates extends Command
{
    protected $signature = 'telegram:get-updates';

    protected $description = 'Ambil update terbaru dari bot Telegram (berguna untuk menemukan chat_id Anda)';

    public function handle(): int
    {
        $result = Telegram::getUpdates();

        $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $chatIds = collect($result['result'] ?? [])
            ->pluck('message.chat.id')
            ->filter()
            ->unique()
            ->values();

        if ($chatIds->isNotEmpty()) {
            $this->newLine();
            $this->info('chat_id yang ditemukan: ' . $chatIds->implode(', '));
            $this->line('Salin salah satu nilai di atas ke TELEGRAM_CHAT_ID di file .env.');
        } else {
            $this->warn('Belum ada chat_id ditemukan. Kirim pesan apa saja ke bot Anda dulu di Telegram, lalu jalankan perintah ini lagi.');
        }

        return self::SUCCESS;
    }
}
