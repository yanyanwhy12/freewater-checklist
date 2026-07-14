<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemeriksaanController;

Route::get('/', function () {
    return redirect()->route('pemeriksaan.create');
});

Route::resource('pemeriksaan', PemeriksaanController::class);

Route::get('/riwayat', [PemeriksaanController::class, 'history'])
    ->name('history');

Route::get('/riwayat/pdf', [PemeriksaanController::class, 'pdf'])
    ->name('history.pdf');

// Rute untuk AMT (Hanya Lihat Riwayat)
Route::get('/riwayat', [PemeriksaanController::class, 'history'])->name('history');

use App\Http\Controllers\AuthController;

// Rute Halaman Login & Prosesnya
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Rute Admin Menggunakan Group & Middleware Custom
Route::middleware([\App\Http\Middleware\AdminAuth::class])->group(function () {
    Route::get('/admin/riwayat', [PemeriksaanController::class, 'adminHistory'])->name('admin.history');
    Route::put('/pemeriksaan/{id}', [PemeriksaanController::class, 'update'])->name('pemeriksaan.update');
    Route::delete('/pemeriksaan/{id}', [PemeriksaanController::class, 'destroy'])->name('pemeriksaan.destroy');
});