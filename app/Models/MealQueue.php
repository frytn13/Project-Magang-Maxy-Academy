<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class MealQueue extends Model
{
    use HasFactory;

    // (opsional, hanya untuk memperjelas; bisa dihapus kalau nama tabel sudah sama)
    protected $table = 'meal_queues';

    protected $fillable = [
        'user_id',       // id peserta / user yang ngantri
        'event_id',      // event yang terkait
        'meal_session',  // sesi makan (pagi/siang/malam, dll)
        'status',        // contoh: aktif, selesai, batal
        'meal_time',     // jam panggilan makan
    ];

    protected $casts = [
        'meal_time' => 'datetime',
    ];

    /**
     * Relasi ke Peserta/User (sesuaikan dengan model yang kamu pakai).
     * Kalau nama model-nya Participant:
     */
    public function participant()
    {
        return $this->belongsTo(Participant::class, 'user_id');
    }

    /**
     * Relasi ke Event
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Scope: data antrian untuk hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope: hanya antrian yang masih aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
