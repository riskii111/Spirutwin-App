<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolam_telegram_subscriber', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kolam_id')->constrained()->cascadeOnDelete();
            $table->foreignId('telegram_subscriber_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['kolam_id', 'telegram_subscriber_id'], 'kolam_subscriber_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolam_telegram_subscriber');
    }
};
