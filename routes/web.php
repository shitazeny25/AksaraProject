<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProgresController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'beranda')->name('beranda');

// Bisa diakses SEBELUM login (maupun sesudah login)
Route::get('/belajar/level', [BelajarController::class, 'level'])->name('belajar.level');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.masuk')->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:5,1');
    Route::view('/daftar', 'auth.daftar')->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

// Harus login dulu
Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');

    Route::prefix('belajar')->name('belajar.')->group(function () {
        Route::get('/{level}/mapel', [BelajarController::class, 'mapel'])->name('mapel');
        Route::get('/{level}/{mapel}/topik', [BelajarController::class, 'topik'])->name('topik');
        Route::get('/{level}/{mapel}/video/{no}', [BelajarController::class, 'video'])->whereNumber('no')->name('video');
        Route::get('/{level}/{mapel}/kuis/{no}', [BelajarController::class, 'kuis'])->whereNumber('no')->name('kuis');
    });
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/progresku', 'progresku')->name('progresku');
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');
});

Route::middleware('auth')->prefix('pengaturan')->group(function () {
    Route::get('/{tab}', [PengaturanController::class, 'tampil'])->whereIn('tab', ['profil', 'akun', 'belajar'])->name('pengaturan');
    Route::post('/profil', [PengaturanController::class, 'profil'])->name('pengaturan.profil');
    Route::post('/akun', [PengaturanController::class, 'akun'])->name('pengaturan.akun');
    Route::post('/sandi', [PengaturanController::class, 'sandi'])->name('pengaturan.sandi');
    Route::post('/belajar', [PengaturanController::class, 'belajar'])->name('pengaturan.belajar');
});

Route::post('/belajar/progres-video', [ProgresController::class, 'simpanVideo'])
    ->middleware('auth')->name('belajar.progres');

Route::post('/belajar/progres-kuis', [ProgresController::class, 'simpanKuis'])
->middleware('auth')->name('belajar.progres-kuis');