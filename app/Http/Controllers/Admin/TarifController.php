<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kapal;
use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        // Tampilkan semua kapal beserta tarifnya (eager load)
        $kapal = Kapal::with('tarif')->orderBy('nama_kapal')->paginate(10);
        return view('admin.tarif.index', compact('kapal'));
    }

    public function create()
    {
        // Hanya tampilkan kapal yang belum punya tarif
        $kapal = Kapal::whereDoesntHave('tarif')->orderBy('nama_kapal')->get();

        if ($kapal->isEmpty()) {
            return redirect()->route('admin.tarif.index')
                ->with('error', 'Semua kapal sudah memiliki tarif. Edit tarif yang ada.');
        }

        return view('admin.tarif.form', ['tarif' => null, 'kapal' => $kapal]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kapal_id'    => 'required|exists:kapal,id|unique:tarif,kapal_id',
            'harga_tiket' => 'required|numeric|min:1000',
        ], [
            'kapal_id.required' => 'Kapal wajib dipilih.',
            'kapal_id.unique'   => 'Kapal ini sudah memiliki tarif. Silakan edit tarif yang ada.',
            'harga_tiket.min'   => 'Harga minimal Rp 1.000.',
        ]);

        Tarif::create($validated);

        return redirect()->route('admin.tarif.index')
            ->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function edit(Tarif $tarif)
    {
        // Saat edit: tampilkan semua kapal (termasuk kapal yang sedang diedit)
        $kapal = Kapal::orderBy('nama_kapal')->get();
        return view('admin.tarif.form', compact('tarif', 'kapal'));
    }

    public function update(Request $request, Tarif $tarif)
    {
        $validated = $request->validate([
            'kapal_id'    => 'required|exists:kapal,id|unique:tarif,kapal_id,' . $tarif->id,
            'harga_tiket' => 'required|numeric|min:1000',
        ], [
            'kapal_id.required' => 'Kapal wajib dipilih.',
            'kapal_id.unique'   => 'Kapal ini sudah memiliki tarif lain.',
            'harga_tiket.min'   => 'Harga minimal Rp 1.000.',
        ]);

        $tarif->update($validated);

        return redirect()->route('admin.tarif.index')
            ->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(Tarif $tarif)
    {
        $tarif->delete();
        return redirect()->route('admin.tarif.index')
            ->with('success', 'Tarif berhasil dihapus.');
    }
}
