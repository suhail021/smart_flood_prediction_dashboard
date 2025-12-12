<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensors_data';

    protected $fillable = [
        'esp_id',
        'water_lvl',
        'water_speed',
        'slope',
        'rainfall',
        'added_at',
    ];

    protected $casts = [
        'water_lvl' => 'decimal:2',
        'water_speed' => 'decimal:2',
        'slope' => 'decimal:2',
        'rainfall' => 'decimal:2',
        'added_at' => 'datetime',
    ];

    // العلاقات
    public function esp()
    {
        return $this->belongsTo(Esp::class, 'esp_id', 'esp_id');
    }

    public function floodPrediction()
    {
        return $this->hasOne(FloodPrediction::class, 'sensors_data_id');
    }

    // Scope لآخر 24 ساعة
    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('added_at', '>=', now()->subHours($hours));
    }
}