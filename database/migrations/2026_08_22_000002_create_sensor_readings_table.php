<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kolam_id')->constrained()->cascadeOnDelete();
            $table->float('ph');
            $table->float('suhu');
            $table->float('cahaya');
            $table->float('kekeruhan');
            $table->float('tds');
            $table->float('biomassa')->nullable();
            $table->string('sumber')->default('sensor'); // sensor | simulator | seed
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->index(['kolam_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};
