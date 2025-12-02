@extends('layouts.user_type.auth')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Edit User Sistem</h6>
                    <a href="{{ route('user-management.index') }}" class="btn btn-sm btn-secondary">
                        Kembali
                    </a>
                </div>
                <div class="card-body pt-3">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user-management.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama User <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-control" required>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                                    </option>
                                    <option value="panitia_absensi"
                                        {{ old('role', $user->role) == 'panitia_absensi' ? 'selected' : '' }}>Panitia Absensi
                                    </option>
                                    <option value="panitia_makanan"
                                        {{ old('role', $user->role) == 'panitia_makanan' ? 'selected' : '' }}>Panitia Makanan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password baru (opsional)</label>
                                <input type="password" name="password" class="form-control">
                                <small class="text-xs text-secondary">
                                    Isi jika ingin mengganti password. Kalau dikosongkan, password lama tetap.
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Konfirmasi Password baru</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Update User
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
