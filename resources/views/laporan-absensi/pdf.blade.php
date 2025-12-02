<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Absensi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Absensi</h1>
        <p>Periode: {{ $periodLabel }}</p>
    </div>

    <div class="stats">
        <div class="stat-item">
            <div class="stat-number">{{ $totalPresent }}</div>
            <div class="stat-label">Total Hadir</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $totalExcused }}</div>
            <div class="stat-label">Total Izin</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $totalAbsent }}</div>
            <div class="stat-label">Total Alpha</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $attendanceRate }}%</div>
            <div class="stat-label">Tingkat Kehadiran</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Event</th>
                <th>Status</th>
                <th>Tanggal Absensi</th>
                <th>Waktu Absensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->participant->name ?? 'N/A' }}</td>
                    <td>{{ $attendance->participant->email ?? '-' }}</td>
                    <td>{{ $attendance->event->name ?? ($attendance->event->nama ?? 'N/A') }}</td>
                    <td>{{ ucfirst($attendance->status) }}</td>
                    <td>{{ $attendance->created_at->format('d/m/Y') }}</td>
                    <td>{{ $attendance->created_at->format('H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
