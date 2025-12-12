<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Esp extends Model
{
    use HasFactory;

    protected $table = 'esps';
    protected $primaryKey = 'esp_id';

    protected $fillable = [
        'location',
        'status',
        'added_at',
    ];

    protected $casts = [
        'added_at' => 'datetime',
    ];

    // العلاقات
    public function sensors()
    {
        return $this->hasMany(Sensor::class, 'esp_id', 'esp_id');
    }

    public function sensorsData()
    {
        return $this->hasMany(SensorData::class, 'esp_id', 'esp_id');
    }

    // آخر بيانات مسجلة
    public function latestSensorData()
    {
        return $this->hasOne(SensorData::class, 'esp_id', 'esp_id')->latestOfMany('added_at');
    }
}