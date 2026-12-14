<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\SiswaController;

// Halaman utama
Route::redirect('/', '/login');

// Halaman login
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class, 'index'
    ])->name('login');

    Route::post('/login', [
        AuthController::class, 'login'
    ])->middleware('throttle:10,1')
      ->name('login.process');

});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Mengarahkan pengguna sesuai peran
    Route::get('/dashboard', function () {

        if (auth()->user()->isOperator()) {
            return redirect()->route('operator.dashboard');
        }

        if (auth()->user()->isSiswa()) {
            return redirect()->route('siswa.dashboard');
        }

        abort(403);

    })->name('dashboard');

    // Logout
    Route::post('/logout', [
        AuthController::class, 'logout'
    ])->name('logout');

});

// Halaman khusus operator
Route::middleware(['auth', 'role:operator'])
    ->group(function () {

        Route::get('/operator', [
            OperatorController::class, 'index'
        ])->name('operator.dashboard');

        // Menyimpan akun siswa baru
        Route::post('/operator/siswa', [
            SiswaController::class, 'store'
        ])->name('operator.siswa.store');

    });

// Halaman khusus siswa
Route::middleware(['auth', 'role:siswa'])
    ->group(function () {

        Route::get('/siswa', [
            AuthController::class, 'dashboard'
        ])->name('siswa.dashboard');

    });
// Kartu QR khusus operator
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/operator/siswa/{id}/kartu', [
        \App\Http\Controllers\KartuSiswaController::class, 'show'
    ])->whereNumber('id')->name('operator.siswa.kartu');
});

// Kartu QR khusus siswa
Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/kartu', [
        \App\Http\Controllers\KartuSiswaController::class, 'myCard'
    ])->name('siswa.kartu');
});
// ======================================
// FITUR SCANNER ABSENSI - SAID ALWI
// ======================================

Route::middleware(['auth', 'role:operator'])
    ->group(function () {

        // Halaman scanner QR Code
        Route::get('/operator/scanner', [
            \App\Http\Controllers\ScannerController::class,
            'index'
        ])->name('operator.scanner');

        // Verifikasi token QR siswa
        Route::post('/operator/scanner/verify', [
            \App\Http\Controllers\ScannerController::class,
            'verify'
        ])->middleware('throttle:60,1')
          ->name('operator.scanner.verify');

    });
    // ======================================
// ABSENSI MASUK DAN PULANG SISWA
// ======================================

Route::middleware(['auth', 'role:operator'])
    ->group(function () {

        Route::post('/operator/absensi', [
            \App\Http\Controllers\AttendanceController::class,
            'store'
        ])->middleware('throttle:60,1')
          ->name('operator.absensi.store');

    });