<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\KelolaJadwalController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ScanTiketController;
use App\Http\Controllers\Petugas\BoardingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KapalController;


// ============================================================
// HALAMAN PUBLIK (Penumpang)
// ============================================================
Route::get('/',       [HomeController::class, 'index'])->name('beranda');
Route::get('/jadwal', [HomeController::class, 'jadwal'])->name('jadwal');

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/form',               [BookingController::class, 'form'])->name('form');
    Route::post('/proses',            [BookingController::class, 'proses'])->name('proses');
    Route::get('/konfirmasi/{kode}',  [BookingController::class, 'konfirmasi'])->name('konfirmasi');
    Route::get('/tiket/{kode}',       [BookingController::class, 'tiket'])->name('tiket');
});

Route::get('/tiket-saya', [TiketController::class, 'index'])->name('tiket.cari');

// ============================================================
// LOGIN PETUGAS (halaman tersendiri, tanpa auth)
// ============================================================
Route::get('/petugas/login', function () {
    if (Auth::check() && Auth::user()->isPetugas()) {
        return redirect()->route('petugas.boarding');
    }
    return view('petugas.login');
})->name('petugas.login')->middleware('guest');

// ============================================================
// AUTH (Laravel default — login admin pakai halaman ini)
// ============================================================
Auth::routes(['register' => false]);

// ============================================================
// ADMIN (auth + admin middleware)
// ============================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',           [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring');
    Route::patch('/monitoring/{booking}/status', [MonitoringController::class, 'updateStatus'])->name('monitoring.updateStatus');
    Route::get('/kelola-jadwal',        [KelolaJadwalController::class, 'index'])->name('kelola-jadwal');
    Route::post('/kelola-jadwal/store', [KelolaJadwalController::class, 'store'])->name('kelola-jadwal.store');
    Route::post('/kelola-jadwal/hapus', [KelolaJadwalController::class, 'hapus'])->name('kelola-jadwal.hapus');
    Route::post('/kelola-jadwal/update', [KelolaJadwalController::class, 'update'])->name('kelola-jadwal.update');
    Route::get('/laporan',     [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/scan-tiket',           [ScanTiketController::class, 'index'])->name('scan-tiket');
    Route::post('/scan-tiket/verify',   [ScanTiketController::class, 'verify'])->name('scan-tiket.verify');
    Route::post('/scan-tiket/{booking}/mark-paid', [ScanTiketController::class, 'markPaid'])->name('scan-tiket.markPaid');
    Route::get('/kapal',              [KapalController::class, 'index'])->name('kapal.index');
    Route::post('/kapal',             [KapalController::class, 'store'])->name('kapal.store');
    Route::put('/kapal/{kapal}',      [KapalController::class, 'update'])->name('kapal.update');
    Route::delete('/kapal/{kapal}',   [KapalController::class, 'destroy'])->name('kapal.destroy');
});

// ============================================================
// PETUGAS (auth + petugas middleware)
// ============================================================
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'petugas'])->group(function () {
    Route::get('/boarding',                          [BoardingController::class, 'index'])->name('boarding');
    Route::post('/scan/verify',                      [BoardingController::class, 'verifyTicket'])->name('scan.verify');
    Route::post('/boarding/{booking}/konfirmasi',    [BoardingController::class, 'konfirmasiBoarding'])->name('boarding.konfirmasi');
});
