<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    // Kalau nama tabel di DB: "participants", bagian ini boleh dikosongkan
    protected $table = 'participants';

    protected $fillable = [
        'name',
        'email',
        'phone',
        // kolom lain yang kamu punya
    ];
}
