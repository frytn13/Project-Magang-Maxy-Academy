@extends('layouts.user_type.auth')

@section('content')
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1 text-white">
                                    <i class="fas fa-users me-2"></i>Manajemen User
                                </h4>
                                <p class="text-white opacity-8 mb-0">Kelola pengguna internal sistem (admin & panitia) yang
                                    mengelola absensi dan antrian makanan</p>
                            </div>
                            <a href="{{ route('user-management.create') }}" class="btn btn-light btn-lg shadow-sm">
                                <i class="fas fa-user-plus me-2"></i>Tambah User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Users Grid --}}
        <div class="row" id="usersContainer">
            @forelse($users as $user)
                <div class="col-xl-4 col-lg-6 col-md-6 mb-4 user-card">
                    <div class="card border-0 shadow-sm h-100">
                        <div
                            class="card-header bg-gradient-{{ $user->role == 'admin' ? 'primary' : ($user->role == 'panitia_absensi' ? 'success' : 'warning') }} text-white border-0 py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white bg-opacity-20 rounded-3 d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <span class="text-white fw-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white">{{ $user->name }}</h6>
                                        <small class="text-white-50">{{ $user->role ?? 'Tidak ada role' }}</small>
                                    </div>
                                </div>
                                <span
                                    class="badge bg-white text-{{ $user->role == 'admin' ? 'primary' : ($user->role == 'panitia_absensi' ? 'success' : 'warning') }} fw-bold">
                                    {{ $user->role ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-calendar text-success me-2"></i>
                                    <small class="text-muted">Bergabung
                                        {{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-id-badge text-info me-2"></i>
                                    <small class="text-muted">ID: {{ $user->id }}</small>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('user-management.edit', $user->id) }}"
                                    class="btn btn-outline-primary btn-sm flex-fill">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                @if (auth()->id() !== $user->id)
                                    <button onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                                        class="btn btn-outline-danger btn-sm flex-fill">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <div class="bg-gradient-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-users text-white fs-1"></i>
                            </div>
                            <h4 class="text-muted mb-3">Belum Ada User</h4>
                            <p class="text-muted mb-4">Belum ada user internal yang terdaftar dalam sistem</p>
                            <a href="{{ route('user-management.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Tambah User Pertama
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        @endif

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show position-fixed"
                style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show position-fixed"
                style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>
@endsection

@push('dashboard')
    <style>
        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        .user-card {
            transition: all 0.3s ease;
        }

        .user-card:hover {
            transform: translateY(-4px);
        }

        .badge {
            font-size: 0.75rem;
        }
    </style>

    <script>
        function deleteUser(userId, userName) {
            Swal.fire({
                title: 'Hapus User?',
                text: `Apakah Anda yakin ingin menghapus user "${userName}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/user-management/${userId}`;

                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';

                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';

                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endpush
