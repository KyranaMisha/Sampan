<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Jadwal;
use App\Models\Kapal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_booking'       => Booking::count(),
            'booking_hari_ini'    => Booking::whereDate('tanggal_booking', today())->count(),
            'sudah_bayar'         => Booking::where('status_pembayaran', 'sudah_bayar')->count(),
            'belum_bayar'         => Booking::where('status_pembayaran', 'belum_bayar')->count(),
            'dibatalkan'          => Booking::where('status_pembayaran', 'dibatalkan')->count(),
            'total_tiket'         => Booking::where('status_pembayaran', '!=', 'dibatalkan')->sum('jumlah_tiket'),
            'total_pendapatan'    => Booking::where('status_pembayaran', '!=', 'dibatalkan')->sum('total_harga'),
            'jadwal_hari_ini'     => Jadwal::whereDate('tanggal', today())->count(),
            'total_kapal'         => Kapal::count(),
        ];

        // Booking terbaru
        $bookingTerbaru = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Jadwal hari ini
        $jadwalHariIni = Jadwal::with(['kapal', 'rute'])
            ->whereDate('tanggal', today())
            ->orderBy('jam_keberangkatan')
            ->get();

        return view('admin.dashboard', compact('stats', 'bookingTerbaru', 'jadwalHariIni'));
    }
}
