<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\JadwalLatihanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\TurnamenController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::resource('anggota', AnggotaController::class);
    Route::resource('pelatih', PelatihController::class);
    Route::resource('jadwal', JadwalLatihanController::class);
    Route::resource('absensi', AbsensiController::class);
    Route::resource('turnamen', TurnamenController::class);
    Route::resource('prestasi', PrestasiController::class);

    // Rute tambahan pelatih
    Route::get('/pelatih/{pelatih}/show', [PelatihController::class, 'show'])->name('pelatih.show');
    Route::post('/pelatih/{pelatih}/assign', [PelatihController::class, 'assignAnggota'])->name('pelatih.assign');
    Route::delete('/pelatih/{pelatih}/remove/{anggota}', [PelatihController::class, 'removeAnggota'])->name('pelatih.remove');

    Route::get('/absensi-saya', [AbsensiController::class, 'myAttendance'])->name('absensi.member');
});