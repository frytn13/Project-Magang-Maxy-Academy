<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AttendanceExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Nama Peserta',
            'Email',
            'Event',
            'Status',
            'Tanggal Absensi',
            'Waktu Absensi'
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->participant->name ?? 'N/A',
            $attendance->participant->email ?? '-',
            $attendance->event->name ?? $attendance->event->nama ?? 'N/A',
            ucfirst($attendance->status),
            $attendance->created_at->format('d/m/Y'),
            $attendance->created_at->format('H:i:s')
        ];
    }
}
