<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LayarAntrianController extends Controller
{
    public function index()
    {
        $currentNumber = 'A001';

        $nextNumbers = [
            'A002',
            'A003',
            'A004',
        ];

        $sessionInfo = [
            'event'     => '-',
            'sesi'      => '-',
            'lokasi'    => '-',
            'waktu'     => '-',
            'kapasitas' => 0,
        ];

        $history = [
            // isi kalau perlu
        ];

        // ⬅️ ini yang penting: sesuaikan dengan folder & nama file blade
        return view('antrian.layar', compact(
            'currentNumber',
            'nextNumbers',
            'sessionInfo',
            'history'
        ));
    }
}
