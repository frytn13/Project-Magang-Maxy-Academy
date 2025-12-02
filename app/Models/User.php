<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi (mass assign).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',      // <--- kolom role yang baru kita tambahkan
        'profile_photo',
        'phone',
        'birth_date',
        'address',
    ];

    /**
     * Kolom yang disembunyikan saat di-serialize.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting kolom.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birth_date' => 'date',
        // untuk Laravel 10 ke atas:
        'password' => 'hashed',
        // kalau ini bikin error di versi kamu, ganti jadi:
        // 'password' => 'string',
    ];

    /**
     * Relasi ke absensi (kalau nanti sudah ada model Attendance).
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relasi ke antrian makanan (kalau sudah ada model MealQueue).
     */
    public function mealQueues()
    {
        return $this->hasMany(MealQueue::class);
    }

    /**
     * Get the profile photo URL.
     */
    public function getProfilePhotoUrlAttribute()
    {
        return $this->profile_photo
            ? asset('storage/profile-photos/' . $this->profile_photo)
            : asset('assets/img/team-1.jpg'); // default avatar
    }
}
