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
    /**
     * Tampilkan form booking untuk jadwal tertentu.
     */
    public function form(Request $request)
    {
        $jadwal_id = $request->query('jadwal_id');

        abort_if(!$jadwal_id, 400, 'Jadwal tidak ditemukan.');

        $jadwal = Jadwal::with(['kapal.tarif', 'rute'])->findOrFail($jadwal_id);
        $tarif  = $jadwal->kapal->tarif;

        abort_if(!$tarif, 404, 'Tarif untuk kapal ini belum diatur. Hubungi admin.');
        abort_if($jadwal->kursi_tersedia <= 0, 422, 'Kursi sudah habis untuk jadwal ini.');

        // Simpan timestamp expired untuk timer 3 menit
        $expiresAt = now()->addMinutes(3)->timestamp;
        session([
            'booking_expires_at' => $expiresAt,
            'booking_jadwal_id'  => $jadwal->id,
        ]);

        return view('booking.form', compact('jadwal', 'tarif', 'expiresAt'));
    }


    public function proses(Request $request)
    {
        // Validasi timer 3 menit
        $expiresAt = session('booking_expires_at');

        if (!$expiresAt || now()->timestamp > $expiresAt) {
            session()->forget(['booking_expires_at', 'booking_jadwal_id']);
            return redirect()
                ->route('jadwal')
                ->withErrors(['error' => 'Waktu pengisian habis (3 menit). Silakan pilih jadwal kembali.']);
        }

        $validated = $request->validate([
            'jadwal_id'      => 'required|integer|exists:jadwal,id',
            'nama_penumpang' => 'required|string|max:100',
            'no_hp'          => 'required|string|max:20',
            'jumlah_tiket'   => 'required|integer|min:1|max:20',
        ], [
            'jadwal_id.required'      => 'Jadwal tidak valid.',
            'jadwal_id.exists'        => 'Jadwal tidak ditemukan.',
            'nama_penumpang.required' => 'Nama penumpang wajib diisi.',
            'no_hp.required'          => 'Nomor HP wajib diisi.',
            'jumlah_tiket.required'   => 'Jumlah tiket wajib dipilih.',
            'jumlah_tiket.min'        => 'Minimal 1 tiket.',
            'jumlah_tiket.max'        => 'Maksimal 20 tiket per transaksi.',
        ]);

        try {
            $booking = DB::transaction(function () use ($validated) {


                $jadwal = Jadwal::with('kapal.tarif')
                    ->lockForUpdate()
                    ->findOrFail($validated['jadwal_id']);

                if ($jadwal->kursi_tersedia < $validated['jumlah_tiket']) {
                    throw new \Exception(
                        'Kursi tidak mencukupi. Tersisa: ' . $jadwal->kursi_tersedia . ' kursi.'
                    );
                }

                $tarif = $jadwal->kapal->tarif;
                if (!$tarif) {
                    throw new \Exception('Tarif untuk kapal ini belum diatur. Hubungi admin.');
                }

                $total = $tarif->harga_tiket * $validated['jumlah_tiket'];

                // Kurangi kursi tersedia
                $jadwal->decrement('kursi_tersedia', $validated['jumlah_tiket']);

                // Generate kode booking 
                $kodeBooking = 'SPK-' . strtoupper(Str::random(8)) . '-' . now()->format('dmy');

                // Simpan booking ke database
                $booking = Booking::create([
                    'kode_booking'      => $kodeBooking,
                    'nama_penumpang'    => $validated['nama_penumpang'],
                    'no_hp'             => $validated['no_hp'],
                    'jumlah_tiket'      => $validated['jumlah_tiket'],
                    'total_harga'       => $total,
                    'jadwal_id'         => $jadwal->id,
                    'tanggal_booking'   => today(),
                    'status_pembayaran' => 'belum_bayar',
                ]);

                // Generate & simpan QR Code
                $qrPath = $this->generateQrCode($booking, $jadwal);
                $booking->update(['qr_code_path' => $qrPath]);

                return $booking;
            });

            // Hapus session timer setelah booking berhasil
            session()->forget(['booking_expires_at', 'booking_jadwal_id']);

            return redirect()
                ->route('booking.konfirmasi', $booking->kode_booking)
                ->with('success', 'Booking berhasil! Tunjukkan tiket ini kepada petugas di pelabuhan.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Halaman konfirmasi & tiket setelah booking berhasil.
     */
    public function konfirmasi(string $kode)
    {
        $booking = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('kode_booking', strtoupper($kode))
            ->firstOrFail();

        return view('booking.konfirmasi', compact('booking'));
    }

    /**
     * ============================================================
     * GENERATE QR CODE
     * Membuat file SVG QR Code dan menyimpannya ke storage.
     *
     * @param  Booking  $booking   — data booking yang baru dibuat
     * @param  Jadwal   $jadwal    — data jadwal dengan relasi kapal & rute
     * @return string              — path relatif dari storage/app/public/
     * ============================================================
     */
    private function generateQrCode(Booking $booking, Jadwal $jadwal): string
    {
        // Konten yang di-encode ke dalam QR
        $qrContent = implode("\n", [
            'SAMPAN - Tiket Kapal Penyeberangan',
            'Kode  : ' . $booking->kode_booking,
            'Nama  : ' . $booking->nama_penumpang,
            'Rute  : ' . $jadwal->rute->pelabuhan_asal . ' -> ' . $jadwal->rute->pelabuhan_tujuan,
            'Kapal : ' . $jadwal->kapal->nama_kapal,
            'Tgl   : ' . $jadwal->tanggal->format('d/m/Y') . ' ' . substr($jadwal->jam_keberangkatan, 0, 5) . ' WIB',
            'Tiket : ' . $booking->jumlah_tiket,
        ]);

        // Path penyimpanan
        $folder   = storage_path('app/public/qrcodes');
        $fileName = 'qrcodes/' . $booking->kode_booking . '.svg';
        $filePath = storage_path('app/public/' . $fileName);

        // Buat folder jika belum ada
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        // Generate dan simpan QR Code sebagai file SVG
        QrCode::format('svg')
            ->size(250)
            ->errorCorrection('M')
            ->generate($qrContent, $filePath);

        return $fileName;
    }
}
