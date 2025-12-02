<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Event;

class AntrianMakananController extends Controller
{
    /**
     * Halaman Antrian Makanan (admin / petugas)
     */
    public function index(Request $request)
    {
        // ====== FILTER ======
        $tanggalInput = $request->input('tanggal');
        $eventId      = $request->input('event_id');

        // kalau tidak ada tanggal di request, pakai hari ini
        $tanggal = $tanggalInput
            ? Carbon::parse($tanggalInput)
            : Carbon::today();

        // ====== DATA SEMENTARA (dummy) ======
        // Di sini nanti bisa kamu ganti dengan query ke database (meal_queues, events, dll)

        // Nomor antrian yang sedang aktif di layar kontrol
        $currentNumber = 'A001';

        // Ringkasan jumlah antrian
        $totalQueue     = 0;
        $servedQueue    = 0;
        $remainingQueue = 0;

        // List antrian (sementara kosong dulu)
        // kalau nanti pakai model, misal:
        // $queues = MealQueue::whereDate('tanggal', $tanggal)
        //     ->when($eventId, fn($q) => $q->where('event_id', $eventId))
        //     ->orderBy('nomor')
        //     ->get();
        $queues = collect(); // atau []

        // Info sesi makanan (sementara placeholder)
        $sessionInfo = [
            'event'     => '-',   // contoh nanti isi nama event dari DB
            'sesi'      => '-',   // contoh: "Sesi 1"
            'lokasi'    => '-',   // contoh: "Aula Utama"
            'waktu'     => '-',   // contoh: "12.00 - 13.00"
            'kapasitas' => 0,     // contoh: total peserta
        ];

        // Riwayat panggilan nomor antrian
        $history = collect(); // nanti bisa diisi dari tabel log / history antrian

        // Kalau kamu punya tabel events, ini bisa dipakai untuk dropdown "Semua Event"
        $events = Event::orderBy('name')->get();

        // Kirim semua data ke view antrian makanan
        return view('antrian-makanan.antrian-makanan', compact(
            'currentNumber',
            'totalQueue',
            'servedQueue',
            'remainingQueue',
            'queues',
            'sessionInfo',
            'history',
            'events',
            'tanggal',
            'eventId'
        ));
    }
}
