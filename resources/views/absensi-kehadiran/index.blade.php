@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 bg-gradient-primary">
                    <div class="card-body py-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold text-white">Absensi Kehadiran</h3>
                                <p class="text-white-50 mb-0">Pantau kehadiran peserta event dengan mudah</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" onclick="window.location.reload()"
                                    class="btn btn-light btn-sm rounded-pill shadow-sm">
                                    <i class="fas fa-sync-alt me-1"></i>Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 bg-white">
                    <div class="card-body">
                        <form method="GET" action="{{ route('absensi-kehadiran.index') }}" class="row g-3">
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold text-muted small">Tanggal</label>
                                <input type="date" name="date" value="{{ request('date') }}"
                                    class="form-control form-control-sm rounded-pill">
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label fw-semibold text-muted small">Pencarian</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari nama atau email" class="form-control form-control-sm rounded-pill">
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold text-muted small">Event</label>
                                <select name="event_id" class="form-select form-select-sm rounded-pill">
                                    <option value="">Semua Event</option>
                                    @foreach ($events as $event)
                                        <option value="{{ $event->id }}"
                                            {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                            {{ $event->name ?? $event->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6 d-flex align-items-end">
                                <div class="d-flex gap-2 w-100">
                                    <button type="submit" class="btn btn-primary btn-sm flex-fill rounded-pill">
                                        <i class="fas fa-search me-1"></i>Filter
                                    </button>
                                    @if (request('date') || request('search') || request('event_id'))
                                        <a href="{{ route('absensi-kehadiran.index') }}"
                                            class="btn btn-outline-secondary btn-sm rounded-pill">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-primary text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-qrcode fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold">{{ number_format($totalSemua ?? 0) }}</h4>
                        <small class="opacity-75">Total Scan</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold">{{ number_format($totalHadir ?? 0) }}</h4>
                        <small class="opacity-75">Hadir</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold">{{ number_format($totalIzin ?? 0) }}</h4>
                        <small class="opacity-75">Izin</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-gradient-danger text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-times-circle fa-2x mb-2 opacity-75"></i>
                        <h4 class="mb-1 fw-bold">{{ number_format($totalAlpha ?? 0) }}</h4>
                        <small class="opacity-75">Alpha</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3 bg-white">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark mb-4">Ringkasan Kehadiran</h5>
                        <canvas id="attendanceChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark">Daftar Absensi</h6>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-muted">{{ number_format($attendances->total()) }} data</small>
                            @if ($attendances->total() > 0)
                                <button type="button" onclick="exportToExcel()"
                                    class="btn btn-success btn-sm rounded-pill">
                                    <i class="fas fa-download me-1"></i>Export CSV
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="fw-bold ps-4 text-white">#</th>
                                        <th class="fw-bold text-white">Peserta</th>
                                        <th class="fw-bold text-white">Email</th>
                                        <th class="fw-bold text-white">Event</th>
                                        <th class="fw-bold text-center text-white">Status</th>
                                        <th class="fw-bold text-center text-white">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendances as $attendance)
                                        <tr class="align-middle">
                                            <td class="ps-4">
                                                <span
                                                    class="badge bg-info text-dark rounded-pill">{{ ($attendances->currentPage() - 1) * $attendances->perPage() + $loop->iteration }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $attendance->user->profile_photo_url ?? asset('assets/img/team-1.jpg') }}"
                                                        class="rounded-circle me-3 border" width="40" height="40"
                                                        alt="avatar">
                                                    <div>
                                                        <div class="fw-bold text-dark">
                                                            {{ $attendance->nama ?? ($attendance->name ?? '-') }}</div>
                                                        <small class="text-muted">ID:
                                                            {{ $attendance->user_id ?? '-' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-muted">{{ $attendance->email ?? '-' }}</td>
                                            <td class="text-muted">
                                                {{ optional($attendance->event)->nama ?? (optional($attendance->event)->name ?? '-') }}
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $status = $attendance->status ?? '-';
                                                    $badgeClass = match ($status) {
                                                        'hadir' => 'bg-success',
                                                        'izin' => 'bg-warning text-dark',
                                                        'alpha' => 'bg-danger',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp
                                                <span
                                                    class="badge {{ $badgeClass }} rounded-pill px-3 py-1">{{ ucfirst($status) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <div>
                                                    <div class="fw-semibold text-dark">
                                                        {{ optional($attendance->created_at)->format('d/m/Y') ?? '-' }}
                                                    </div>
                                                    <small
                                                        class="text-muted">{{ optional($attendance->created_at)->format('H:i') ?? '' }}</small>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-clipboard-list fa-4x mb-3 text-info"></i>
                                                    <h6 class="fw-bold">Belum ada data absensi</h6>
                                                    <p class="mb-0">Data akan muncul setelah peserta scan QR code</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($attendances->hasPages())
                            <div class="card-footer bg-light border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted fw-semibold">
                                        Menampilkan {{ $attendances->firstItem() ?? 0 }} -
                                        {{ $attendances->lastItem() ?? 0 }} dari
                                        {{ number_format($attendances->total()) }} data
                                    </small>
                                    <div>{{ $attendances->links() }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart.js for attendance summary - Bar Chart
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        const attendanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Hadir', 'Izin', 'Alpha'],
                datasets: [{
                    label: 'Jumlah',
                    data: [{{ $totalHadir ?? 0 }}, {{ $totalIzin ?? 0 }}, {{ $totalAlpha ?? 0 }}],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.8)', // success
                        'rgba(255, 193, 7, 0.8)', // warning
                        'rgba(220, 53, 69, 0.8)' // danger
                    ],
                    borderColor: [
                        '#28a745',
                        '#ffc107',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            precision: 0
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        function exportToExcel() {
            const table = document.querySelector('table');
            if (!table) return;

            let csv = [];
            const rows = table.querySelectorAll('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = [],
                    cols = rows[i].querySelectorAll('td, th');

                for (let j = 0; j < cols.length; j++) {
                    if (j === 1 && cols[j].querySelector('img')) {
                        row.push(cols[j].textContent.trim().split('\n')[0]);
                    } else {
                        row.push(cols[j].textContent.trim());
                    }
                }
                csv.push(row.join(','));
            }

            const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement('a');
            link.setAttribute('href', encodedUri);
            link.setAttribute('download', 'absensi-kehadiran.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
@endpush
