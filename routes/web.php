<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BelajarController;

Route::view('/', 'beranda')->name('beranda');

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.masuk')->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:5,1');
    Route::view('/daftar', 'auth.daftar')->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');
});

Route::middleware('auth')->prefix('belajar')->name('belajar.')->group(function () {
    Route::get('/level', [BelajarController::class, 'level'])->name('level');
    Route::get('/{level}/mapel', [BelajarController::class, 'mapel'])->name('mapel');
    Route::get('/{level}/{mapel}/topik', [BelajarController::class, 'topik'])->name('topik');
});

Route::get('/{level}/{mapel}/video/{no}', [BelajarController::class, 'video'])->whereNumber('no')->name('video');