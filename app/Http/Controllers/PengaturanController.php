<?php

namespace App\Http\Controllers;

use App\Models\Kolam;
use App\Models\TelegramSubscriber;
use App\Support\Telegram;

class PengaturanController extends Controller
{
    public function index()
    {
        $kolams = Kolam::orderBy('kode')->get();
        $telegramConnected = Telegram::isConfigured();
        $telegramSubscribers = TelegramSubscriber::where('is_active', true)->count();

        return view('pengaturan', compact('kolams', 'telegramConnected', 'telegramSubscribers'));
    }
}
