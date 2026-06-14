<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->orderByDesc('created_at');

        // Filter pencarian
        if ($request->filled('cari')) {
            $q = $request->cari;
            $query->where(function($subQ) use ($q) {
                $subQ->where('kode_booking', 'like', "%$q%")
                     ->orWhere('nama_penumpang', 'like', "%$q%")
                     ->orWhere('no_hp', 'like', "%$q%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        // Filter tanggal booking
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_booking', $request->tanggal);
        }

        $bookings = $query->paginate(50)->withQueryString();

        // Stats
        $stats = [
            'total'      => Booking::count(),
            'lunas'      => Booking::where('status_pembayaran', 'sudah_bayar')->count(),
            'dibatalkan' => Booking::where('status_pembayaran', 'dibatalkan')->count(),
        ];

        return view('admin.monitoring.index', compact('bookings', 'stats'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,sudah_bayar,dibatalkan',
        ]);

        $statusLama = $booking->status_pembayaran;
        $statusBaru = $request->status_pembayaran;

        if ($statusLama === $statusBaru) {
            return back()->with('success', 'Status tidak berubah.');
        }

        // Jika dibatalkan → kembalikan kursi
        if ($statusBaru === 'dibatalkan' && $statusLama !== 'dibatalkan') {
            $booking->jadwal()->increment('kursi_tersedia', $booking->jumlah_tiket);
        }

        // Jika reaktivasi dari dibatalkan → kurangi kursi
        if ($statusLama === 'dibatalkan' && $statusBaru !== 'dibatalkan') {
            $jadwal = $booking->jadwal;
            if ($jadwal->kursi_tersedia < $booking->jumlah_tiket) {
                return back()->withErrors(['error' => 'Kursi tidak mencukupi untuk mengaktifkan kembali booking ini.']);
            }
            $jadwal->decrement('kursi_tersedia', $booking->jumlah_tiket);
        }

        $booking->update(['status_pembayaran' => $statusBaru]);

        return back()->with('success', 'Status booking berhasil diperbarui.');
    }
}