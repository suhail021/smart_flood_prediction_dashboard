<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloodPrediction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sensors_data_id',
        'event',
        'type',
        'location',
        'risk_level',
        'added_at',
    ];

    protected $casts = [
        'added_at' => 'datetime',
    ];

    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sensorData()
    {
        return $this->belongsTo(SensorData::class, 'sensors_data_id');
    }

    // Scope للتوقعات الحرجة
    public function scopeCritical($query)
    {
        return $query->whereIn('risk_level', ['high', 'critical']);
    }

    // Scope للتوقعات الأخيرة
    public function scopeLatest($query, $limit = 10)
    {
        return $query->orderBy('added_at', 'desc')->limit($limit);
    }
}