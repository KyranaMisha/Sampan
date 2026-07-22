<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BoardingController extends Controller
{
    public function index(Request $request)
    {
        $tanggalHariIni = Carbon::today()->toDateString(); // format: 2025-06-21

        // Debug sementara — hapus setelah confirmed jalan
        // dd($tanggalHariIni, Booking::with('jadwal')->get()->map(fn($b) => [
        //     'kode' => $b->kode_booking,
        //     'tanggal_jadwal' => $b->jadwal?->tanggal,
        // ]));

        $query = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->whereHas('jadwal', function ($q) use ($tanggalHariIni) {
                // Pakai whereDate agar tidak terpengaruh format datetime vs date
                $q->whereDate('tanggal', $tanggalHariIni);
            })
            ->where('status_pembayaran', '!=', 'dibatalkan');

        if ($request->filled('search')) {
            $cari = $request->search;
            $query->where(function ($q) use ($cari) {
                $q->where('kode_booking', 'like', "%{$cari}%")
                    ->orWhere('nama_penumpang', 'like', "%{$cari}%");
            });
        }

        $bookings = $query->get()->sortBy(function ($b) {
            $sudahNaik = $b->sudah_digunakan ? 1 : 0;
            $jam       = $b->jadwal->jam_keberangkatan ?? '00:00';
            return $sudahNaik . '_' . $jam;
        });

        $stats = [
            'sudah_boarding'  => $bookings->where('sudah_digunakan', true)->count(),
            'menunggu'        => $bookings->where('sudah_digunakan', false)->count(),
            'total_penumpang' => $bookings->sum('jumlah_tiket'),
        ];

        return view('petugas.boarding', compact('bookings', 'stats'));
    }

    public function verifyTicket(Request $request)
    {
        $request->validate(['kode_booking' => 'required|string']);

        $input = trim($request->kode_booking);

        if (preg_match('/SPK-[A-Z0-9\-]+/i', $input, $matches)) {
            $kode = strtoupper($matches[0]);
        } else {
            $kode = strtoupper($input);
        }

        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', $kode)
            ->first();

        if (!$booking) {
            return response()->json([
                'valid'   => false,
                'message' => 'Tiket dengan kode "' . $kode . '" tidak ditemukan.',
            ]);
        }

        if ($booking->status_pembayaran === 'dibatalkan') {
            return response()->json([
                'valid'   => false,
                'message' => 'Tiket ini telah dibatalkan.',
            ]);
        }

        if ($booking->sudah_digunakan) {
            return response()->json([
                'valid'           => false,
                'sudah_digunakan' => true,
                'message'         => 'Tiket sudah digunakan pada ' .
                    ($booking->digunakan_pada
                        ? $booking->digunakan_pada->format('d/m/Y H:i')
                        : '-'),
                'data' => $this->formatData($booking),
            ]);
        }

        return response()->json([
            'valid'   => true,
            'message' => 'Tiket cocok dengan manifest.',
            'data'    => $this->formatData($booking),
        ]);
    }

    public function konfirmasiBoarding(Booking $booking)
    {
        if ($booking->sudah_digunakan) {
            return response()->json([
                'success' => false,
                'message' => 'Tiket sudah pernah di-boarding.',
            ], 422);
        }

        if ($booking->status_pembayaran === 'dibatalkan') {
            return response()->json([
                'success' => false,
                'message' => 'Tiket dibatalkan, tidak bisa boarding.',
            ], 422);
        }

        $booking->update([
            'sudah_digunakan'   => true,
            'digunakan_pada'    => now(),
            'status_pembayaran' => 'sudah_bayar',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Boarding dikonfirmasi untuk ' . $booking->nama_penumpang,
        ]);
    }

    private function formatData(Booking $b): array
    {
        $daftarPenumpang = ($b->detail_penumpang && count($b->detail_penumpang) > 0)
            ? $b->detail_penumpang
            : [$b->nama_penumpang];

        return [
            'id'              => $b->id,
            'kode_booking'    => $b->kode_booking,
            'nama_pemesan'    => $b->nama_penumpang,
            'nama_penumpang'  => implode(', ', $daftarPenumpang),
            'daftar_penumpang'=> $daftarPenumpang,
            'no_hp'           => $b->no_hp,
            'jumlah_tiket'    => $b->jumlah_tiket,
            'total_harga'     => $b->total_harga,
            'total_harga_fmt' => 'Rp ' . number_format($b->total_harga, 0, ',', '.'),
            'status_bayar'    => $b->status_pembayaran,
            'sudah_digunakan' => $b->sudah_digunakan,
            'kapal'           => $b->jadwal->kapal->nama_kapal ?? '-',
            'rute'            => ($b->jadwal->rute->pelabuhan_asal ?? '') .
                ' → ' .
                ($b->jadwal->rute->pelabuhan_tujuan ?? ''),
            'tanggal'         => $b->jadwal->tanggal
                ? Carbon::parse($b->jadwal->tanggal)->format('d/m/Y')
                : '-',
            'jam'             => $b->jadwal->jam_keberangkatan
                ? Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i')
                : '-',
        ];
    }
}
