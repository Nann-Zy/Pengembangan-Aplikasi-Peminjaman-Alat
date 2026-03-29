<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\Peminjam;

// ── Halaman utama redirect ke login ──────────────────
Route::get('/', fn() => redirect()->route('login'));

// ── Route bawaan Breeze (login, register, dll) ───────
require __DIR__.'/auth.php';

// ════════════════════════════════════════════════════
//  ADMIN ROUTES
// ════════════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
        ->name('dashboard');

    // User Management
    Route::resource('users', Admin\UserController::class);

    // Alat & Kategori
    Route::resource('kategoris', Admin\KategoriController::class);
    Route::resource('alats', Admin\AlatController::class);

    // Peminjaman & Pengembalian
    Route::resource('peminjamans', Admin\PeminjamanController::class);
    Route::resource('pengembalians', Admin\PengembalianController::class);

    // Log Aktivitas
    Route::get('/activity-logs', [Admin\ActivityLogController::class, 'index'])
        ->name('activity-logs.index');
});

// ════════════════════════════════════════════════════
//  PETUGAS ROUTES
// ════════════════════════════════════════════════════
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

    Route::get('/dashboard', [Petugas\DashboardController::class, 'index'])
        ->name('dashboard');

    // Setujui / tolak peminjaman
    Route::get('/peminjamans', [Petugas\PeminjamanController::class, 'index'])
        ->name('peminjamans.index');
    Route::patch('/peminjamans/{peminjaman}/setujui', [Petugas\PeminjamanController::class, 'setujui'])
        ->name('peminjamans.setujui');
    Route::patch('/peminjamans/{peminjaman}/tolak', [Petugas\PeminjamanController::class, 'tolak'])
        ->name('peminjamans.tolak');

    // Proses pengembalian
    Route::get('/pengembalians', [Petugas\PengembalianController::class, 'index'])
        ->name('pengembalians.index');
    Route::get('/pengembalians/{peminjaman}/proses', [Petugas\PengembalianController::class, 'create'])
        ->name('pengembalians.create');
    Route::post('/pengembalians/{peminjaman}', [Petugas\PengembalianController::class, 'store'])
        ->name('pengembalians.store');

    // Laporan
    Route::get('/laporan', [Petugas\LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/cetak', [Petugas\LaporanController::class, 'cetak'])
        ->name('laporan.cetak');
});

// ════════════════════════════════════════════════════
//  PEMINJAM ROUTES
// ════════════════════════════════════════════════════
Route::middleware(['auth', 'role:peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {

    Route::get('/dashboard', [Peminjam\DashboardController::class, 'index'])
        ->name('dashboard');

    // Lihat daftar alat
    Route::get('/alats', [Peminjam\AlatController::class, 'index'])
        ->name('alats.index');

    // Ajukan & lihat peminjaman
    Route::get('/peminjamans', [Peminjam\PeminjamanController::class, 'index'])
        ->name('peminjamans.index');
    Route::get('/peminjamans/create', [Peminjam\PeminjamanController::class, 'create'])
        ->name('peminjamans.create');
    Route::post('/peminjamans', [Peminjam\PeminjamanController::class, 'store'])
        ->name('peminjamans.store');

    // Pengembalian oleh peminjam
    Route::get('/pengembalians', [Peminjam\PengembalianController::class, 'index'])
        ->name('pengembalians.index');
});