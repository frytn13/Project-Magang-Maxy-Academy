@extends('layouts.user_type.auth')

@section('content')
    <div class="main-content position-relative bg-gray-100 max-height-vh-100 h-100">
        <div class="container-fluid py-4">
            {{-- HEADER CLEAN --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-lg border-0 border-radius-xl">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-lg-7 col-md-8">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="icon icon-shape icon-lg bg-gradient-primary shadow text-center border-radius-xl me-3">
                                            <i class="fas fa-utensils text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 text-dark font-weight-bold">Sesi Makanan</h4>
                                            <p class="text-sm text-secondary mb-0 opacity-8">
                                                Pantau kehadiran peserta pada setiap sesi makan
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5 col-md-4 mt-3 mt-md-0">
                                    <form method="GET" action="{{ route('sesi-makanan.index') }}"
                                        class="d-flex gap-2 flex-wrap justify-content-end">
                                        <div class="flex-fill" style="max-width: 140px;">
                                            <input type="date" name="tanggal"
                                                class="form-control form-control-sm border-radius-xl"
                                                value="{{ $tanggal ?? now()->format('Y-m-d') }}">
                                        </div>
                                        <div class="flex-fill" style="max-width: 140px;">
                                            <select name="event_id" class="form-control form-control-sm border-radius-xl">
                                                <option value="">Semua Event</option>
                                                @foreach ($eventOptions ?? [] as $event)
                                                    <option value="{{ $event->id }}"
                                                        {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                                        {{ $event->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm px-3 border-radius-xl shadow">
                                            <i class="fas fa-search me-1"></i>Filter
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KONTEN UTAMA --}}
            <div class="row px-3">
                {{-- DAFTAR SESI MAKANAN --}}
                <div class="col-12 col-xl-4 mb-4">
                    <div class="card h-100 shadow-lg border-0 border-radius-xl">
                        <div class="card-header pb-0 p-3 bg-gradient-primary border-radius-xl">
                            <div class="d-flex align-items-center">
                                <div class="icon icon-shape icon-sm bg-white shadow text-center border-radius-xl me-2">
                                    <i class="fas fa-clock text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white font-weight-bold">Sesi Makanan</h6>
                                    <p class="text-xs text-white opacity-8 mb-0">
                                        Pilih sesi untuk melihat detail
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            @forelse($sessions ?? [] as $session)
                                <div
                                    class="card shadow-sm border-0 border-radius-xl mb-3 bg-gradient-white hover-shadow-xl transition-all">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <span
                                                    class="avatar avatar-sm border-radius-xl bg-gradient-{{ $session->is_active ? 'success' : 'secondary' }} d-flex align-items-center justify-content-center text-white font-weight-bold">
                                                    {{ strtoupper(substr($session->kode ?? 'S', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1 text-sm font-weight-bold text-dark">
                                                    {{ $session->nama ?? $session->name }}
                                                </h6>
                                                <p class="mb-1 text-xs text-secondary">
                                                    <i
                                                        class="fas fa-clock me-1"></i>{{ $session->jam_mulai ?? $session->start_time }}
                                                    - {{ $session->jam_selesai ?? $session->end_time }}
                                                </p>
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <small class="text-primary font-weight-bold">
                                                        <i class="fas fa-qrcode me-1"></i>{{ $session->total_scan ?? 0 }}
                                                    </small>
                                                    <span
                                                        class="badge badge-sm {{ $session->is_active ?? true ? 'bg-gradient-success' : 'bg-gradient-secondary' }} border-radius-xl">
                                                        {{ $session->is_active ?? true ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <div
                                        class="icon icon-shape icon-lg bg-gradient-secondary shadow text-center border-radius-xl mx-auto mb-3">
                                        <i class="fas fa-utensils text-white"></i>
                                    </div>
                                    <p class="text-sm text-secondary mb-0 font-weight-bold">
                                        Belum ada sesi makanan terdaftar
                                    </p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN KEHADIRAN & TABEL PESERTA --}}
                <div class="col-12 col-xl-8">
                    {{-- STATISTICS CARDS --}}
                    <div class="row mb-4">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                                <div class="card-body p-4 text-center">
                                    <div
                                        class="icon icon-shape icon-lg bg-gradient-success shadow text-center border-radius-xl mx-auto mb-3">
                                        <i class="fas fa-check-circle text-white"></i>
                                    </div>
                                    <h3 class="mb-1 text-dark font-weight-bold">{{ $totalSudahAmbil ?? 0 }}</h3>
                                    <p class="text-sm text-secondary mb-0 font-weight-bold">Sudah Ambil Makan</p>
                                    <div class="progress mt-3 border-radius-xl" style="height: 4px;">
                                        <div class="progress-bar bg-gradient-success border-radius-xl" role="progressbar"
                                            style="width: {{ $totalPeserta ?? 1 > 0 ? (($totalSudahAmbil ?? 0) / ($totalPeserta ?? 1)) * 100 : 0 }}%;"
                                            aria-valuenow="{{ $totalSudahAmbil ?? 0 }}" aria-valuemin="0"
                                            aria-valuemax="{{ $totalPeserta ?? 1 }}"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                                <div class="card-body p-4 text-center">
                                    <div
                                        class="icon icon-shape icon-lg bg-gradient-warning shadow text-center border-radius-xl mx-auto mb-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <h3 class="mb-1 text-dark font-weight-bold">{{ $totalBelumAmbil ?? 0 }}</h3>
                                    <p class="text-sm text-secondary mb-0 font-weight-bold">Belum Ambil</p>
                                    <div class="progress mt-3 border-radius-xl" style="height: 4px;">
                                        <div class="progress-bar bg-gradient-warning border-radius-xl" role="progressbar"
                                            style="width: {{ $totalPeserta ?? 1 > 0 ? (($totalBelumAmbil ?? 0) / ($totalPeserta ?? 1)) * 100 : 0 }}%;"
                                            aria-valuenow="{{ $totalBelumAmbil ?? 0 }}" aria-valuemin="0"
                                            aria-valuemax="{{ $totalPeserta ?? 1 }}"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                                <div class="card-body p-4 text-center">
                                    <div
                                        class="icon icon-shape icon-lg bg-gradient-info shadow text-center border-radius-xl mx-auto mb-3">
                                        <i class="fas fa-chart-pie text-white"></i>
                                    </div>
                                    <h3 class="mb-1 text-dark font-weight-bold">{{ $persentaseMakan ?? 0 }}%</h3>
                                    <p class="text-sm text-secondary mb-0 font-weight-bold">Persentase</p>
                                    <div class="progress mt-3 border-radius-xl" style="height: 6px;">
                                        <div class="progress-bar bg-gradient-info border-radius-xl" role="progressbar"
                                            style="width: {{ $persentaseMakan ?? 0 }}%;"
                                            aria-valuenow="{{ $persentaseMakan ?? 0 }}" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TABEL DETAIL PESERTA --}}
                    <div class="card shadow-lg border-0 border-radius-xl hover-shadow-xl transition-all">
                        <div class="card-header pb-0 p-4 bg-gradient-white border-radius-xl">
                            <div class="d-flex align-items-center">
                                <div
                                    class="icon icon-shape icon-sm bg-gradient-primary shadow text-center border-radius-xl me-2">
                                    <i class="fas fa-users text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">Detail Kehadiran Peserta</h6>
                                    <p class="text-xs text-secondary mb-0 opacity-8">
                                        Daftar peserta yang melakukan scan pada sesi makanan terpilih
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                Peserta
                                            </th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Email
                                            </th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Waktu Scan
                                            </th>
                                            <th
                                                class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                Status Makan
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($participants ?? [] as $row)
                                            <tr class="border-radius-xl hover-bg-light transition-all">
                                                <td class="ps-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm me-3">
                                                            <span
                                                                class="avatar avatar-sm border-radius-xl bg-gradient-primary d-flex align-items-center justify-content-center text-white font-weight-bold text-xs">
                                                                {{ strtoupper(substr($row->nama ?? $row->name, 0, 1)) }}
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm mb-0 font-weight-bold text-dark">
                                                                {{ $row->nama ?? $row->name }}
                                                            </p>
                                                            <span
                                                                class="text-xs text-secondary">{{ $row->nim ?? $row->identifier }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="text-sm mb-0 text-dark">{{ $row->email ?? '-' }}</p>
                                                </td>
                                                <td class="text-center">
                                                    <span class="text-sm font-weight-bold text-dark">
                                                        <i
                                                            class="fas fa-clock text-secondary me-1"></i>{{ $row->scan_time_formatted ?? $row->scan_time }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    @if (($row->status_makan ?? 'belum') === 'sudah')
                                                        <span
                                                            class="badge badge-sm bg-gradient-success border-radius-xl font-weight-bold">
                                                            <i class="fas fa-check me-1"></i>Sudah
                                                        </span>
                                                    @else
                                                        <span
                                                            class="badge badge-sm bg-gradient-secondary border-radius-xl font-weight-bold">
                                                            <i class="fas fa-clock me-1"></i>Belum
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-5">
                                                    <div
                                                        class="icon icon-shape icon-lg bg-gradient-secondary shadow text-center border-radius-xl mx-auto mb-3">
                                                        <i class="fas fa-users text-white"></i>
                                                    </div>
                                                    <p class="text-sm text-secondary mb-0 font-weight-bold">
                                                        Belum ada data kehadiran pada sesi ini
                                                    </p>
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
    </div>
@endsection
