<?php

namespace App\Console\Commands;

use App\Support\Telegram;
use Illuminate\Console\Command;

class TelegramSetCommands extends Command
{
    protected $signature = 'telegram:set-commands';

    protected $description = 'Daftarkan daftar perintah (/start, /status, dll) supaya muncul rapi di menu "/" Telegram';

    public function handle(): int
    {
        $result = Telegram::setMyCommands();

        $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        if (($result['ok'] ?? false) === true) {
            $this->info('Daftar perintah berhasil didaftarkan. Buka chat bot, ketik "/" untuk melihat menunya.');
        } else {
            $this->error('Gagal mendaftarkan perintah. Pastikan TELEGRAM_BOT_TOKEN sudah benar.');
        }

        return self::SUCCESS;
    }
}
