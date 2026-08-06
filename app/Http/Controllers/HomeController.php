<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Rute;
use App\Services\WeatherService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $cuaca = app(WeatherService::class)->getCuacaPerairan();
        $rutes = Rute::all();

        $tanggalPicker = collect(range(0, 6))->map(function ($i) {
            $tgl = today()->addDays($i);
            return [
                'tanggal'      => $tgl->format('Y-m-d'),
                'hari_singkat' => $tgl->translatedFormat('D'),
                'hari_angka'   => $tgl->format('d'),
                'bulan_singkat'=> $tgl->translatedFormat('M'),
                'is_today'     => $i === 0,
            ];
        });

        return view('beranda', compact('cuaca', 'tanggalPicker', 'rutes'));
    }

    public function jadwal(Request $request)
    {
        $tanggal        = $request->query('tanggal', today()->format('Y-m-d'));
        $ruteId         = $request->query('rute_id');
        $tanggalDipilih = Carbon::parse($tanggal);

        $tanggalPicker = collect(range(0, 6))->map(function ($i) use ($tanggal) {
            $tgl = today()->addDays($i);
            return [
                'tanggal'       => $tgl->format('Y-m-d'),
                'hari_singkat'  => $tgl->translatedFormat('D'),
                'hari_angka'    => $tgl->format('d'),
                'bulan_singkat' => $tgl->translatedFormat('M'),
                'is_selected'   => $tgl->format('Y-m-d') === $tanggal,
            ];
        });

        $query = Jadwal::with(['kapal.tarif', 'rute'])
            ->where('tanggal', $tanggalDipilih->format('Y-m-d'))
            ->orderBy('jam_keberangkatan');

        // Filter rute kalau dipilih
        if ($ruteId) {
            $query->where('rute_id', $ruteId);
        }

        $jadwals      = $query->get();
        $rutes        = Rute::all();
        $ruteDipilih  = $ruteId ? Rute::find($ruteId) : null;

        return view('jadwal', compact('jadwals', 'tanggalDipilih', 'tanggalPicker', 'rutes', 'ruteDipilih'));
    }
}
