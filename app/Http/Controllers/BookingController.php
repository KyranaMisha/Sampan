<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function form(Request $request)
    {
        $jadwal_id = $request->query('jadwal_id');

        abort_if(!$jadwal_id, 400, 'Jadwal tidak ditemukan.');

        $jadwal = Jadwal::with(['kapal.tarif', 'rute'])->findOrFail($jadwal_id);
        $tarif  = $jadwal->kapal->tarif;

        abort_if(!$tarif, 404, 'Tarif untuk kapal ini belum diatur. Hubungi admin.');
        abort_if($jadwal->kursi_tersedia <= 0, 422, 'Kursi sudah habis untuk jadwal ini.');

        $expiresAt = now()->addMinutes(6)->timestamp;
        session([
            'booking_expires_at' => $expiresAt,
            'booking_jadwal_id'  => $jadwal->id,
        ]);

        return view('booking.form', compact('jadwal', 'tarif', 'expiresAt'));
    }

    public function proses(Request $request)
    {
        // Validasi timer 6 menit
        $expiresAt = session('booking_expires_at');
        if (!$expiresAt || now()->timestamp > $expiresAt) {
            session()->forget(['booking_expires_at', 'booking_jadwal_id']);
            return redirect()->route('jadwal')
                ->withErrors(['error' => 'Waktu pengisian habis. Silakan pilih jadwal kembali.']);
        }

        $validated = $request->validate([
            'jadwal_id'       => 'required|integer|exists:jadwal,id',
            'nama_penumpang'  => 'required|string|max:100', // nama pemesan
            'no_hp'           => 'required|string|max:20',
            'jumlah_tiket'    => 'required|integer|min:1|max:5',
            'penumpang'       => 'required|array|min:1',
            'penumpang.*'     => 'required|string|max:100',
        ], [
            'nama_penumpang.required' => 'Nama pemesan wajib diisi.',
            'no_hp.required'          => 'Nomor HP wajib diisi.',
            'jumlah_tiket.required'   => 'Jumlah tiket wajib dipilih.',
            'jumlah_tiket.max'        => 'Maksimal 5 tiket per transaksi.',
            'penumpang.required'      => 'Nama penumpang wajib diisi.',
            'penumpang.*.required'    => 'Semua nama penumpang wajib diisi.',
        ]);

        try {
            $booking = DB::transaction(function () use ($validated) {
                $jadwal = Jadwal::with('kapal.tarif')
                    ->lockForUpdate()
                    ->findOrFail($validated['jadwal_id']);

                if ($jadwal->kursi_tersedia < $validated['jumlah_tiket']) {
                    throw new \Exception('Kursi tidak mencukupi. Tersisa: ' . $jadwal->kursi_tersedia . ' kursi.');
                }

                $tarif = $jadwal->kapal->tarif;
                if (!$tarif) {
                    throw new \Exception('Tarif untuk kapal ini belum diatur. Hubungi admin.');
                }

                $total       = $tarif->harga_tiket * $validated['jumlah_tiket'];
                do {
                    $kodeBooking = 'SPK-' . now()->format('md') . '-' . strtoupper(Str::random(4));
                } while (Booking::where('kode_booking', $kodeBooking)->exists());
                // Bersihkan array nama penumpang dari nilai kosong
                $detailPenumpang = array_values(
                    array_filter(
                        array_map('trim', $validated['penumpang']),
                        fn($nama) => $nama !== ''
                    )
                );

                $jadwal->decrement('kursi_tersedia', $validated['jumlah_tiket']);

                $booking = Booking::create([
                    'kode_booking'      => $kodeBooking,
                    'nama_penumpang'    => $validated['nama_penumpang'], // nama pemesan
                    'detail_penumpang'  => $detailPenumpang,             // array nama yang naik
                    'no_hp'             => $validated['no_hp'],
                    'jumlah_tiket'      => $validated['jumlah_tiket'],
                    'total_harga'       => $total,
                    'jadwal_id'         => $jadwal->id,
                    'tanggal_booking'   => today(),
                    'status_pembayaran' => 'belum_bayar',
                ]);

                $qrPath = $this->generateQrCode($booking, $jadwal);
                $booking->update(['qr_code_path' => $qrPath]);

                return $booking;
            });

            session(['penumpang_no_hp' => $booking->no_hp]);
            session()->forget(['booking_expires_at', 'booking_jadwal_id']);

            return redirect()->route('booking.konfirmasi', $booking->kode_booking);

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function tiket(string $kode)
    {
        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', strtoupper($kode))
            ->firstOrFail();

        return view('booking.tiket', compact('booking'));
    }

    public function konfirmasi(string $kode)
    {
        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', strtoupper($kode))
            ->firstOrFail();

        return view('booking.konfirmasi', compact('booking'));
    }

    private function generateQrCode(Booking $booking, Jadwal $jadwal): string
    {
        // Daftar nama penumpang untuk konten QR
        $namaPenumpang = $booking->detail_penumpang
            ? implode(', ', $booking->detail_penumpang)
            : $booking->nama_penumpang;

        $qrContent = implode("\n", [
            'SAMPAN - Tiket Kapal Penyeberangan',
            'Kode     : ' . $booking->kode_booking,
            'Pemesan  : ' . $booking->nama_penumpang,
            'Penumpang: ' . $namaPenumpang,
            'Rute     : ' . $jadwal->rute->pelabuhan_asal . ' -> ' . $jadwal->rute->pelabuhan_tujuan,
            'Kapal    : ' . $jadwal->kapal->nama_kapal,
            'Tgl      : ' . $jadwal->tanggal->format('d/m/Y') . ' ' . substr($jadwal->jam_keberangkatan, 0, 5) . ' WIB',
            'Tiket    : ' . $booking->jumlah_tiket,
        ]);

        $folder   = storage_path('app/public/qrcodes');
        $fileName = 'qrcodes/' . $booking->kode_booking . '.svg';
        $filePath = storage_path('app/public/' . $fileName);

        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        QrCode::format('svg')
            ->size(250)
            ->errorCorrection('M')
            ->generate($qrContent, $filePath);

        return $fileName;
    }
}
