<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('esp_id')->constrained('esps', 'esp_id')->onDelete('cascade');
            $table->decimal('water_lvl', 8, 2)->nullable()->comment('مستوى الماء بالسنتيمتر');
            $table->decimal('water_speed', 8, 2)->nullable()->comment('سرعة الماء م/ث');
            $table->decimal('slope', 8, 2)->nullable()->comment('درجة الانحدار');
            $table->decimal('rainfall', 8, 2)->nullable()->comment('معدل الأمطار مم/ساعة');
            $table->timestamp('added_at')->useCurrent();
            $table->timestamps();
            
            // فهرس للبحث السريع
            $table->index(['esp_id', 'added_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors_data');
    }
};