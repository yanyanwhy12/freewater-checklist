<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\AuthController;

// Redirect Halaman Utama ke Form Input
Route::get('/', function () {
    return redirect()->route('pemeriksaan.create');
});

// Resource Route Pemeriksaan (Index, Create, Store, Edit, Update, Destroy)
Route::resource('pemeriksaan', PemeriksaanController::class);

// Rute untuk Publik / AMT (Lihat Riwayat & Export PDF)
Route::get('/riwayat', [PemeriksaanController::class, 'history'])->name('history');
Route::get('/riwayat/pdf', [PemeriksaanController::class, 'pdf'])->name('history.pdf');

// Rute Authentication (Login & Logout Admin)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Rute khusus Admin
Route::middleware([\App\Http\Middleware\AdminAuth::class])->prefix('admin')->group(function () {
    // Riwayat Khusus Admin (Dua alias nama route disediakan agar tidak error di app.blade)
    Route::get('/riwayat', [PemeriksaanController::class, 'adminHistory'])->name('admin.history');
    
    // Fitur Approve Pemeriksaan
    Route::patch('/pemeriksaan/{id}/approve', [PemeriksaanController::class, 'approve'])->name('admin.pemeriksaan.approve');
    
    // Fitur CRUD Admin Tambahan (Update & Hapus)
    Route::put('/pemeriksaan/{id}', [PemeriksaanController::class, 'update'])->name('pemeriksaan.update');
    Route::delete('/pemeriksaan/{id}', [PemeriksaanController::class, 'destroy'])->name('pemeriksaan.destroy');
});