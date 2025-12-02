<?php

namespace App\Http\Controllers;

use App\Models\MealQueue;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanKonsumsiController extends Controller
{
    public function index(Request $request)
    {
        // Filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $eventId = $request->input('event_id');
        $participantId = $request->input('participant_id');
        $mealSession = $request->input('meal_session');

        // Base query for meal queues
        $mealQuery = MealQueue::with(['participant', 'event']);

        // Apply filters
        if ($startDate) {
            $mealQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $mealQuery->whereDate('created_at', '<=', $endDate);
        }

        if ($eventId) {
            $mealQuery->where('event_id', $eventId);
        }

        if ($participantId) {
            $mealQuery->where('user_id', $participantId);
        }

        if ($mealSession) {
            $mealQuery->where('meal_session', $mealSession);
        }

        // Summary statistics
        $totalMeals = (clone $mealQuery)->count();
        $mealsBySession = (clone $mealQuery)
            ->selectRaw('meal_session, COUNT(*) as count')
            ->groupBy('meal_session')
            ->pluck('count', 'meal_session')
            ->toArray();

        $totalPagi = $mealsBySession['pagi'] ?? 0;
        $totalSiang = $mealsBySession['siang'] ?? 0;
        $totalMalam = $mealsBySession['malam'] ?? 0;

        // Get data for dropdowns
        $events = Event::orderBy('start_date', 'desc')->get();
        $participants = Participant::orderBy('name')->get();
        $mealSessions = ['pagi', 'siang', 'malam'];

        // Recent meals (last 20)
        $recentMeals = (clone $mealQuery)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Meals summary by event
        $mealsByEvent = (clone $mealQuery)
            ->selectRaw('event_id, COUNT(*) as total, SUM(CASE WHEN meal_session = "pagi" THEN 1 ELSE 0 END) as pagi, SUM(CASE WHEN meal_session = "siang" THEN 1 ELSE 0 END) as siang, SUM(CASE WHEN meal_session = "malam" THEN 1 ELSE 0 END) as malam')
            ->groupBy('event_id')
            ->with('event')
            ->get();

        // Meals summary by participant
        $mealsByParticipant = (clone $mealQuery)
            ->selectRaw('user_id, COUNT(*) as total, SUM(CASE WHEN meal_session = "pagi" THEN 1 ELSE 0 END) as pagi, SUM(CASE WHEN meal_session = "siang" THEN 1 ELSE 0 END) as siang, SUM(CASE WHEN meal_session = "malam" THEN 1 ELSE 0 END) as malam')
            ->groupBy('user_id')
            ->with('participant')
            ->get();

        // Period label for display
        $periodLabel = $this->getPeriodLabel($startDate, $endDate);

        return view('laporan-konsumsi.index', compact(
            'totalMeals',
            'totalPagi',
            'totalSiang',
            'totalMalam',
            'events',
            'participants',
            'mealSessions',
            'recentMeals',
            'mealsByEvent',
            'mealsByParticipant',
            'periodLabel'
        ));
    }

    private function getPeriodLabel($startDate, $endDate)
    {
        if ($startDate && $endDate) {
            return Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y');
        } elseif ($startDate) {
            return 'Dari ' . Carbon::parse($startDate)->format('d/m/Y');
        } elseif ($endDate) {
            return 'Sampai ' . Carbon::parse($endDate)->format('d/m/Y');
        } else {
            return 'Semua Periode';
        }
    }
}
