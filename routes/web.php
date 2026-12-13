<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama sementara
Route::redirect('/', '/login');

// Halaman untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class, 'index'
    ])->name('login');

    Route::post('/login', [
        AuthController::class, 'login'
    ])->middleware('throttle:10,1')
      ->name('login.process');

});

// Halaman untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [
        AuthController::class, 'dashboard'
    ])->name('dashboard');

    Route::post('/logout', [
        AuthController::class, 'logout'
    ])->name('logout');

});