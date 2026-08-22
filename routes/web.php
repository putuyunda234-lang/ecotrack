<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\SetoranSampahController;
use App\Http\Controllers\Admin\VerifikasiSetoranController;
use App\Http\Controllers\LaporanLingkunganController;
use App\Http\Controllers\Admin\KelolaLaporanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('jenis-sampah', JenisSampahController::class);
});

// Route untuk warga - setor sampah
Route::middleware(['auth'])->group(function () {
    Route::get('/setoran-sampah', [SetoranSampahController::class, 'index'])->name('setoran-sampah.index');
    Route::get('/setoran-sampah/create', [SetoranSampahController::class, 'create'])->name('setoran-sampah.create');
    Route::post('/setoran-sampah', [SetoranSampahController::class, 'store'])->name('setoran-sampah.store');
});

// Route untuk warga - laporan lingkungan
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan-lingkungan', [LaporanLingkunganController::class, 'index'])->name('laporan-lingkungan.index');
    Route::get('/laporan-lingkungan/create', [LaporanLingkunganController::class, 'create'])->name('laporan-lingkungan.create');
    Route::post('/laporan-lingkungan', [LaporanLingkunganController::class, 'store'])->name('laporan-lingkungan.store');
    Route::get('/laporan-lingkungan/{laporanLingkungan}', [LaporanLingkunganController::class, 'show'])->name('laporan-lingkungan.show');
});

// Route untuk admin - verifikasi setoran
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/verifikasi-setoran', [VerifikasiSetoranController::class, 'index'])->name('verifikasi-setoran.index');
    Route::post('/verifikasi-setoran/{setoranSampah}/verifikasi', [VerifikasiSetoranController::class, 'verifikasi'])->name('verifikasi-setoran.verifikasi');
    Route::post('/verifikasi-setoran/{setoranSampah}/tolak', [VerifikasiSetoranController::class, 'tolak'])->name('verifikasi-setoran.tolak');

    Route::get('/kelola-laporan', [KelolaLaporanController::class, 'index'])->name('kelola-laporan.index');
    Route::patch('/kelola-laporan/{laporanLingkungan}/status', [KelolaLaporanController::class, 'updateStatus'])->name('kelola-laporan.update-status');
});

require __DIR__.'/auth.php';
