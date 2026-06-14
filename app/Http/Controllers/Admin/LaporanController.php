<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->orderByDesc('tanggal_booking');

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_booking', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_booking', '<=', $request->sampai);
        }

        $bookings       = $query->get();
        $totalPendapatan = $bookings->where('status_pembayaran', 'sudah_bayar')->sum('total_harga');
        $totalTiket      = $bookings->sum('jumlah_tiket');

        return view('admin.laporan.index', compact('bookings', 'totalPendapatan', 'totalTiket'));
    }

    public function exportPdf(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_booking', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_booking', '<=', $request->sampai);
        }

        // Group by tanggal untuk laporan harian
        $laporanHarian = $query
            ->selectRaw("
            DATE(tanggal_booking) as tanggal,
            COUNT(*) as total_booking,
            SUM(jumlah_tiket) as total_tiket,
            SUM(CASE WHEN status_pembayaran = 'sudah_bayar' THEN total_harga ELSE 0 END) as total_pendapatan
        ")
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        $grandTotalBooking    = $laporanHarian->sum('total_booking');
        $grandTotalTiket      = $laporanHarian->sum('total_tiket');
        $grandTotalPendapatan = $laporanHarian->sum('total_pendapatan');

        $dari   = $request->dari   ? \Carbon\Carbon::parse($request->dari)->format('d/m/Y')   : 'Semua';
        $sampai = $request->sampai ? \Carbon\Carbon::parse($request->sampai)->format('d/m/Y') : 'Semua';

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'laporanHarian',
            'grandTotalBooking',
            'grandTotalTiket',
            'grandTotalPendapatan',
            'dari',
            'sampai'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-sampan-' . now()->format('Ymd-His') . '.pdf');
    }
}
