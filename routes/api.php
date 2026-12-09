<?php

use App\Http\Controllers\Api\RealtimeController;
use App\Http\Controllers\Api\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/realtime', [RealtimeController::class, 'latest'])->name('api.realtime');

Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('api.telegram.webhook');
