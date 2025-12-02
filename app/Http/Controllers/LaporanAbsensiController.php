<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanAbsensiController extends Controller
{
    public function index(Request $request)
    {
        // Filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $eventId = $request->input('event_id');
        $participantId = $request->input('participant_id');

        // Base query for attendances
        $attendanceQuery = Attendance::with(['participant', 'event']);

        // Apply filters
        if ($startDate) {
            $attendanceQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $attendanceQuery->whereDate('created_at', '<=', $endDate);
        }

        if ($eventId) {
            $attendanceQuery->where('event_id', $eventId);
        }

        if ($participantId) {
            $attendanceQuery->where('user_id', $participantId);
        }

        // Summary statistics
        $totalAttendances = (clone $attendanceQuery)->count();
        $totalPresent = (clone $attendanceQuery)->where('status', 'hadir')->count();
        $totalExcused = (clone $attendanceQuery)->where('status', 'izin')->count();
        $totalAbsent = (clone $attendanceQuery)->where('status', 'alpha')->count();

        $attendanceRate = $totalAttendances > 0 ? round(($totalPresent / $totalAttendances) * 100, 1) : 0;

        // Get data for dropdowns
        $events = Event::orderBy('start_date', 'desc')->get();
        $participants = Participant::orderBy('name')->get();

        // Recent attendances (last 20)
        $recentAttendances = (clone $attendanceQuery)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Attendance summary by event
        $attendanceByEvent = (clone $attendanceQuery)
            ->selectRaw('event_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin, SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as alpha')
            ->groupBy('event_id')
            ->with('event')
            ->get()
            ->map(function ($item) {
                $total = $item->total;
                $item->attendance_rate = $total > 0 ? round(($item->hadir / $total) * 100, 1) : 0;
                return $item;
            });

        // Attendance summary by participant
        $attendanceByParticipant = (clone $attendanceQuery)
            ->selectRaw('user_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin, SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as alpha')
            ->groupBy('user_id')
            ->with('participant')
            ->get()
            ->map(function ($item) {
                $total = $item->total;
                $item->attendance_rate = $total > 0 ? round(($item->hadir / $total) * 100, 1) : 0;
                return $item;
            });

        // Period label for display
        $periodLabel = $this->getPeriodLabel($startDate, $endDate);

        return view('laporan-absensi.index', compact(
            'totalAttendances',
            'totalPresent',
            'totalExcused',
            'totalAbsent',
            'attendanceRate',
            'events',
            'participants',
            'recentAttendances',
            'attendanceByEvent',
            'attendanceByParticipant',
            'periodLabel'
        ));
    }

    public function exportExcel(Request $request)
    {
        // Filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $eventId = $request->input('event_id');
        $participantId = $request->input('participant_id');

        // Base query for attendances
        $attendanceQuery = Attendance::with(['participant', 'event']);

        // Apply filters
        if ($startDate) {
            $attendanceQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $attendanceQuery->whereDate('created_at', '<=', $endDate);
        }

        if ($eventId) {
            $attendanceQuery->where('event_id', $eventId);
        }

        if ($participantId) {
            $attendanceQuery->where('user_id', $participantId);
        }

        return Excel::download(new AttendanceExport($attendanceQuery), 'laporan-absensi.xlsx');
    }

    public function exportPdf(Request $request)
    {
        // Filter parameters
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $eventId = $request->input('event_id');
        $participantId = $request->input('participant_id');

        // Base query for attendances
        $attendanceQuery = Attendance::with(['participant', 'event']);

        // Apply filters
        if ($startDate) {
            $attendanceQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $attendanceQuery->whereDate('created_at', '<=', $endDate);
        }

        if ($eventId) {
            $attendanceQuery->where('event_id', $eventId);
        }

        if ($participantId) {
            $attendanceQuery->where('user_id', $participantId);
        }

        // Summary statistics
        $totalAttendances = (clone $attendanceQuery)->count();
        $totalPresent = (clone $attendanceQuery)->where('status', 'hadir')->count();
        $totalExcused = (clone $attendanceQuery)->where('status', 'izin')->count();
        $totalAbsent = (clone $attendanceQuery)->where('status', 'alpha')->count();

        $attendanceRate = $totalAttendances > 0 ? round(($totalPresent / $totalAttendances) * 100, 1) : 0;

        // Get data for dropdowns
        $events = Event::orderBy('start_date', 'desc')->get();
        $participants = Participant::orderBy('name')->get();

        // Recent attendances (last 20)
        $recentAttendances = (clone $attendanceQuery)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Attendance summary by event
        $attendanceByEvent = (clone $attendanceQuery)
            ->selectRaw('event_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin, SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as alpha')
            ->groupBy('event_id')
            ->with('event')
            ->get()
            ->map(function ($item) {
                $total = $item->total;
                $item->attendance_rate = $total > 0 ? round(($item->hadir / $total) * 100, 1) : 0;
                return $item;
            });

        // Attendance summary by participant
        $attendanceByParticipant = (clone $attendanceQuery)
            ->selectRaw('user_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir, SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin, SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as alpha')
            ->groupBy('user_id')
            ->with('participant')
            ->get()
            ->map(function ($item) {
                $total = $item->total;
                $item->attendance_rate = $total > 0 ? round(($item->hadir / $total) * 100, 1) : 0;
                return $item;
            });

        // Period label for display
        $periodLabel = $this->getPeriodLabel($startDate, $endDate);

        $pdf = Pdf::loadView('laporan-absensi.pdf', compact(
            'totalAttendances',
            'totalPresent',
            'totalExcused',
            'totalAbsent',
            'attendanceRate',
            'events',
            'participants',
            'recentAttendances',
            'attendanceByEvent',
            'attendanceByParticipant',
            'periodLabel'
        ));

        return $pdf->download('laporan-absensi.pdf');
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
