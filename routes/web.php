<?php

use App\Http\Controllers\Anggota\DashboardController;
use App\Http\Controllers\Anggota\AnggotaController;
use App\Http\Controllers\Anggota\NotulensiController;
use App\Http\Controllers\Anggota\ProgramKerjaController;
use App\Http\Controllers\Anggota\KeuanganController;
use App\Http\Controllers\Auth\AnggotaAuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('anggota.dashboard');
    }
    return redirect()->route('anggota.login');
});

// Routes untuk user (public)
Route::prefix('anggota')->name('anggota.')->group(function () {
    // Auth routes
    Route::get('/login', [AnggotaAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AnggotaAuthController::class, 'login']);
    Route::post('/logout', [AnggotaAuthController::class, 'logout'])->name('logout');

    // Protected routes - User hanya bisa melihat (read-only)
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Anggota - hanya index dan show
        Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
        Route::get('/anggota/{anggota}', [AnggotaController::class, 'show'])->name('anggota.show');

        // Notulensi - hanya index dan show
        Route::get('/notulensi', [NotulensiController::class, 'index'])->name('notulensi.index');
        Route::get('/notulensi/{notulensi}', [NotulensiController::class, 'show'])->name('notulensi.show');

        // Program Kerja - hanya index dan show
        Route::get('/program-kerja', [ProgramKerjaController::class, 'index'])->name('program-kerja.index');
        Route::get('/program-kerja/{programKerja}', [ProgramKerjaController::class, 'show'])->name('program-kerja.show');

        // Keuangan - hanya index dan show
        Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
        Route::get('/keuangan/{keuangan}', [KeuanganController::class, 'show'])->name('keuangan.show');
    });
});
