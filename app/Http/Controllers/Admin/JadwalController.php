<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kapal;
use App\Models\Rute;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with(['kapal', 'rute'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_keberangkatan');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('kapal_id')) {
            $query->where('kapal_id', $request->kapal_id);
        }

        $jadwal = $query->paginate(20)->withQueryString();
        $kapal  = Kapal::orderBy('nama_kapal')->get();

        return view('admin.jadwal.index', compact('jadwal', 'kapal'));
    }

    public function create()
    {
        $kapal = Kapal::orderBy('nama_kapal')->get();
        $rute  = Rute::all();
        return view('admin.jadwal.form', compact('kapal', 'rute') + ['jadwal' => null]);
    }

    public function store(Request $request)
    {
        // ============================================================
        // VALIDASI
        // ============================================================
        $rules = [
            'kapal_id'          => 'required|exists:kapal,id',
            'rute_id'           => 'required|exists:rute,id',
            'tanggal'           => 'required|date|after_or_equal:today',
            'jam_keberangkatan' => 'required|array|min:1',
            'jam_keberangkatan.*' => 'required|date_format:H:i',
        ];

        // Validasi tambahan jika mode berulang
        if ($request->boolean('jadwal_berulang')) {
            $rules['hari_berulang'] = 'required|array|min:1';
            $rules['hari_berulang.*'] = 'integer|between:0,6';
        }

        $validated = $request->validate($rules, [
            'kapal_id.required'           => 'Kapal wajib dipilih.',
            'rute_id.required'            => 'Rute wajib dipilih.',
            'tanggal.required'            => 'Tanggal mulai wajib diisi.',
            'tanggal.after_or_equal'      => 'Tanggal tidak boleh di masa lalu.',
            'jam_keberangkatan.required'  => 'Minimal satu jam keberangkatan.',
            'jam_keberangkatan.min'       => 'Minimal satu jam keberangkatan.',
            'hari_berulang.required'      => 'Pilih minimal satu hari untuk jadwal berulang.',
        ]);

        $kapal         = Kapal::findOrFail($validated['kapal_id']);
        $jadwalBerulang = $request->boolean('jadwal_berulang');
        $hariDipilih   = $request->input('hari_berulang', []);
        $jamList       = array_unique($validated['jam_keberangkatan']);
        $tanggalMulai  = Carbon::parse($validated['tanggal']);
        $tanggalAkhir  = $jadwalBerulang
            ? $tanggalMulai->copy()->addMonth()
            : $tanggalMulai;

        try {
            DB::transaction(function () use (
                $validated,
                $kapal,
                $jadwalBerulang,
                $hariDipilih,
                $jamList,
                $tanggalMulai,
                $tanggalAkhir
            ) {
                $totalDibuat = 0;
                $totalSkip   = 0;

                if ($jadwalBerulang) {
                    // ================================================
                    // MODE BERULANG: loop setiap hari dari mulai s/d +1bln
                    // ================================================
                    $cursor = $tanggalMulai->copy();

                    while ($cursor->lte($tanggalAkhir)) {
                        // Cek apakah hari ini termasuk hari yang dipilih
                        // Carbon: 0=Minggu, 1=Senin, ..., 6=Sabtu
                        if (in_array($cursor->dayOfWeek, $hariDipilih)) {
                            foreach ($jamList as $jam) {
                                $result = $this->buatSatuJadwal(
                                    $validated['kapal_id'],
                                    $validated['rute_id'],
                                    $cursor->format('Y-m-d'),
                                    $jam . ':00',
                                    $kapal->kapasitas_penumpang
                                );
                                $result ? $totalDibuat++ : $totalSkip++;
                            }
                        }
                        $cursor->addDay();
                    }
                } else {
                    // ================================================
                    // MODE TUNGGAL: hanya tanggal yang dipilih
                    // ================================================
                    foreach ($jamList as $jam) {
                        $result = $this->buatSatuJadwal(
                            $validated['kapal_id'],
                            $validated['rute_id'],
                            $tanggalMulai->format('Y-m-d'),
                            $jam . ':00',
                            $kapal->kapasitas_penumpang
                        );
                        $result ? $totalDibuat++ : $totalSkip++;
                    }
                }

                // Simpan info ke session untuk ditampilkan
                session([
                    'jadwal_dibuat' => $totalDibuat,
                    'jadwal_skip'   => $totalSkip,
                ]);
            });

            $dibuat = session('jadwal_dibuat', 0);
            $skip   = session('jadwal_skip', 0);
            session()->forget(['jadwal_dibuat', 'jadwal_skip']);

            $pesan = $dibuat . ' jadwal berhasil dibuat';
            if ($skip > 0) {
                $pesan .= ', ' . $skip . ' dilewati (duplikat)';
            }

            return redirect()
                ->route('admin.jadwal.index')
                ->with('success', $pesan . '.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal membuat jadwal: ' . $e->getMessage()]);
        }
    }

    public function edit(Jadwal $jadwal)
    {
        $kapal = Kapal::orderBy('nama_kapal')->get();
        $rute  = Rute::all();
        return view('admin.jadwal.form', compact('jadwal', 'kapal', 'rute'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kapal_id'          => 'required|exists:kapal,id',
            'rute_id'           => 'required|exists:rute,id',
            'tanggal'           => 'required|date',
            'jam_single'        => 'required|date_format:H:i',
            'kursi_tersedia'    => 'required|integer|min:0',
        ], [
            'jam_single.required'      => 'Jam keberangkatan wajib diisi.',
            'kursi_tersedia.required'  => 'Kursi tersedia wajib diisi.',
        ]);

        $jadwal->update([
            'kapal_id'          => $validated['kapal_id'],
            'rute_id'           => $validated['rute_id'],
            'tanggal'           => $validated['tanggal'],
            'jam_keberangkatan' => $validated['jam_single'] . ':00',
            'kursi_tersedia'    => $validated['kursi_tersedia'],
        ]);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    // ============================================================
    // PRIVATE: Buat satu jadwal dengan pencegahan duplikat
    // Return true jika berhasil, false jika duplikat
    // ============================================================
    private function buatSatuJadwal(
        int    $kapalId,
        int    $ruteId,
        string $tanggal,
        string $jam,
        int    $kapasitas
    ): bool {
        // Cek duplikat: kapal + tanggal + jam yang sama
        $exists = Jadwal::where('kapal_id', $kapalId)
            ->where('tanggal', $tanggal)
            ->where('jam_keberangkatan', $jam)
            ->exists();

        if ($exists) {
            return false; // Skip duplikat
        }

        Jadwal::create([
            'kapal_id'          => $kapalId,
            'rute_id'           => $ruteId,
            'tanggal'           => $tanggal,
            'jam_keberangkatan' => $jam,
            'kursi_tersedia'    => $kapasitas,
        ]);

        return true;
    }
}
