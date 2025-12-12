<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flood_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sensors_data_id')->constrained('sensors_data')->onDelete('cascade');
            $table->string('event');
            $table->enum('type', ['warning', 'alert', 'critical', 'safe'])->default('safe');
            $table->string('location');
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->timestamp('added_at')->useCurrent();
            $table->timestamps();
            
            // فهرس للبحث السريع
            $table->index(['risk_level', 'added_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flood_predictions');
    }
};