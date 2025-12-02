<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RekapanAbsensiController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari query string
        $start   = $request->input('start');
        $end     = $request->input('end');
        $eventId = $request->input('event_id');

        // Query dasar absensi
        $baseQuery = Attendance::query();

        if ($start) {
            $baseQuery->whereDate('created_at', '>=', $start);
        }

        if ($end) {
            $baseQuery->whereDate('created_at', '<=', $end);
        }

        if ($eventId) {
            // sesuaikan nama kolom kalau beda (misal event_id)
            $baseQuery->where('event_id', $eventId);
        }

        // Ringkasan angka
        $totalSemua = (clone $baseQuery)->count();
        $totalHadir = (clone $baseQuery)->where('status', 'hadir')->count();
        $totalIzin  = (clone $baseQuery)->where('status', 'izin')->count();
        $totalAlpha = (clone $baseQuery)->where('status', 'alpha')->count();

        $persenHadir = $totalSemua > 0
            ? round($totalHadir / $totalSemua * 100)
            : 0;

        // Jumlah event (boleh disesuaikan)
        $jumlahEvent = Event::count();

        // Data untuk dropdown filter event
        $eventsFilter = Event::orderBy('start_date', 'desc')->get();

        // Untuk sementara biar aman kita kosongkan dulu rekap per event & per peserta
        // (nanti bisa kamu isi sesuai struktur tabelmu)
        $rekapEvents  = collect();
        $rekapPeserta = collect();

        // Log absensi terbaru (10 data terakhir)
        $logAbsensi = (clone $baseQuery)
            ->latest()
            ->limit(10)
            ->get();

        // Label periode (untuk ditampilkan di kartu)
        if ($start || $end) {
            $periode = trim(
                ($start ? Carbon::parse($start)->format('d/m/Y') : '') .
                ' - ' .
                ($end ? Carbon::parse($end)->format('d/m/Y') : '')
            );
        } else {
            $periode = 'Semua waktu';
        }

        return view('rekapan-absensi.index', compact(
            'totalSemua',
            'totalHadir',
            'totalIzin',
            'totalAlpha',
            'persenHadir',
            'jumlahEvent',
            'eventsFilter',
            'rekapEvents',
            'rekapPeserta',
            'logAbsensi',
            'periode'
        ));
    }
}
