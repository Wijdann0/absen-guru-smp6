<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Route Dashboard (Home)
Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');

// OPTION 1: Routes manual untuk Guru (lebih aman)
Route::prefix('guru')->group(function () {
    Route::get('/', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/create', [GuruController::class, 'create'])->name('guru.create');
    Route::post('/', [GuruController::class, 'store'])->name('guru.store');
    Route::get('/{guru}/edit', [GuruController::class, 'edit'])->name('guru.edit');
    Route::put('/{guru}', [GuruController::class, 'update'])->name('guru.update');
    Route::delete('/{guru}', [GuruController::class, 'destroy'])->name('guru.destroy');
});

// OPTION 1: Routes manual untuk Absensi (lebih aman)
Route::prefix('absensi')->group(function () {
    Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/create', [AbsensiController::class, 'create'])->name('absensi.create');
    Route::post('/', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::delete('/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
});

// OPTION 2: Atau jika mau pakai resource, exclude method yang tidak ada
// Route::resource('guru', GuruController::class)->except(['show']);
// Route::resource('absensi', AbsensiController::class)->except(['show', 'edit', 'update']);

// Routes untuk Laporan
Route::prefix('laporan')->group(function () {
    Route::get('/guru', [LaporanController::class, 'laporanGuru'])->name('laporan.guru');
    Route::get('/keseluruhan', [LaporanController::class, 'laporanKeseluruhan'])->name('laporan.keseluruhan');
});