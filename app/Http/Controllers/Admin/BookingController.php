<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status_pembayaran', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_booking', $request->tanggal);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_booking', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_penumpang', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        $bookings = $query->paginate(15)->withQueryString();

        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * Update status pembayaran booking.
     * Jika status diubah ke "dibatalkan", kembalikan kursi ke jadwal.
     * Jika status diubah dari "dibatalkan" ke lainnya, kurangi kursi kembali.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status_pembayaran' => 'required|in:belum_bayar,sudah_bayar,dibatalkan',
        ], [
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.in'       => 'Status tidak valid.',
        ]);

        $statusLama = $booking->status_pembayaran;
        $statusBaru = $validated['status_pembayaran'];

        // Tidak perlu proses jika status sama
        if ($statusLama === $statusBaru) {
            return back()->with('success', 'Status sudah sesuai, tidak ada perubahan.');
        }

        // Jika diubah menjadi "dibatalkan" → kembalikan kursi
        if ($statusBaru === 'dibatalkan' && $statusLama !== 'dibatalkan') {
            $booking->jadwal()->increment('kursi_tersedia', $booking->jumlah_tiket);
        }

        // Jika reaktivasi dari "dibatalkan" → kurangi kursi kembali
        if ($statusLama === 'dibatalkan' && $statusBaru !== 'dibatalkan') {
            $jadwal = $booking->jadwal;
            if ($jadwal->kursi_tersedia < $booking->jumlah_tiket) {
                return back()->withErrors([
                    'error' => 'Tidak dapat mengaktifkan kembali booking. Kursi tersedia (' . $jadwal->kursi_tersedia . ') tidak mencukupi untuk ' . $booking->jumlah_tiket . ' tiket.'
                ]);
            }
            $jadwal->decrement('kursi_tersedia', $booking->jumlah_tiket);
        }

        $booking->update(['status_pembayaran' => $statusBaru]);

        $labelStatus = [
            'sudah_bayar' => 'Lunas',
            'belum_bayar' => 'Menunggu Pembayaran',
            'dibatalkan'  => 'Dibatalkan',
        ];

        return back()->with('success', 'Status booking ' . $booking->kode_booking . ' berhasil diubah menjadi "' . $labelStatus[$statusBaru] . '".');
    }
}
