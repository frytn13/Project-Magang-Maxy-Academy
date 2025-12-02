@extends('layouts.user_type.guest')

@section('content')
    <main class="main-content mt-0">
        <section>
            <div class="page-header min-vh-100">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                            <div class="card card-plain mt-8 mb-8 shadow-lg border-0">
                                <div class="card-header pb-0 text-left bg-transparent">
                                    <h3 class="font-weight-bolder text-info text-gradient">Selamat Datang!</h3>
                                    <p class="mb-0">Daftar akun baru untuk Sistem Event & Konsumsi.</p>
                                </div>
                                <div class="card-body px-4">
                                    <form role="form" method="POST" action="/register">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control form-control-lg border border-2"
                                                name="name" id="name" placeholder="Masukkan nama lengkap"
                                                value="{{ old('name') }}" required aria-label="Nama Lengkap"
                                                aria-describedby="name-addon">
                                            @error('name')
                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control form-control-lg border border-2"
                                                name="email" id="email" placeholder="Masukkan email"
                                                value="{{ old('email') }}" required aria-label="Email"
                                                aria-describedby="email-addon">
                                            @error('email')
                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Kata Sandi</label>
                                            <input type="password" class="form-control form-control-lg border border-2"
                                                name="password" id="password" placeholder="Masukkan kata sandi" required
                                                aria-label="Kata Sandi" aria-describedby="password-addon">
                                            @error('password')
                                                <p class="text-danger text-xs mt-2">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Konfirmasi Kata Sandi</label>
                                            <input type="password" class="form-control form-control-lg border border-2"
                                                name="password_confirmation" id="password_confirmation"
                                                placeholder="Konfirmasi kata sandi" required
                                                aria-label="Konfirmasi Kata Sandi"
                                                aria-describedby="password-confirmation-addon">
                                        </div>
                                        <div class="form-check form-switch mb-4">
                                            <input class="form-check-input" type="checkbox" id="agreement" name="agreement"
                                                checked="">
                                            <label class="form-check-label" for="agreement">
                                                Saya setuju dengan <a href="javascript:;"
                                                    class="text-info text-gradient font-weight-bold">Syarat dan
                                                    Ketentuan</a>
                                            </label>
                                            @error('agreement')
                                                <p class="text-danger text-xs mt-2">Pertama, setujui Syarat dan Ketentuan, lalu
                                                    coba daftar lagi.</p>
                                            @enderror
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn bg-gradient-info w-100 mt-4 mb-0 py-3">Daftar
                                                Sekarang</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                                    <p class="mb-4 text-sm mx-auto">
                                        Sudah punya akun?
                                        <a href="login-session" class="text-info text-gradient font-weight-bold">Masuk di
                                            sini</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                                <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                                    style="background-image:url('../assets/img/curved-images/curved6.jpg')"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
