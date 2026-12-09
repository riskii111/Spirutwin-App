<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kolam_alert_acknowledgements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kolam_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('acknowledged_by')->nullable();
            $table->timestamp('acknowledged_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kolam_alert_acknowledgements');
    }
};
