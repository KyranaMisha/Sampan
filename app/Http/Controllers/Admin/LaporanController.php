<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->filled('dari')   ? Carbon::parse($request->dari)   : Carbon::now()->startOfWeek();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai) : Carbon::now();

        $data = $this->ambilData($dari, $sampai);

        return view('admin.laporan.index', array_merge($data, [
            'dari'   => $dari,
            'sampai' => $sampai,
        ]));
    }

    public function exportPdf(Request $request)
    {
        $dari   = $request->filled('dari')   ? Carbon::parse($request->dari)   : Carbon::now()->startOfWeek();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai) : Carbon::now();

        $data = $this->ambilData($dari, $sampai);

        $pdf = Pdf::loadView('admin.laporan.pdf', array_merge($data, [
            'dari'   => $dari,
            'sampai' => $sampai,
        ]))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-sampan-' . now()->format('Ymd') . '.pdf');
    }

    private function ambilData(Carbon $dari, Carbon $sampai): array
    {
        // Query base: booking dalam rentang tanggal
        $base = Booking::with(['jadwal.kapal'])
            ->whereDate('tanggal_booking', '>=', $dari)
            ->whereDate('tanggal_booking', '<=', $sampai);

        // Summary
        $totalTiket      = (clone $base)->where('status_pembayaran', '!=', 'dibatalkan')->sum('jumlah_tiket');
        $totalTransaksi  = (clone $base)->count();
        $totalDibatalkan = (clone $base)->where('status_pembayaran', 'dibatalkan')->count();
        $totalPendapatan = (clone $base)->where('status_pembayaran', '!=', 'dibatalkan')->sum('total_harga');

        // Rincian harian
        $rincianHarian = DB::table('booking')
            ->selectRaw('DATE(tanggal_booking) as tanggal, COUNT(*) as transaksi, SUM(jumlah_tiket) as tiket, SUM(CASE WHEN status_pembayaran != "dibatalkan" THEN total_harga ELSE 0 END) as pendapatan')
            ->whereDate('tanggal_booking', '>=', $dari)
            ->whereDate('tanggal_booking', '<=', $sampai)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Rincian per jadwal (jam + kapal, aggregated)
        $rincianJadwal = DB::table('booking')
            ->join('jadwal', 'booking.jadwal_id', '=', 'jadwal.id')
            ->join('kapal', 'jadwal.kapal_id', '=', 'kapal.id')
            ->selectRaw('TIME_FORMAT(jadwal.jam_keberangkatan, "%H:%i") as jam, kapal.nama_kapal, SUM(booking.jumlah_tiket) as tiket, SUM(CASE WHEN booking.status_pembayaran != "dibatalkan" THEN booking.total_harga ELSE 0 END) as pendapatan')
            ->whereDate('booking.tanggal_booking', '>=', $dari)
            ->whereDate('booking.tanggal_booking', '<=', $sampai)
            ->groupBy('jadwal.jam_keberangkatan', 'kapal.nama_kapal')
            ->orderBy('jadwal.jam_keberangkatan')
            ->get();

        return compact('totalTiket', 'totalTransaksi', 'totalDibatalkan', 'totalPendapatan', 'rincianHarian', 'rincianJadwal');
    }
}