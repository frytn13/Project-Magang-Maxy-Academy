<?php

use Illuminate\Support\Facades\Route;

// ===== CONTROLLERS =====
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InfoUserController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\UserManagementController;

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\RekapanAbsensiController;
use App\Http\Controllers\LaporanAbsensiController;
use App\Http\Controllers\LaporanKonsumsiController;
use App\Http\Controllers\PengaturanSistemController;
use App\Http\Controllers\SesiMakananController;
use App\Http\Controllers\LayarAntrianController;
use App\Http\Controllers\AntrianMakananController;

// ====================================================================
//  ROOT / HOME
// ====================================================================

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// ====================================================================
//  GUEST (belum login) -> login / register / lupa password
// ====================================================================

Route::group(['middleware' => 'guest'], function () {

    // LOGIN
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/session', [SessionsController::class, 'store']);

    // REGISTER
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // FORGOT / RESET PASSWORD
    Route::get('/login/forgot-password', [ResetController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [ResetController::class, 'sendEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])
        ->name('password.reset');

    Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])
        ->name('password.update');
});

// ====================================================================
//  AUTH (sudah login) -> seluruh halaman aplikasi
// ====================================================================

Route::group(['middleware' => 'auth'], function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // LOGOUT
    Route::get('/logout', [SessionsController::class, 'destroy'])->name('logout');

    // PROFILE
    Route::get('/user-profile', [InfoUserController::class, 'create'])->name('user-profile');
    Route::post('/user-profile', [InfoUserController::class, 'store']);

    // ====================================================================
    //  MASTER DATA
    // ====================================================================

    // EVENT
    Route::resource('events', EventController::class);

    // Shortcut /event -> /events
    Route::get('/event', function () {
        return redirect()->route('events.index');
    })->name('event.shortcut');

    // PESERTA
    Route::resource('peserta', ParticipantController::class);

    // USER MANAGEMENT (pakai controller, bukan view statis)
    Route::resource('user-management', UserManagementController::class);

    // ====================================================================
    //  ABSENSI
    // ====================================================================

    Route::get('/absensi-kehadiran', [AttendanceController::class, 'index'])
        ->name('absensi-kehadiran.index');

    Route::get('/rekapan-absensi', [RekapanAbsensiController::class, 'index'])
        ->name('rekapan-absensi.index');

    Route::get('/laporan-absensi', [LaporanAbsensiController::class, 'index'])
        ->name('laporan-absensi.index');

    Route::get('/laporan-absensi/export-excel', [LaporanAbsensiController::class, 'exportExcel'])
        ->name('laporan-absensi.export-excel');

    Route::get('/laporan-absensi/export-pdf', [LaporanAbsensiController::class, 'exportPdf'])
        ->name('laporan-absensi.export-pdf');

    Route::get('/laporan-konsumsi', [LaporanKonsumsiController::class, 'index'])
        ->name('laporan-konsumsi.index');

    Route::get('/pengaturan-sistem', [PengaturanSistemController::class, 'index'])
        ->name('pengaturan-sistem.index');

    Route::post('/pengaturan-sistem', [PengaturanSistemController::class, 'update'])
        ->name('pengaturan-sistem.update');

    Route::post('/pengaturan-sistem/clear-cache', [PengaturanSistemController::class, 'clearCache'])
        ->name('pengaturan-sistem.clear-cache');

    Route::post('/pengaturan-sistem/backup-database', [PengaturanSistemController::class, 'backupDatabase'])
        ->name('pengaturan-sistem.backup-database');

    // ====================================================================
    //  SESI & ANTRIAN MAKANAN
    // ====================================================================

    // Halaman kontrol antrian makanan
    Route::get('/antrian-makanan', [AntrianMakananController::class, 'index'])
        ->name('antrian-makanan');

    // Sesi Makanan
    Route::get('/sesi-makanan', [SesiMakananController::class, 'index'])
        ->name('sesi-makanan.index');

    // Layar display antrian
    Route::get('/layar-antrian', [LayarAntrianController::class, 'index'])
        ->name('layar-antrian.index');
});
