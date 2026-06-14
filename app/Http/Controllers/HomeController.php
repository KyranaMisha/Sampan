<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Rute;
use App\Services\WeatherService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private WeatherService $weather) {}

    public function index()
    {
        $cuaca = $this->weather->getCuacaPerairan();

        // Buat array 7 hari ke depan untuk date picker
        $tanggalPicker = [];
        for ($i = 0; $i < 7; $i++) {
            $tanggal = Carbon::today()->addDays($i);
            $tanggalPicker[] = [
                'tanggal'    => $tanggal->format('Y-m-d'),
                'hari_singkat' => $tanggal->translatedFormat('D'),  // Sen, Sel, Rab
                'hari_angka' => $tanggal->format('j'),              // 13, 14, 15
                'bulan_singkat' => $tanggal->translatedFormat('M'), // Jun, Jul
                'is_today'   => $tanggal->isToday(),
                'carbon'     => $tanggal,
            ];
        }

        return view('beranda', compact('cuaca', 'tanggalPicker'));
    }

    /**
     * Halaman jadwal — ditampilkan berdasarkan tanggal yang dipilih.
     * Diakses via GET /jadwal?tanggal=2026-06-13
     */
    public function jadwal(Request $request)
    {
        // Default: hari ini
        $tanggalDipilih = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        // Pastikan tanggal tidak di masa lalu
        if ($tanggalDipilih->isPast() && !$tanggalDipilih->isToday()) {
            $tanggalDipilih = Carbon::today();
        }

        // Array 7 hari untuk date picker di halaman jadwal
        $tanggalPicker = [];
        for ($i = 0; $i < 7; $i++) {
            $tgl = Carbon::today()->addDays($i);
            $tanggalPicker[] = [
                'tanggal'       => $tgl->format('Y-m-d'),
                'hari_singkat'  => $tgl->translatedFormat('D'),
                'hari_angka'    => $tgl->format('j'),
                'bulan_singkat' => $tgl->translatedFormat('M'),
                'is_selected'   => $tgl->isSameDay($tanggalDipilih),
                'carbon'        => $tgl,
            ];
        }

        // Ambil jadwal untuk tanggal yang dipilih
        // Filter hanya rute Sleko → Kampung Laut (rute_id = 1)
        // Bisa diperluas untuk kedua rute jika perlu
        $jadwals = Jadwal::with(['kapal.tarif', 'rute'])
            ->whereDate('tanggal', $tanggalDipilih)
            ->orderBy('jam_keberangkatan')
            ->get();

        return view('jadwal', compact('jadwals', 'tanggalDipilih', 'tanggalPicker'));
    }
}