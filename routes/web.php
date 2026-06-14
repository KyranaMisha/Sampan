<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\KelolaJadwalController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ScanTiketController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;

// ============================================================
// PUBLIK — Penumpang
// ============================================================
Route::get('/',       [HomeController::class, 'index'])->name('beranda');
Route::get('/jadwal', [HomeController::class, 'jadwal'])->name('jadwal');

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/form',              [BookingController::class, 'form'])->name('form');
    Route::post('/proses',           [BookingController::class, 'proses'])->name('proses');
    Route::get('/konfirmasi/{kode}', [BookingController::class, 'konfirmasi'])->name('konfirmasi');
    Route::get('/tiket/{kode}',      [BookingController::class, 'tiket'])->name('tiket');
});

Route::get('/tiket-saya', [TiketController::class, 'index'])->name('tiket.cari');

// ============================================================
// AUTH
// ============================================================
Auth::routes(['register' => false]);

// ============================================================
// ADMIN
// ============================================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Rekapitulasi
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Monitoring Booking
        Route::get('monitoring',
            [MonitoringController::class, 'index'])->name('monitoring');
        Route::patch('monitoring/{booking}/status',
            [MonitoringController::class, 'updateStatus'])->name('monitoring.status');

        // Kelola Jadwal & Tarif
        Route::get('kelola-jadwal',
            [KelolaJadwalController::class, 'index'])->name('kelola-jadwal');
        Route::post('kelola-jadwal/store',
            [KelolaJadwalController::class, 'store'])->name('kelola-jadwal.store');
        Route::post('kelola-jadwal/hapus',
            [KelolaJadwalController::class, 'hapus'])->name('kelola-jadwal.hapus');
        Route::post('kelola-jadwal/update',
            [KelolaJadwalController::class, 'update'])->name('kelola-jadwal.update');

        // Laporan
        Route::get('laporan',
            [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/pdf',
            [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Scan Tiket (tetap ada)
        Route::get('scan-tiket',
            [ScanTiketController::class, 'index'])->name('scan-tiket.index');
        Route::post('verify-ticket',
            [ScanTiketController::class, 'verify'])->name('scan-tiket.verify');
        Route::post('booking/mark-paid',
            [ScanTiketController::class, 'markPaid'])->name('scan-tiket.mark-paid');
    });