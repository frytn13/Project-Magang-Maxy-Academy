<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\MealSession;
use App\Models\MealQueue;
use Carbon\Carbon;

class SesiMakananController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', now()->format('Y-m-d'));
        $eventId = $request->get('event_id');

        // Query sessions based on event filter
        $sessionsQuery = MealSession::query();
        if ($eventId) {
            $sessionsQuery->where('event_id', $eventId);
        }
        $sessions = $sessionsQuery->get()->map(function ($session) use ($tanggal, $eventId) {
            // Calculate total_scan for each session
            $scanQuery = MealQueue::where('meal_session', $session->kode)
                ->whereDate('meal_time', $tanggal);
            if ($eventId) {
                $scanQuery->where('event_id', $eventId);
            }
            $session->total_scan = $scanQuery->count();
            return $session;
        });

        // Query participants for the selected date and event
        $participantsQuery = MealQueue::with('user')
            ->whereDate('meal_time', $tanggal);
        if ($eventId) {
            $participantsQuery->where('event_id', $eventId);
        }
        $participants = $participantsQuery->get()->map(function ($queue) {
            return (object) [
                'nama' => $queue->user->name ?? 'Unknown',
                'nim' => $queue->user->nim ?? $queue->user->id,
                'email' => $queue->user->email ?? '-',
                'scan_time_formatted' => $queue->meal_time ? Carbon::parse($queue->meal_time)->format('H:i:s') : '-',
                'status_makan' => $queue->status === 'sudah' ? 'sudah' : 'belum'
            ];
        });

        // Calculate stats
        $totalSudahAmbil = $participants->where('status_makan', 'sudah')->count();
        $totalBelumAmbil = $participants->where('status_makan', 'belum')->count();
        $totalPeserta = $participants->count();
        $persentaseMakan = $totalPeserta > 0 ? round(($totalSudahAmbil / $totalPeserta) * 100) : 0;

        // Event options
        $eventOptions = Event::select('id', 'name')->get();

        return view('sesi-makanan.index', compact(
            'sessions',
            'participants',
            'totalSudahAmbil',
            'totalBelumAmbil',
            'persentaseMakan',
            'eventOptions',
            'tanggal'
        ));
    }
}
