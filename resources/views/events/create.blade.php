@extends('layouts.user_type.auth')

@section('content')
    {{-- WELCOME HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary shadow border-0">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="text-white mb-2">
                                <i class="fas fa-calendar-plus me-2"></i>Buat Event Baru
                            </h2>
                            <p class="text-white opacity-8 mb-0">
                                Buat event baru dengan mudah. Isi detail event Anda dan mulai kelola peserta serta
                                aktivitas.
                            </p>
                        </div>
                        <div class="col-lg-4 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-3">
                                <div class="text-white text-end">
                                    <div class="small opacity-8">Langkah</div>
                                    <div class="fw-bold">1 dari 2</div>
                                </div>
                                <a href="{{ route('events.index') }}" class="btn btn-light btn-sm">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2 text-primary"></i>Detail Event
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('events.store') }}" method="POST" id="eventForm">
                        @csrf

                        {{-- NAMA EVENT --}}
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2 text-primary"></i>Nama Event <span
                                        class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control form-control-lg @error('name') is-invalid @enderror" id="name"
                                    name="name" value="{{ old('name') }}" placeholder="Masukkan nama event..."
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-icons me-2 text-primary"></i>Preview Icon
                                </label>
                                <div class="d-flex flex-column align-items-center justify-content-center border-0 rounded-3 p-3"
                                    style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); min-height: 100px;">
                                    <div class="icon-shape bg-white rounded-3 mb-2 shadow-lg d-flex align-items-center justify-content-center"
                                        style="width: 48px; height: 48px; text-align: center;">
                                        <i class="fas fa-calendar-alt text-primary fs-4" id="previewIcon"></i>
                                    </div>
                                    <small class="text-white fw-bold" style="font-size: 0.75rem;">Icon akan otomatis
                                        terdeteksi</small>
                                </div>
                            </div>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">
                                <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi Event
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                rows="4" placeholder="Jelaskan detail event ini...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TANGGAL & LOKASI --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar me-2 text-primary"></i>Tanggal Mulai <span
                                        class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                    id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-check me-2 text-primary"></i>Tanggal Selesai
                                </label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                    id="end_date" name="end_date" value="{{ old('end_date') }}">
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- LOKASI --}}
                        <div class="mb-4">
                            <label for="location" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt me-2 text-primary"></i>Lokasi Event
                            </label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                id="location" name="location" value="{{ old('location') }}"
                                placeholder="Masukkan lokasi event...">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- BUTTONS --}}
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                <i class="fas fa-arrow-left me-2"></i>Batal
                            </button>
                            <div class="d-flex gap-2">
                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Event
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('dashboard')
    <style>
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease;
        }

        .icon-shape:hover {
            transform: scale(1.05);
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }

        .badge {
            font-weight: 500;
            border-radius: 6px;
        }
    </style>

    <script>
        // Update icon preview based on event name
        document.getElementById('name').addEventListener('input', function() {
            const name = this.value.toLowerCase();
            const previewIcon = document.getElementById('previewIcon');

            let iconClass = 'fa-calendar-alt'; // default

            if (name.includes('seminar') || name.includes('workshop')) {
                iconClass = 'fa-chalkboard-teacher';
            } else if (name.includes('kesehatan') || name.includes('health')) {
                iconClass = 'fa-heartbeat';
            } else if (name.includes('gizi') || name.includes('nutrition')) {
                iconClass = 'fa-apple-alt';
            } else if (name.includes('teknologi') || name.includes('tech')) {
                iconClass = 'fa-laptop-code';
            } else if (name.includes('bisnis') || name.includes('business')) {
                iconClass = 'fa-briefcase';
            } else if (name.includes('pendidikan') || name.includes('education')) {
                iconClass = 'fa-graduation-cap';
            } else if (name.includes('olahraga') || name.includes('sport')) {
                iconClass = 'fa-running';
            } else if (name.includes('musik') || name.includes('music')) {
                iconClass = 'fa-music';
            } else if (name.includes('seni') || name.includes('art')) {
                iconClass = 'fa-palette';
            } else if (name.includes('konferensi') || name.includes('conference')) {
                iconClass = 'fa-users-cog';
            } else if (name.includes('pelatihan') || name.includes('training')) {
                iconClass = 'fa-user-graduate';
            } else if (name.includes('webinar')) {
                iconClass = 'fa-video';
            } else if (name.includes('komunitas') || name.includes('community')) {
                iconClass = 'fa-users';
            } else if (name.includes('makanan') || name.includes('food')) {
                iconClass = 'fa-utensils';
            } else if (name.includes('minuman') || name.includes('drink')) {
                iconClass = 'fa-coffee';
            } else if (name.includes('festival')) {
                iconClass = 'fa-guitar';
            } else if (name.includes('pameran') || name.includes('exhibition')) {
                iconClass = 'fa-images';
            } else if (name.includes('kompetisi') || name.includes('competition')) {
                iconClass = 'fa-trophy';
            } else if (name.includes('rapat') || name.includes('meeting')) {
                iconClass = 'fa-handshake';
            } else if (name.includes('diskusi') || name.includes('discussion')) {
                iconClass = 'fa-comments';
            } else if (name.includes('presentasi') || name.includes('presentation')) {
                iconClass = 'fa-presentation';
            } else if (name.includes('kuliah') || name.includes('lecture')) {
                iconClass = 'fa-book-open';
            } else if (name.includes('ceramah') || name.includes('talk')) {
                iconClass = 'fa-microphone';
            } else if (name.includes('acara') || name.includes('event')) {
                iconClass = 'fa-calendar-star';
            }

            previewIcon.className = `fas ${iconClass} text-white fs-4`;
        });

        // Form validation
        document.getElementById('eventForm').addEventListener('submit', function(e) {
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;

            if (endDate && new Date(endDate) < new Date(startDate)) {
                e.preventDefault();
                alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai!');
                return false;
            }
        });
    </script>
@endpush
