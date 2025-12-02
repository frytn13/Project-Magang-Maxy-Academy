@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Edit Peserta</h4>
                        <p class="text-muted mb-0">Perbarui informasi peserta {{ $peserta->name }}</p>
                    </div>
                    <a href="{{ route('peserta.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Peserta
                    </a>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3"
                                style="width: 50px; height: 50px;">
                                <i class="fas fa-user-edit text-warning fs-4"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Informasi Peserta</h5>
                                <p class="text-muted mb-0">Perbarui data peserta dengan informasi terbaru</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        {{-- Error Messages --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('peserta.update', $peserta->id) }}" method="POST"
                            enctype="multipart/form-data" id="participantForm">
                            @csrf
                            @method('PUT')

                            {{-- Profile Photo Upload --}}
                            <div class="row mb-4">
                                <div class="col-12 text-center">
                                    <div class="mb-3">
                                        <div class="position-relative d-inline-block">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                                style="width: 120px; height: 120px;" id="photoPreview">
                                                @if ($peserta->profile_photo)
                                                    <img src="{{ asset('storage/' . $peserta->profile_photo) }}"
                                                        class="rounded-circle"
                                                        style="width: 100%; height: 100%; object-fit: cover;"
                                                        alt="Profile">
                                                @else
                                                    <i class="fas fa-user text-muted fs-1"></i>
                                                @endif
                                            </div>
                                            <button type="button"
                                                class="btn btn-warning btn-sm position-absolute bottom-0 end-0 rounded-circle"
                                                style="width: 32px; height: 32px;"
                                                onclick="document.getElementById('profile_photo').click()">
                                                <i class="fas fa-camera"></i>
                                            </button>
                                        </div>
                                        <input type="file" name="profile_photo" id="profile_photo" class="d-none"
                                            accept="image/*">
                                        <p class="text-muted small mb-0">Klik ikon kamera untuk mengubah foto profil</p>
                                        <small class="text-muted">Format: JPG, PNG, Max: 2MB</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                {{-- Name Field --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" name="name" class="form-control border-start-0 ps-0"
                                            value="{{ old('name', $peserta->name) }}" placeholder="Masukkan nama lengkap"
                                            required>
                                    </div>
                                    <small class="text-muted">Nama lengkap peserta seperti di KTP</small>
                                </div>

                                {{-- Email Field --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Alamat Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control border-start-0 ps-0"
                                            value="{{ old('email', $peserta->email) }}" placeholder="contoh@email.com"
                                            required>
                                    </div>
                                    <small class="text-muted">Email aktif untuk notifikasi dan login</small>
                                </div>

                                {{-- Password Field --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Kata Sandi Baru <span class="text-info">(Opsional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control border-start-0 ps-0"
                                            id="password" placeholder="Biarkan kosong jika tidak ingin mengubah">
                                        <button class="btn btn-outline-secondary border-start-0" type="button"
                                            onclick="togglePassword()">
                                            <i class="fas fa-eye" id="passwordIcon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">
                                        Biarkan kosong jika tidak ingin mengubah kata sandi
                                    </small>
                                </div>

                                {{-- Confirm Password Field --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Konfirmasi Kata Sandi Baru
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password_confirmation"
                                            class="form-control border-start-0 ps-0" id="password_confirmation"
                                            placeholder="Konfirmasi kata sandi baru">
                                    </div>
                                    <small class="text-muted">Konfirmasi kata sandi baru yang dimasukkan</small>
                                </div>
                            </div>

                            {{-- Password Strength Indicator --}}
                            <div class="mb-4" id="passwordStrength" style="display: none;">
                                <label class="form-label fw-semibold">Kekuatan Kata Sandi Baru</label>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" id="passwordStrengthBar" role="progressbar"></div>
                                </div>
                                <small class="text-muted" id="passwordStrengthText"></small>
                            </div>

                            {{-- Additional Information --}}
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-phone text-muted"></i>
                                        </span>
                                        <input type="tel" name="phone" class="form-control border-start-0 ps-0"
                                            value="{{ old('phone', $peserta->phone) }}" placeholder="08123456789">
                                    </div>
                                    <small class="text-muted">Opsional, untuk keperluan komunikasi</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-birthday-cake text-muted"></i>
                                        </span>
                                        <input type="date" name="birth_date" class="form-control border-start-0 ps-0"
                                            value="{{ old('birth_date', $peserta->birth_date ? $peserta->birth_date->format('Y-m-d') : '') }}">
                                    </div>
                                    <small class="text-muted">Opsional, format: DD/MM/YYYY</small>
                                </div>
                            </div>

                            {{-- Address Field --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Alamat Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-map-marker-alt text-muted"></i>
                                    </span>
                                    <textarea name="address" class="form-control border-start-0 ps-0" rows="3"
                                        placeholder="Masukkan alamat lengkap">{{ old('address', $peserta->address) }}</textarea>
                                </div>
                                <small class="text-muted">Opsional, alamat domisili peserta</small>
                            </div>

                            {{-- Registration Info --}}
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-plus text-primary me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted d-block">Tanggal Registrasi</small>
                                                <strong>{{ $peserta->created_at ? $peserta->created_at->format('d M Y, H:i') : '-' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-clock text-info me-3 fs-4"></i>
                                            <div>
                                                <small class="text-muted d-block">Terakhir Diupdate</small>
                                                <strong>{{ $peserta->updated_at ? $peserta->updated_at->format('d M Y, H:i') : '-' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash me-2"></i>Hapus Peserta
                                    </button>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('peserta.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <i class="fas fa-save me-2"></i>Update Peserta
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Hapus Peserta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus peserta <strong>{{ $peserta->name }}</strong>?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Data absensi dan antrian yang terkait dengan peserta ini juga akan
                        terpengaruh.
                        Tindakan ini tidak dapat dibatalkan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('peserta.destroy', $peserta->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('dashboard')
    <style>
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        .input-group-text {
            border-color: #dee2e6;
        }

        .progress-bar {
            transition: width 0.3s ease;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        #photoPreview {
            border: 2px dashed #dee2e6;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        #photoPreview:hover {
            border-color: #ffc107;
            background-color: rgba(255, 193, 7, 0.05);
        }

        .photo-uploaded {
            border: 2px solid #198754 !important;
            background-color: rgba(25, 135, 84, 0.05) !important;
        }
    </style>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = [];

            if (password.length >= 8) strength += 25;
            else feedback.push('Minimal 8 karakter');

            if (/[a-z]/.test(password)) strength += 25;
            else feedback.push('Huruf kecil');

            if (/[A-Z]/.test(password)) strength += 25;
            else feedback.push('Huruf besar');

            if (/[0-9]/.test(password)) strength += 25;
            else feedback.push('Angka');

            return {
                strength,
                feedback
            };
        }

        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            const strengthBar = document.getElementById('passwordStrengthBar');
            const strengthText = document.getElementById('passwordStrengthText');

            if (password.length > 0) {
                strengthDiv.style.display = 'block';
                const {
                    strength,
                    feedback
                } = checkPasswordStrength(password);

                strengthBar.style.width = strength + '%';

                if (strength < 25) {
                    strengthBar.className = 'progress-bar bg-danger';
                    strengthText.textContent = 'Lemah: ' + feedback.join(', ');
                } else if (strength < 50) {
                    strengthBar.className = 'progress-bar bg-warning';
                    strengthText.textContent = 'Sedang: ' + feedback.join(', ');
                } else if (strength < 75) {
                    strengthBar.className = 'progress-bar bg-info';
                    strengthText.textContent = 'Kuat';
                } else {
                    strengthBar.className = 'progress-bar bg-success';
                    strengthText.textContent = 'Sangat Kuat';
                }
            } else {
                strengthDiv.style.display = 'none';
            }
        });

        // Profile photo preview
        document.getElementById('profile_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('photoPreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML =
                        `<img src="${e.target.result}" class="rounded-circle" style="width: 100%; height: 100%; object-fit: cover;">`;
                    preview.classList.add('photo-uploaded');
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '<i class="fas fa-user text-muted fs-1"></i>';
                preview.classList.remove('photo-uploaded');
            }
        });

        // Click photo preview to upload
        document.getElementById('photoPreview').addEventListener('click', function() {
            document.getElementById('profile_photo').click();
        });

        function confirmDelete() {
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Form validation
        document.getElementById('participantForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const submitBtn = document.getElementById('submitBtn');

            if (password && password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi kata sandi tidak cocok!');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memperbarui...';
        });
    </script>
@endpush
