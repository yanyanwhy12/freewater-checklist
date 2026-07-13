<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PemeriksaanController;

Route::get('/', function () {
    return view('home');
});

Route::resource('pemeriksaan', PemeriksaanController::class);

Route::get('/history',[PemeriksaanController::class,'history'])
->name('history');

Route::get('/pdf',[PemeriksaanController::class,'pdf'])
->name('pdf');