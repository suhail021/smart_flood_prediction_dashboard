<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Alarm extends Model
{
    use HasFactory;

    protected $primaryKey = 'alarm_id';

    protected $fillable = [
        'user_id',
        'image',
        'location',
        'description',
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

    // Accessor للصورة
    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    // Event للحذف التلقائي للصورة
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($alarm) {
            if ($alarm->image) {
                Storage::delete($alarm->image);
            }
        });
    }
}