<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kapal;
use Illuminate\Http\Request;

class KapalController extends Controller
{
    public function index()
    {
        $kapals = Kapal::with('tarif')->orderBy('nama_kapal')->get();
        return view('admin.kapal.index', compact('kapals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kapal'          => 'required|string|max:100|unique:kapal,nama_kapal',
            'kapasitas_penumpang' => 'required|integer|min:1|max:500',
        ], [
            'nama_kapal.required'          => 'Nama kapal wajib diisi.',
            'nama_kapal.unique'            => 'Nama kapal sudah digunakan.',
            'kapasitas_penumpang.required' => 'Kapasitas wajib diisi.',
            'kapasitas_penumpang.min'      => 'Kapasitas minimal 1.',
        ]);

        Kapal::create([
            'nama_kapal'          => $request->nama_kapal,
            'kapasitas_penumpang' => $request->kapasitas_penumpang,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kapal "' . $request->nama_kapal . '" berhasil ditambahkan.',
        ]);
    }

    public function update(Request $request, Kapal $kapal)
    {
        $request->validate([
            'nama_kapal'          => 'required|string|max:100|unique:kapal,nama_kapal,' . $kapal->id,
            'kapasitas_penumpang' => 'required|integer|min:1|max:500',
        ], [
            'nama_kapal.required' => 'Nama kapal wajib diisi.',
            'nama_kapal.unique'   => 'Nama kapal sudah digunakan.',
        ]);

        $kapal->update([
            'nama_kapal'          => $request->nama_kapal,
            'kapasitas_penumpang' => $request->kapasitas_penumpang,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kapal berhasil diperbarui.',
        ]);
    }

    public function destroy(Kapal $kapal)
    {
        // Cek apakah kapal punya jadwal mendatang dengan booking
        $adaBooking = $kapal->jadwal()
            ->where('tanggal', '>=', today())
            ->whereHas('booking')
            ->exists();

        if ($adaBooking) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kapal tidak bisa dihapus karena masih memiliki booking aktif.',
            ], 422);
        }

        $namaKapal = $kapal->nama_kapal;

        // Hapus jadwal mendatang yang tidak ada booking
        $kapal->jadwal()->where('tanggal', '>=', today())->whereDoesntHave('booking')->delete();

        // Hapus tarif
        $kapal->tarif()->delete();

        // Hapus kapal
        $kapal->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kapal "' . $namaKapal . '" berhasil dihapus.',
        ]);
    }
}
