@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Tambah Peserta Baru</h4>
                        <p class="text-muted mb-0">Masukkan informasi peserta untuk menambah data baru</p>
                    </div>
                    <a href="{{ route('peserta.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Peserta
                    </a>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center me-3"
                                style="width: 50px; height: 50px;">
                                <i class="fas fa-user-plus text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Informasi Peserta</h5>
                                <p class="text-muted mb-0">Lengkapi data peserta dengan informasi yang akurat</p>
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

                        <form action="{{ route('peserta.store') }}" method="POST" enctype="multipart/form-data"
                            id="participantForm">
                            @csrf

                            {{-- Profile Photo Upload Section --}}
                            <div class="row mb-5">
                                <div class="col-12">
                                    <div class="text-center">
                                        <h6 class="fw-semibold mb-3 text-primary">
                                            <i class="fas fa-camera me-2"></i>Foto Profil
                                        </h6>
                                        <div class="position-relative d-inline-block">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 border border-2 border-dashed"
                                                style="width: 120px; height: 120px;" id="photoPreview">
                                                <i class="fas fa-user text-muted fs-1"></i>
                                            </div>
                                            <button type="button"
                                                class="btn btn-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; position: absolute; bottom: 8px; right: 8px;"
                                                onclick="document.getElementById('profile_photo').click()"
                                                title="Upload Foto">
                                                <i class="fas fa-camera text-white" style="font-size: 14px;"></i>
                                            </button>
                                        </div>
                                        <input type="file" name="profile_photo" id="profile_photo" class="d-none"
                                            accept="image/*">
                                        <p class="text-muted small mb-1">Klik ikon kamera untuk upload foto profil</p>
                                        <small class="text-muted">Format: JPG, PNG, Max: 2MB</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Basic Information Section --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-semibold mb-3 text-primary">
                                        <i class="fas fa-id-card me-2"></i>Informasi Dasar
                                    </h6>
                                </div>
                            </div>

                            <div class="row mb-4">
                                {{-- Name Field --}}
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" name="name" class="form-control border-start-0 ps-0"
                                            value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                    <small class="text-muted">Nama lengkap peserta seperti di KTP</small>
                                </div>

                                {{-- Email Field --}}
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Alamat Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input type="email" name="email" class="form-control border-start-0 ps-0"
                                            value="{{ old('email') }}" placeholder="contoh@email.com" required>
                                    </div>
                                    <small class="text-muted">Email aktif untuk notifikasi dan login</small>
                                </div>
                            </div>

                            {{-- Account Security Section --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-semibold mb-3 text-primary">
                                        <i class="fas fa-shield-alt me-2"></i>Keamanan Akun
                                    </h6>
                                </div>
                            </div>

                            <div class="row mb-4">
                                {{-- Password Field --}}
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Kata Sandi <span class="text-info">(Opsional)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password" class="form-control border-start-0 ps-0"
                                            id="password" placeholder="Minimal 8 karakter">
                                        <button class="btn btn-outline-secondary border-start-0 border-end-0 px-3"
                                            type="button" onclick="togglePassword()" id="togglePasswordBtn">
                                            <i class="fas fa-eye" id="passwordIcon"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted">
                                        Jika dikosongkan, akan menggunakan password default: <strong>password123</strong>
                                    </small>
                                </div>

                                {{-- Confirm Password Field --}}
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">
                                        Konfirmasi Kata Sandi
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input type="password" name="password_confirmation"
                                            class="form-control border-start-0 ps-0" id="password_confirmation"
                                            placeholder="Ulangi kata sandi">
                                    </div>
                                    <small class="text-muted">Konfirmasi kata sandi yang dimasukkan</small>
                                </div>
                            </div>

                            {{-- Password Strength Indicator --}}
                            <div class="mb-4" id="passwordStrength" style="display: none;">
                                <label class="form-label fw-semibold">Kekuatan Kata Sandi</label>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar" id="passwordStrengthBar" role="progressbar"></div>
                                </div>
                                <small class="text-muted" id="passwordStrengthText"></small>
                            </div>

                            {{-- Additional Information Section --}}
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="fw-semibold mb-3 text-primary">
                                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                                    </h6>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">Nomor Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-phone text-muted"></i>
                                        </span>
                                        <input type="tel" name="phone" class="form-control border-start-0 ps-0"
                                            value="{{ old('phone') }}" placeholder="08123456789">
                                    </div>
                                    <small class="text-muted">Opsional, untuk keperluan komunikasi</small>
                                </div>

                                <div class="col-lg-6 mb-4">
                                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-birthday-cake text-muted"></i>
                                        </span>
                                        <input type="date" name="birth_date" class="form-control border-start-0 ps-0"
                                            value="{{ old('birth_date') }}">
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
                                        placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                                </div>
                                <small class="text-muted">Opsional, alamat domisili peserta</small>
                            </div>

                            {{-- Terms and Conditions --}}
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label text-muted" for="termsCheck">
                                        Saya menyetujui bahwa data peserta ini akan digunakan untuk keperluan sistem
                                        manajemen event dan konsumsi.
                                        Data akan disimpan dengan aman dan tidak akan disebarkan ke pihak ketiga tanpa izin.
                                    </label>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                                <a href="{{ route('peserta.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                                    <i class="fas fa-save me-2"></i>Simpan Peserta
                                </button>
                            </div>
                        </form>
                    </div>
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
            border: 2px dashed #dee2e6 !important;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        #photoPreview:hover {
            border-color: #0d6efd !important;
            background-color: rgba(13, 110, 253, 0.05) !important;
        }

        .photo-uploaded {
            border: 2px solid #198754 !important;
            background-color: rgba(25, 135, 84, 0.05) !important;
        }

        /* Section headers styling */
        h6.fw-semibold {
            color: #495057;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 8px;
        }

        /* Better spacing for form sections */
        .row.mb-4>.col-12 {
            margin-bottom: 1rem !important;
        }

        /* Password field specific styling */
        .input-group .btn {
            border-left: none !important;
            border-right: 1px solid #dee2e6 !important;
        }

        .input-group .form-control {
            border-right: none !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .col-lg-6 {
                margin-bottom: 1.5rem;
            }

            .d-flex.justify-content-end.gap-3 {
                flex-direction: column;
                align-items: stretch !important;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            /* Better mobile spacing for password fields */
            .input-group .btn {
                min-width: 50px;
            }
        }

        /* Focus states for better UX */
        .input-group:focus-within .input-group-text {
            border-color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.05);
        }

        /* Password toggle button styling */
        #togglePasswordBtn {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        #togglePasswordBtn:hover {
            background-color: #e9ecef;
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
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        });
    </script>
@endpush
