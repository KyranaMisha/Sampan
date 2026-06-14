<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ScanTiketController extends Controller
{
    /**
     * Halaman utama scan tiket.
     */
    public function index()
    {
        $statsHariIni = [
            'total_scan'  => Booking::where('sudah_digunakan', true)
                ->whereDate('digunakan_pada', today())->count(),
            'sudah_bayar' => Booking::where('status_pembayaran', 'sudah_bayar')
                ->whereDate('updated_at', today())->count(),
            'belum_bayar' => Booking::where('status_pembayaran', 'belum_bayar')
                ->where('sudah_digunakan', false)->count(),
        ];

        $riwayatScan = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('sudah_digunakan', true)
            ->whereDate('digunakan_pada', today())
            ->orderByDesc('digunakan_pada')
            ->take(10)
            ->get();

        return view('admin.scan-tiket.index', compact('statsHariIni', 'riwayatScan'));
    }

    /**
     * Verifikasi tiket via AJAX setelah scan QR.
     * POST /admin/verify-ticket
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'kode_booking' => 'required|string',
        ]);

        $rawInput    = trim($request->kode_booking);
        $kodeBooking = $this->ekstrakKodeBooking($rawInput);

        if (!$kodeBooking) {
            return response()->json([
                'status'  => 'error',
                'type'    => 'invalid_format',
                'message' => 'Format QR Code tidak dikenali.',
                'data'    => null,
            ], 422);
        }

        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', strtoupper($kodeBooking))
            ->first();

        // Tidak ditemukan
        if (!$booking) {
            return response()->json([
                'status'  => 'error',
                'type'    => 'not_found',
                'message' => 'Tiket "' . strtoupper($kodeBooking) . '" tidak ditemukan dalam sistem.',
                'data'    => null,
            ], 404);
        }

        // Dibatalkan
        if ($booking->status_pembayaran === 'dibatalkan') {
            return response()->json([
                'status'  => 'error',
                'type'    => 'cancelled',
                'message' => 'Tiket ini telah dibatalkan dan tidak dapat digunakan.',
                'data'    => $this->formatData($booking),
            ], 422);
        }

        // Sudah digunakan sebelumnya
        if ($booking->sudah_digunakan) {
            return response()->json([
                'status'  => 'warning',
                'type'    => 'already_used',
                'message' => 'Tiket ini sudah digunakan pada ' .
                    $booking->digunakan_pada->translatedFormat('d M Y') .
                    ' pukul ' .
                    $booking->digunakan_pada->format('H:i') . ' WIB.',
                'data'    => $this->formatData($booking),
            ], 200);
        }

        // ✅ Valid — tandai sudah digunakan sekarang
        $booking->update([
            'sudah_digunakan' => true,
            'digunakan_pada'  => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'type'    => 'valid',
            'message' => 'Tiket valid. Silakan konfirmasi pembayaran.',
            'data'    => $this->formatData($booking->fresh(['jadwal.kapal', 'jadwal.rute'])),
        ], 200);
    }

    /**
     * Tandai tiket sebagai sudah dibayar.
     * POST /admin/booking/mark-paid
     */
    public function markPaid(Request $request): JsonResponse
    {
        $request->validate([
            'kode_booking' => 'required|string|exists:booking,kode_booking',
        ], [
            'kode_booking.required' => 'Kode booking wajib diisi.',
            'kode_booking.exists'   => 'Booking tidak ditemukan.',
        ]);

        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', strtoupper(trim($request->kode_booking)))
            ->first();

        // Double check
        if (!$booking) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Booking tidak ditemukan.',
            ], 404);
        }

        // Sudah lunas
        if ($booking->status_pembayaran === 'sudah_bayar') {
            return response()->json([
                'status'  => 'info',
                'message' => 'Tiket ini sudah berstatus lunas sebelumnya.',
                'data'    => $this->formatData($booking),
            ], 200);
        }

        // Dibatalkan — tidak bisa ditandai bayar
        if ($booking->status_pembayaran === 'dibatalkan') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tiket dibatalkan tidak dapat ditandai sebagai lunas.',
            ], 422);
        }

        // Update ke sudah_bayar
        $booking->update([
            'status_pembayaran' => 'sudah_bayar',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tiket ' . $booking->kode_booking . ' berhasil ditandai sebagai LUNAS.',
            'data'    => $this->formatData($booking->fresh(['jadwal.kapal', 'jadwal.rute'])),
        ], 200);
    }

    /**
     * Riwayat scan hari ini — endpoint AJAX.
     */
    public function riwayat(Request $request): JsonResponse
    {
        $riwayat = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('sudah_digunakan', true)
            ->when($request->tanggal, fn($q) => $q->whereDate('digunakan_pada', $request->tanggal))
            ->orderByDesc('digunakan_pada')
            ->take(20)
            ->get()
            ->map(fn($b) => $this->formatData($b));

        return response()->json(['status' => 'success', 'data' => $riwayat]);
    }

    // ============================================================
    // PRIVATE HELPERS
    // ============================================================

    /**
     * Ekstrak kode booking dari berbagai format QR content.
     * Support: kode langsung, multi-line, URL.
     */
    private function ekstrakKodeBooking(string $input): ?string
    {
        // Format 1: Kode langsung (SPK-XXXXXXXX-DDMMYY)
        if (preg_match('/^(SPK-[A-Z0-9]+-\d{6})$/i', trim($input), $m)) {
            return strtoupper($m[1]);
        }
        // Format 2: Multi-line (dari QR yang berisi banyak baris)
        if (str_contains($input, "\n")) {
            foreach (explode("\n", $input) as $line) {
                if (preg_match('/kode\s*:\s*(SPK-[A-Z0-9]+-\d{6})/i', $line, $m)) {
                    return strtoupper($m[1]);
                }
            }
        }
        // Format 3: URL
        if (preg_match('/\/(SPK-[A-Z0-9]+-\d{6})/i', $input, $m)) {
            return strtoupper($m[1]);
        }
        // Format 4: Pola SPK di mana saja
        if (preg_match('/(SPK-[A-Z0-9]+-\d{6})/i', $input, $m)) {
            return strtoupper($m[1]);
        }
        return null;
    }

    /**
     * Format data booking untuk response JSON.
     */
    private function formatData(Booking $booking): array
    {
        return [
            'kode_booking'      => $booking->kode_booking,
            'nama_penumpang'    => $booking->nama_penumpang,
            'no_hp'             => $booking->no_hp,
            'jumlah_tiket'      => $booking->jumlah_tiket,
            'total_harga'       => 'Rp ' . number_format($booking->total_harga, 0, ',', '.'),
            'total_harga_raw'   => $booking->total_harga,
            'status_pembayaran' => $booking->status_pembayaran,
            'sudah_digunakan'   => $booking->sudah_digunakan,
            'digunakan_pada'    => $booking->digunakan_pada
                ?->translatedFormat('d M Y, H:i') . ' WIB',
            'jadwal' => [
                'tanggal'    => $booking->jadwal->tanggal->translatedFormat('d F Y'),
                'jam'        => \Carbon\Carbon::parse($booking->jadwal->jam_keberangkatan)->format('H:i') . ' WIB',
                'kapal'      => $booking->jadwal->kapal->nama_kapal,
                'rute_asal'  => $booking->jadwal->rute->pelabuhan_asal,
                'rute_tujuan' => $booking->jadwal->rute->pelabuhan_tujuan,
            ],
        ];
    }
}
