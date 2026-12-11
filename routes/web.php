<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CultivationCycleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\FeedingScheduleController;
use App\Http\Controllers\FishSeedController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TugasBesarController;
use App\Http\Controllers\WaterQualityController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

// Halaman 1-3 dari file Excel tugas besar (publik, tanpa login).
Route::prefix('tugas')->name('tugas.')->controller(TugasBesarController::class)->group(function () {
    Route::get('profil-proyek', 'profil')->name('profil');
    Route::get('pemetaan-materi', 'pemetaan')->name('pemetaan');
    Route::get('penilaian', 'penilaian')->name('penilaian');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hanya admin yang boleh menghapus data master & siklus.
    Route::middleware('role:admin')->group(function () {
        Route::delete('kolam/{pond}', [PondController::class, 'destroy'])->name('kolam.destroy');
        Route::delete('benih/{seed}', [FishSeedController::class, 'destroy'])->name('benih.destroy');
        Route::delete('siklus/{cycle}', [CultivationCycleController::class, 'destroy'])->name('siklus.destroy');
    });

    Route::resource('kolam', PondController::class)->parameters(['kolam' => 'pond'])->except('destroy');
    Route::resource('benih', FishSeedController::class)->parameters(['benih' => 'seed'])->except(['show', 'destroy']);

    Route::resource('siklus', CultivationCycleController::class)->parameters(['siklus' => 'cycle'])->except('destroy');
    Route::post('siklus/{cycle}/panen', [CultivationCycleController::class, 'panen'])->name('siklus.panen');
    Route::post('siklus/{cycle}/jadwal-pakan', [FeedingScheduleController::class, 'generate'])->name('siklus.generate-pakan');

    Route::resource('kualitas-air', WaterQualityController::class)->parameters(['kualitas-air' => 'reading'])->except('show');

    Route::resource('jadwal-pakan', FeedingScheduleController::class)->parameters(['jadwal-pakan' => 'feeding'])->except('show');
    Route::patch('jadwal-pakan/{feeding}/selesai', [FeedingScheduleController::class, 'selesai'])->name('jadwal-pakan.selesai');

    Route::resource('distribusi', DistributionController::class)->parameters(['distribusi' => 'distribution'])->except('show');

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('laporan/csv', [ReportController::class, 'csv'])->name('laporan.csv');
});
