<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Rute;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(private WeatherService $weather) {}

    public function index()
    {
        $cuaca = $this->weather->getCuacaPerairan();
        $rute  = Rute::all();

        // Jadwal hari ini dan 6 hari ke depan
        $jadwalTersedia = Jadwal::with(['kapal', 'rute'])
            ->where('tanggal', '>=', today())
            ->where('kursi_tersedia', '>', 0)
            ->orderBy('tanggal')
            ->orderBy('jam_keberangkatan')
            ->take(6)
            ->get();

        return view('beranda', compact('cuaca', 'rute', 'jadwalTersedia'));
    }

    public function jadwal(Request $request)
    {
        $query = Jadwal::with(['kapal', 'rute'])
            ->where('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->orderBy('jam_keberangkatan');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('rute_id')) {
            $query->where('rute_id', $request->rute_id);
        }

        $jadwal = $query->paginate(10)->withQueryString();
        $rute   = Rute::all();

        return view('jadwal', compact('jadwal', 'rute'));
    }
}
