<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'name',
        'email',
        'password',
        'phone_number',
        'role',
        'joined_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'joined_at' => 'datetime',
    ];

    // العلاقات
    public function alarms()
    {
        return $this->hasMany(Alarm::class);
    }

    public function floodPredictions()
    {
        return $this->hasMany(FloodPrediction::class);
    }

    // Accessor للاسم الكامل
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}