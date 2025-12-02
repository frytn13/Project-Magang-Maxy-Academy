@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">

        {{-- ================= HEADER GRADIENT + FILTER ================= --}}
        <div class="page-header min-height-220 border-radius-xl mt-3"
            style="background-image: url('../assets/img/curved-images/curved0.jpg'); background-position-y: 50%;">
            <span class="mask bg-gradient-primary opacity-6"></span>

            <div class="row mt-3">
                <div class="col-lg-10 mx-auto">
                    <div class="card card-body blur shadow-blur border-0">
                        <div class="row align-items-center g-3">

                            {{-- KIRI: ICON + TITLE --}}
                            <div class="col-lg-5 d-flex align-items-center">
                                <div class="avatar avatar-lg bg-white shadow border-radius-xl p-2 me-3 flex-shrink-0">
                                    <div class="w-100 h-100 border-radius-xl"
                                        style="background: linear-gradient(135deg,#ff6fd8,#3813c2);"></div>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">Antrian Makanan</h6>
                                    <p class="text-xs text-secondary mb-0">
                                        Tanggal:
                                        <span class="text-dark fw-bold">
                                            {{ request('tanggal') ? \Carbon\Carbon::parse(request('tanggal'))->format('d/m/Y') : now()->format('d/m/Y') }}
                                        </span>
                                        · Kontrol antrian pengambilan makanan peserta
                                    </p>
                                </div>
                            </div>

                            {{-- KANAN: FILTER (dibagi 3 kolom supaya rapi) --}}
                            <div class="col-lg-7">
                                <form method="GET" action="{{ url()->current() }}">
                                    <div class="row g-2">

                                        <div class="col-md-5">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="far fa-calendar"></i>
                                                </span>
                                                <input type="date" name="tanggal" class="form-control border-start-0"
                                                    value="{{ request('tanggal') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-5">
                                            <select name="event_id" class="form-select form-select-sm">
                                                <option value="">Semua Event</option>
                                                {{-- @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                          {{ $event->nama }}
                        </option>
                      @endforeach --}}
                                            </select>
                                        </div>

                                        <div class="col-md-2">
                                            <button type="submit"
                                                class="btn bg-gradient-dark text-white fw-bold w-100 btn-sm">
                                                GO
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= KONTEN UTAMA ================= --}}
        <div class="row mt-4">

            {{-- ======= KIRI: KONTROL + TABEL ======= --}}
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-1">Kontrol Antrian Makanan</h6>
                        <p class="text-xs text-secondary mb-0">
                            Gunakan tombol berikut untuk mengatur jalannya antrian makanan.
                        </p>
                    </div>

                    <div class="card-body pt-3">

                        {{-- NOMOR AKTIF + TOMBOL --}}
                        <div class="row g-3 align-items-stretch mb-4">

                            {{-- NOMOR AKTIF --}}
                            <div class="col-sm-5 col-md-4">
                                <div class="border-radius-xl text-white d-flex flex-column justify-content-center text-center py-3 px-2 h-100 shadow-sm"
                                    style="background: linear-gradient(135deg,#f538a3,#7b1fa2); min-height: 110px;">
                                    <span class="text-xxs opacity-9 mb-1">Nomor Aktif</span>
                                    <h2 class="mb-0 fw-bolder" style="letter-spacing:1px;">A001</h2>
                                </div>
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="col-sm-7 col-md-8">
                                <div class="row g-2 h-100">

                                    <div class="col-4">
                                        <button type="button"
                                            class="btn bg-gradient-success w-100 h-100 d-flex flex-column justify-content-center align-items-center shadow-sm">
                                            <i class="fas fa-play mb-1"></i>
                                            <span class="text-xxs fw-semibold text-uppercase">Panggil</span>
                                        </button>
                                    </div>

                                    <div class="col-4">
                                        <button type="button"
                                            class="btn bg-gradient-secondary w-100 h-100 d-flex flex-column justify-content-center align-items-center shadow-sm">
                                            <i class="fas fa-redo-alt mb-1"></i>
                                            <span class="text-xxs fw-semibold text-uppercase">Ulangi</span>
                                        </button>
                                    </div>

                                    <div class="col-4">
                                        <button type="button"
                                            class="btn bg-white w-100 h-100 d-flex flex-column justify-content-center align-items-center shadow-sm">
                                            <i class="fas fa-forward mb-1 text-secondary"></i>
                                            <span class="text-xxs fw-semibold text-uppercase text-secondary">Lewati</span>
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- RINGKASAN ANGKA --}}
                        <div class="row g-3 mb-4 text-center">
                            <div class="col-sm-4">
                                <div class="card card-plain border rounded-3 py-2 h-100">
                                    <p class="text-xxs text-secondary mb-1">Total antrian</p>
                                    <h6 class="mb-0 fw-bold">0</h6>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card card-plain border rounded-3 py-2 h-100">
                                    <p class="text-xxs text-secondary mb-1">Sudah dilayani</p>
                                    <h6 class="mb-0 fw-bold">0</h6>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card card-plain border rounded-3 py-2 h-100">
                                    <p class="text-xxs text-secondary mb-1">Sisa antrian</p>
                                    <h6 class="mb-0 fw-bold">0</h6>
                                </div>
                            </div>
                        </div>

                        {{-- DAFTAR ANTRIAN --}}
                        <h6 class="text-xs text-secondary text-uppercase mb-2">Daftar Antrian</h6>

                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Nomor</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Peserta</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Status</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Waktu Scan
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <p class="text-sm mb-0 text-secondary">-</p>
                                        </td>
                                        <td colspan="2">
                                            <p class="text-sm mb-0 text-secondary">Belum ada data antrian.</p>
                                        </td>
                                        <td class="text-center">
                                            <span class="text-secondary text-xs">-</span>
                                        </td>
                                    </tr>

                                    {{-- contoh data dinamis
                @foreach ($queues as $queue)
                  <tr>
                    <td><p class="text-sm mb-0 fw-bold">{{ $queue->nomor }}</p></td>
                    <td><p class="text-sm mb-0">{{ $queue->peserta->nama }}</p></td>
                    <td>
                      <span class="badge bg-gradient-{{ $queue->badgeColor() }}">
                        {{ $queue->status_label }}
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="text-secondary text-xs">
                        {{ optional($queue->scan_at)->format('H:i') ?? '-' }}
                      </span>
                    </td>
                  </tr>
                @endforeach
                --}}
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ======= KANAN: INFO SESI + RIWAYAT ======= --}}
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Info Sesi Makanan</h6>
                    </div>
                    <div class="card-body pt-3">
                        <p class="text-sm mb-3">
                            Pilih tanggal dan event di atas untuk melihat detail sesi makanan yang sedang berjalan.
                        </p>
                        <ul class="list-group">
                            <li class="list-group-item border-0 px-0 pt-0 text-sm">
                                <strong class="text-dark">Event:</strong>
                                <span class="text-secondary ms-1">-</span>
                            </li>
                            <li class="list-group-item border-0 px-0 text-sm">
                                <strong class="text-dark">Sesi:</strong>
                                <span class="text-secondary ms-1">-</span>
                            </li>
                            <li class="list-group-item border-0 px-0 text-sm">
                                <strong class="text-dark">Lokasi:</strong>
                                <span class="text-secondary ms-1">-</span>
                            </li>
                            <li class="list-group-item border-0 px-0 text-sm">
                                <strong class="text-dark">Waktu:</strong>
                                <span class="text-secondary ms-1">-</span>
                            </li>
                            <li class="list-group-item border-0 px-0 pb-0 text-sm">
                                <strong class="text-dark">Kapasitas:</strong>
                                <span class="text-secondary ms-1">0 peserta</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card h-100">
                    <div class="card-header pb-2">
                        <h6 class="mb-0">Riwayat Panggilan</h6>
                    </div>
                    <div class="card-body pt-3">
                        <ul class="list-group">
                            <li class="list-group-item border-0 px-0 text-sm text-secondary">
                                Belum ada riwayat panggilan antrian.
                            </li>
                            {{-- contoh data
            @foreach ($history as $item)
              <li class="list-group-item border-0 px-0 d-flex justify-content-between align-items-center text-sm">
                <div>
                  <span class="fw-bold">{{ $item->nomor }}</span>
                  - {{ $item->peserta->nama }}
                </div>
                <span class="text-secondary text-xs">
                  {{ $item->called_at->format('H:i') }}
                </span>
              </li>
            @endforeach
            --}}
                        </ul>
                    </div>
                </div>
            </div>

        </div>


    </div>
@endsection
