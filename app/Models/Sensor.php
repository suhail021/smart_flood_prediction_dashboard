<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model
{
    use HasFactory;

    protected $primaryKey = 'sensor_id';

    protected $fillable = [
        'esp_id',
        'type',
        'status',
    ];

    // العلاقات
    public function esp()
    {
        return $this->belongsTo(Esp::class, 'esp_id', 'esp_id');
    }

    // Scope للحساسات النشطة فقط
    public function scopeOnline($query)
    {
        return $query->where('status', 'online');
    }
}