@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="page-header min-height-200 border-radius-xl mt-4"
            style="background-image: url('../assets/img/curved-images/curved0.jpg'); background-position-y: 50%;">
            <span class="mask bg-gradient-primary opacity-6"></span>

            <div class="row mt-4">
                <div class="col-lg-10 col-md-11 mx-auto">
                    <div class="card card-body blur shadow-blur border-0">
                        <div class="row align-items-center g-3">
                            <div class="col-lg-8 d-flex align-items-center">
                                <div class="avatar avatar-lg bg-white shadow border-radius-xl p-2 me-3 flex-shrink-0">
                                    <div class="w-100 h-100 border-radius-xl"
                                        style="background: linear-gradient(135deg,#667eea,#764ba2);"></div>
                                </div>
                                <div>
                                    <h6 class="mb-1 font-weight-bolder">Laporan Konsumsi</h6>
                                    <p class="text-xs text-secondary mb-0">
                                        Laporan lengkap konsumsi makanan peserta dengan filter dan statistik detail.
                                        Periode: <strong>{{ $periodLabel }}</strong>
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i>Cetak Laporan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white border-bottom-0">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-filter text-primary me-2"></i>
                            <h6 class="mb-0">Filter Laporan</h6>
                        </div>
                        <p class="text-sm text-muted mb-0 mt-1">Sesuaikan filter untuk mendapatkan laporan yang diinginkan
                        </p>
                    </div>
                    <div class="card-body pt-0">
                        <form method="GET" action="{{ route('laporan-konsumsi.index') }}" class="row g-3">
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label fw-bold text-sm mb-2">Tanggal Mulai</label>
                                <input type="date" name="start_date" class="form-control form-control-sm border"
                                    value="{{ request('start_date') }}">
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label fw-bold text-sm mb-2">Tanggal Akhir</label>
                                <input type="date" name="end_date" class="form-control form-control-sm border"
                                    value="{{ request('end_date') }}">
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label fw-bold text-sm mb-2">Event</label>
                                <select name="event_id" class="form-control form-control-sm border">
                                    <option value="">Semua Event</option>
                                    @foreach ($events as $event)
                                        <option value="{{ $event->id }}"
                                            {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                            {{ $event->name ?? $event->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label fw-bold text-sm mb-2">Peserta</label>
                                <select name="participant_id" class="form-control form-control-sm border">
                                    <option value="">Semua Peserta</option>
                                    @foreach ($participants as $participant)
                                        <option value="{{ $participant->id }}"
                                            {{ request('participant_id') == $participant->id ? 'selected' : '' }}>
                                            {{ $participant->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6">
                                <label class="form-label fw-bold text-sm mb-2">Sesi Makan</label>
                                <select name="meal_session" class="form-control form-control-sm border">
                                    <option value="">Semua Sesi</option>
                                    @foreach ($mealSessions as $session)
                                        <option value="{{ $session }}"
                                            {{ request('meal_session') == $session ? 'selected' : '' }}>
                                            {{ ucfirst($session) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-6 d-flex align-items-end">
                                <div class="w-100">
                                    <button type="submit" class="btn bg-gradient-primary btn-sm w-100 mb-1">
                                        <i class="fas fa-search me-2"></i>Terapkan
                                    </button>
                                    <a href="{{ route('laporan-konsumsi.index') }}"
                                        class="btn btn-outline-secondary btn-sm w-100">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATISTIK RINGKASAN --}}
        <div class="row mt-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-lg me-3"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-utensils text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm mb-1 text-muted fw-semibold">Total Konsumsi</p>
                                <h3 class="mb-0 text-dark">{{ $totalMeals }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-lg me-3"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-sun text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm mb-1 text-muted fw-semibold">Makan Pagi</p>
                                <h3 class="mb-0 text-dark">{{ $totalPagi }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-lg me-3"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-cloud-sun text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm mb-1 text-muted fw-semibold">Makan Siang</p>
                                <h3 class="mb-0 text-dark">{{ $totalSiang }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="icon icon-shape bg-gradient-danger shadow text-center border-radius-lg me-3"
                                style="width: 48px; height: 48px;">
                                <i class="fas fa-moon text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="text-sm mb-1 text-muted fw-semibold">Makan Malam</p>
                                <h3 class="mb-0 text-dark">{{ $totalMalam }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- REKAP PER EVENT --}}
        <div class="row mt-4">
            <div class="col-lg-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-alt text-primary me-2"></i>
                            <h6 class="mb-0">Rekap per Event</h6>
                        </div>
                        <p class="text-sm text-muted mb-0 mt-1">Statistik konsumsi berdasarkan event</p>
                    </div>
                    <div class="card-body">
                        @forelse($mealsByEvent as $eventData)
                            <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                <div class="flex-grow-1">
                                    <h6 class="mb-2 text-sm fw-semibold">
                                        {{ $eventData->event->name ?? $eventData->event->nama }}</h6>
                                    <div class="d-flex gap-3">
                                        <small class="text-muted">
                                            <i class="fas fa-utensils me-1"></i>Total:
                                            <strong>{{ $eventData->total }}</strong>
                                        </small>
                                        <small class="text-warning">
                                            <i class="fas fa-sun me-1"></i>Pagi: {{ $eventData->pagi }}
                                        </small>
                                        <small class="text-info">
                                            <i class="fas fa-cloud-sun me-1"></i>Siang: {{ $eventData->siang }}
                                        </small>
                                        <small class="text-danger">
                                            <i class="fas fa-moon me-1"></i>Malam: {{ $eventData->malam }}
                                        </small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-gradient-primary fs-6 px-3 py-2">{{ $eventData->total }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-alt text-muted fs-1 mb-3"></i>
                                <p class="text-muted mb-0">Belum ada data konsumsi</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KONSUMSI TERBARU --}}
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Konsumsi Terbaru</h6>
                        <p class="text-xs text-secondary mb-0">20 aktivitas konsumsi terakhir</p>
                    </div>
                    <div class="card-body">
                        @forelse($recentMeals as $meal)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-0 text-sm">{{ $meal->participant->name ?? 'N/A' }}</h6>
                                    <small class="text-xs text-secondary">
                                        {{ $meal->event->name ?? $meal->event->nama }} •
                                        {{ ucfirst($meal->meal_session) }} •
                                        {{ $meal->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <span class="badge bg-gradient-success">{{ ucfirst($meal->status) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-secondary mb-0">Belum ada aktivitas konsumsi</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL DETAIL PER PESERTA --}}
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    <h6 class="mb-0">Detail per Peserta</h6>
                                </div>
                                <p class="text-sm text-muted mb-0 mt-1">Rekap lengkap konsumsi setiap peserta</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted">Total Peserta:
                                    <strong>{{ $mealsByParticipant->count() }}</strong></small>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="exportToExcel()">
                                    <i class="fas fa-file-excel me-1"></i>Export Excel
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-items-center mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xs font-weight-bolder border-0 ps-4">
                                            Peserta
                                        </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder border-0">
                                            Total Konsumsi
                                        </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder border-0">
                                            Pagi
                                        </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder border-0">
                                            Siang
                                        </th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xs font-weight-bolder border-0">
                                            Malam
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($mealsByParticipant as $participantData)
                                        <tr class="border-bottom border-light">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="avatar avatar-sm me-3 bg-gradient-primary text-white d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 text-sm fw-semibold">
                                                            {{ $participantData->participant->name }}</h6>
                                                        <small class="text-xs text-muted">
                                                            {{ $participantData->participant->email ?? '-' }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-gradient-primary fs-6 px-3 py-2">{{ $participantData->total }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-gradient-warning fs-6 px-3 py-2">{{ $participantData->pagi }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-gradient-info fs-6 px-3 py-2">{{ $participantData->siang }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-gradient-danger fs-6 px-3 py-2">{{ $participantData->malam }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <i class="fas fa-users text-muted fs-1 mb-3"></i>
                                                <p class="text-muted mb-0">Belum ada data konsumsi peserta</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('css')
    <style>
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .badge {
            font-weight: 600;
        }

        .icon-shape {
            border-radius: 12px !important;
        }

        @media print {

            .sidebar,
            .navbar,
            .btn,
            .card-header .btn {
                display: none !important;
            }

            .card {
                border: 1px solid #ddd !important;
                box-shadow: none !important;
            }

            .container-fluid {
                padding: 0 !important;
            }
        }
    </style>
@endpush

@push('js')
    <script>
        function exportToExcel() {
            // Simple export functionality - you can enhance this
            const url = '{{ route('laporan-konsumsi.index') }}' +
                '?export=excel' +
                '{{ request()->getQueryString() ? '&' . request()->getQueryString() : '' }}';
            window.open(url, '_blank');
        }
    </script>
@endpush
