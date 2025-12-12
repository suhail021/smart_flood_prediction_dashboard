<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id('sensor_id');
            $table->foreignId('esp_id')->constrained('esps', 'esp_id')->onDelete('cascade');
            $table->enum('type', ['water_level', 'water_speed', 'rainfall', 'slope'])->default('water_level');
            $table->enum('status', ['online', 'offline', 'error'])->default('online');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};