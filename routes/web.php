<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KapalController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ScanTiketController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware('auth');


// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ============================================================
// ROUTE PUBLIK (User)
// ============================================================

Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/jadwal', [HomeController::class, 'jadwal'])->name('jadwal');

Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/form',        [BookingController::class, 'form'])->name('form');
    Route::post('/proses',     [BookingController::class, 'proses'])->name('proses');
    Route::get('/konfirmasi/{kode}', [BookingController::class, 'konfirmasi'])->name('konfirmasi');
});

// ============================================================
// ROUTE AUTH (bawaan Laravel)
// ============================================================
Auth::routes(['register' => false]); // nonaktifkan registrasi publik

// ============================================================
// ROUTE ADMIN (harus login)
// ============================================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kapal',  KapalController::class)->except(['show']);
        Route::resource('jadwal', JadwalController::class)->except(['show']);
        Route::resource('tarif',  TarifController::class)->except(['show']);

        Route::get(
            'booking',
            [AdminBookingController::class, 'index']
        )->name('booking.index');
        Route::patch(
            'booking/{booking}/status',
            [AdminBookingController::class, 'updateStatus']
        )->name('booking.update-status');

        Route::get(
            'laporan',
            [LaporanController::class, 'index']
        )->name('laporan.index');
        Route::get(
            'laporan/pdf',
            [LaporanController::class, 'exportPdf']
        )->name('laporan.pdf');

        // Scan Tiket
        Route::get(
            'scan-tiket',
            [ScanTiketController::class, 'index']
        )->name('scan-tiket.index');
        Route::post(
            'verify-ticket',
            [ScanTiketController::class, 'verify']
        )->name('scan-tiket.verify');
        Route::post(
            'booking/mark-paid',
            [ScanTiketController::class, 'markPaid']
        )->name('scan-tiket.mark-paid');
        Route::get(
            'scan-riwayat',
            [ScanTiketController::class, 'riwayat']
        )->name('scan-tiket.riwayat');
    });

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
