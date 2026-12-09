<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolams', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();     // K01, K02, ...
            $table->string('nama');                    // Kolam 01
            $table->string('device_id');                // ESP32-01
            $table->float('ph')->default(9);
            $table->float('suhu')->default(28);
            $table->float('cahaya')->default(2000);
            $table->float('kekeruhan')->default(12);
            $table->float('tds')->default(1350);
            $table->float('biomassa')->default(1.2);
            $table->string('prediksi_panen')->nullable(); // "2-3 hari"
            $table->json('prediksi_biomassa')->nullable(); // array proyeksi 5 hari
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolams');
    }
};
