
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;

// Halaman utama SIPENA
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Semua halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Mata Pelajaran
    Route::resource('mata-pelajaran', MataPelajaranController::class);

    // Data Kategori
    Route::resource('kategori', KategoriController::class);

    // Data Materi
    Route::resource('materi', MateriController::class);

    // Download Materi
    Route::get('/materi/{materi}/download', [MateriController::class, 'download'])
        ->name('materi.download');

    // Laporan PDF
    Route::get('/laporan/pdf', [LaporanController::class, 'downloadPdf'])
        ->name('laporan.pdf');

    // Halaman Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Manajemen Pengguna
    Route::get('/pengguna', [PenggunaController::class, 'index'])
        ->name('pengguna.index');

    Route::get('/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit'])
        ->name('pengguna.edit');

    Route::patch('/pengguna/{pengguna}', [PenggunaController::class, 'update'])
        ->name('pengguna.update');

    Route::delete('/pengguna/{pengguna}', [PenggunaController::class, 'destroy'])
        ->name('pengguna.destroy');

    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route autentikasi Laravel Breeze
require __DIR__.'/auth.php';
