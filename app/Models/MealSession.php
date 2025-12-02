<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MealSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'jam_mulai',
        'jam_selesai',
        'is_active',
        'event_id',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function queues()
    {
        return $this->hasMany(MealQueue::class, 'session_id');
    }
}
