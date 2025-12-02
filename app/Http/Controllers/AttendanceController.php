<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::orderBy('start_date', 'desc')->get();

        $selectedEventId = $request->get('event_id');
        $selectedDate    = $request->get('date', Carbon::today()->toDateString());
        $search          = $request->get('search');

        // query dasar absensi hari itu
        $baseQuery = Attendance::with(['user', 'event'])
            ->when($selectedEventId, function ($q) use ($selectedEventId) {
                $q->where('event_id', $selectedEventId);
            })
            ->whereDate('created_at', $selectedDate)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('user', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });

        // data untuk tabel
        $attendances = (clone $baseQuery)
            ->orderBy('created_at', 'asc')
            ->paginate(20)
            ->withQueryString();

        // ringkasan angka
        $totalSemua   = (clone $baseQuery)->count();
        $totalHadir   = (clone $baseQuery)->where('status', 'hadir')->count();
        $totalIzin    = (clone $baseQuery)->where('status', 'izin')->count();
        $totalAlpha   = $totalSemua - $totalHadir - $totalIzin;

        return view('absensi-kehadiran.index', [
            'events'          => $events,
            'attendances'     => $attendances,
            'selectedEventId' => $selectedEventId,
            'selectedDate'    => $selectedDate,
            'search'          => $search,
            'totalSemua'      => $totalSemua,
            'totalHadir'      => $totalHadir,
            'totalIzin'       => $totalIzin,
            'totalAlpha'      => $totalAlpha,
        ]);
    }
}
