<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\MealQueue;
// pakai Attendance kalau kamu sudah punya model-nya
use App\Models\Attendance;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total event
        $totalEvents = Event::count();

        // Total peserta (kalau belum ada model Participant, set saja 0)
        $totalPeserta = class_exists(\App\Models\Participant::class)
            ? Participant::count()
            : 0;

        $today = Carbon::today();

        // Hadir & belum hadir hari ini (kalau belum ada model Attendance, set 0)
        if (class_exists(\App\Models\Attendance::class)) {
            $hadirHariIni = Attendance::whereDate('created_at', $today)
                ->where('status', 'hadir')
                ->count();

            $belumHadirHariIni = Attendance::whereDate('created_at', $today)
                ->where('status', 'belum_hadir')
                ->count();

            // Data untuk chart absensi 7 hari terakhir
            $labels = [];
            $datasetHadir = [];
            $datasetIzin = [];
            $datasetAlpha = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $hadir = Attendance::whereDate('created_at', $date)
                    ->where('status', 'hadir')
                    ->count();
                $izin = Attendance::whereDate('created_at', $date)
                    ->where('status', 'izin')
                    ->count();
                $alpha = Attendance::whereDate('created_at', $date)
                    ->where('status', 'alpha')
                    ->count();
                $labels[] = $date->format('d M');
                $datasetHadir[] = $hadir;
                $datasetIzin[] = $izin;
                $datasetAlpha[] = $alpha;
            }
        } else {
            $hadirHariIni = 0;
            $belumHadirHariIni = 0;
            $labels = [];
            $dataset = [];
        }

        // Total antrian makan aktif hari ini
        if (class_exists(\App\Models\MealQueue::class)) {
            $totalAntrianSaatIni = MealQueue::whereDate('created_at', $today)
                ->where('status', 'aktif')
                ->count();

            // Ambil 10 antrian aktif teratas untuk ditampilkan
            $antrianSekarang = MealQueue::whereDate('created_at', $today)
                ->where('status', 'aktif')
                ->orderBy('created_at')
                ->take(10)
                ->get();
        } else {
            $totalAntrianSaatIni = 0;
            $antrianSekarang = collect(); // Empty collection jika model tidak ada
        }

        // ====== DATA UNTUK TABEL EVENT AKTIF DI DASHBOARD ======
        // Sederhana saja: ambil 5 event terbaru
        $eventAktif = Event::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalEvents',
            'totalPeserta',
            'hadirHariIni',
            'belumHadirHariIni',
            'totalAntrianSaatIni',
            'eventAktif',      // <- PENTING: dikirim ke view
            'antrianSekarang', // <- TAMBAHKAN: untuk antrian aktif
            'labels',          // <- TAMBAHKAN: untuk chart
            'datasetHadir',    // <- TAMBAHKAN: untuk chart hadir
            'datasetIzin',     // <- TAMBAHKAN: untuk chart izin
            'datasetAlpha'     // <- TAMBAHKAN: untuk chart alpha
        ));
    }
}
