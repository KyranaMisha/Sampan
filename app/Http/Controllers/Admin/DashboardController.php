<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Kapal;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_booking'    => Booking::count(),
            'booking_hari_ini' => Booking::whereDate('tanggal_booking', today())->count(),
            'total_kapal'      => Kapal::count(),
            'jadwal_aktif'     => Jadwal::where('tanggal', '>=', today())->count(),
            'pendapatan_hari_ini' => Booking::whereDate('tanggal_booking', today())
                ->where('status_pembayaran', 'sudah_bayar')
                ->sum('total_harga'),
            'booking_belum_bayar' => Booking::where('status_pembayaran', 'belum_bayar')->count(),
        ];

        $bookingTerbaru = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $jadwalHariIni = Jadwal::with(['kapal', 'rute'])
            ->whereDate('tanggal', today())
            ->orderBy('jam_keberangkatan')
            ->get();

        return view('admin.dashboard', compact('stats', 'bookingTerbaru', 'jadwalHariIni'));
    }
}
