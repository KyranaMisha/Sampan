<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Tampilkan tiket langsung berdasarkan no_hp dari session.
     * Tidak perlu form pencarian.
     */
    public function index()
    {
        $noHp = session('penumpang_no_hp');

        // Tidak ada session → belum pernah booking
        if (!$noHp) {
            return view('tiket.index', ['tikets' => collect(), 'adaSesi' => false]);
        }

        $tikets = Booking::with(['jadwal.kapal', 'jadwal.rute'])
            ->where('no_hp', $noHp)
            ->orderByDesc('tanggal_booking')
            ->get();

        return view('tiket.index', ['tikets' => $tikets, 'adaSesi' => true]);
    }
}
