<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kapal;
use Illuminate\Http\Request;

class KapalController extends Controller
{
    public function index()
    {
        $kapal = Kapal::with('tarif')->withCount('jadwal')->paginate(10);
        return view('admin.kapal.index', compact('kapal'));
    }

    public function create()
    {
        return view('admin.kapal.form', ['kapal' => null]);
    }

    public function store(Request $request)
    {
        // ============================================================
        // VALIDASI — hanya dua field, tidak ada gate sama sekali
        // ============================================================
        $validated = $request->validate([
            'nama_kapal'          => 'required|string|max:100',
            'kapasitas_penumpang' => 'required|integer|min:1|max:60',
        ], [
            'nama_kapal.required'          => 'Nama kapal wajib diisi.',
            'nama_kapal.string'            => 'Nama kapal harus berupa teks.',
            'nama_kapal.max'               => 'Nama kapal maksimal 100 karakter.',
            'kapasitas_penumpang.required' => 'Kapasitas penumpang wajib diisi.',
            'kapasitas_penumpang.integer'  => 'Kapasitas harus berupa angka bulat.',
            'kapasitas_penumpang.min'      => 'Kapasitas minimal 1 penumpang.',
            'kapasitas_penumpang.max'      => 'Kapasitas maksimal 60 penumpang.',
        ]);

        Kapal::create($validated);

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Kapal "' . $validated['nama_kapal'] . '" berhasil ditambahkan.');
    }

    public function edit(Kapal $kapal)
    {
        return view('admin.kapal.form', compact('kapal'));
    }

    public function update(Request $request, Kapal $kapal)
    {
        $validated = $request->validate([
            'nama_kapal'          => 'required|string|max:100',
            'kapasitas_penumpang' => 'required|integer|min:1|max:60',
        ], [
            'nama_kapal.required'          => 'Nama kapal wajib diisi.',
            'kapasitas_penumpang.required' => 'Kapasitas penumpang wajib diisi.',
            'kapasitas_penumpang.min'      => 'Kapasitas minimal 1 penumpang.',
        ]);

        $kapal->update($validated);

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Data kapal "' . $validated['nama_kapal'] . '" berhasil diperbarui.');
    }

    public function destroy(Kapal $kapal)
    {
        $namaKapal = $kapal->nama_kapal;
        $kapal->delete();

        return redirect()
            ->route('admin.kapal.index')
            ->with('success', 'Kapal "' . $namaKapal . '" berhasil dihapus.');
    }
}
