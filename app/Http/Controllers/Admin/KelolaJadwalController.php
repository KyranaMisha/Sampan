<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kapal;
use App\Models\Rute;
use App\Models\Tarif;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelolaJadwalController extends Controller
{
    public function index()
    {
        // Tampilkan jadwal unik (template) berdasarkan kapal + jam
        // Diambil dari jadwal yang ada mulai hari ini
        $rawJadwal = Jadwal::with(['kapal.tarif', 'rute'])
            ->where('tanggal', '>=', today())
            ->orderBy('jam_keberangkatan')
            ->get();

        // Kelompokkan per kapal_id + jam
        $templates = $rawJadwal
            ->groupBy(function($j) {
                return $j->kapal_id . '||' . substr($j->jam_keberangkatan, 0, 5);
            })
            ->map(function($group) {
                $first      = $group->first();
                $hariAda    = $group->pluck('tanggal')
                                ->map(fn($d) => Carbon::parse($d)->dayOfWeek)
                                ->unique()
                                ->sort()
                                ->values()
                                ->toArray();
                $isPermanen = count($hariAda) === 7;

                $namaHari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
                $hariLabel = collect($hariAda)->map(fn($h) => $namaHari[$h])->implode(', ');

                return (object)[
                    'jam'        => substr($first->jam_keberangkatan, 0, 5),
                    'kapal'      => $first->kapal,
                    'rute'       => $first->rute,
                    'kursi'      => $first->kapal->kapasitas_penumpang,
                    'tarif'      => $first->kapal->tarif?->harga_tiket ?? 0,
                    'pola'       => $isPermanen ? 'permanen' : 'berulang',
                    'hari_label' => $hariLabel,
                    'hari'       => $hariAda,
                    'jumlah'     => $group->count(),
                ];
            })
            ->values();

        $kapals = Kapal::with('tarif')->orderBy('nama_kapal')->get();
        $rutes  = Rute::all();

        return view('admin.kelola-jadwal.index', compact('templates', 'kapals', 'rutes'));
    }

    /**
     * Buat jadwal baru (permanen atau berulang).
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'jam'      => 'required|date_format:H:i',
            'kapal_id' => 'required|exists:kapal,id',
            'kapasitas'=> 'required|integer|min:1',
            'tarif'    => 'required|numeric|min:0',
            'pola'     => 'required|in:permanen,berulang',
        ]);

        $kapal = Kapal::findOrFail($request->kapal_id);

        // Update kapasitas kapal
        $kapal->update(['kapasitas_penumpang' => $request->kapasitas]);

        // Update atau buat tarif
        if ($kapal->tarif) {
            $kapal->tarif->update(['harga_tiket' => $request->tarif]);
        } else {
            Tarif::create(['kapal_id' => $kapal->id, 'harga_tiket' => $request->tarif]);
        }

        // Default rute (Sleko → Kampung Laut)
        $rute   = Rute::first();
        $jam    = $request->jam . ':00';
        $dibuat = 0;
        $skip   = 0;

        if ($request->pola === 'permanen') {
            // Setiap hari selama 30 hari ke depan
            for ($i = 0; $i < 30; $i++) {
                $tanggal = today()->addDays($i)->format('Y-m-d');
                [$dibuat, $skip] = $this->buatJadwal($kapal->id, $rute->id, $tanggal, $jam, $request->kapasitas, $dibuat, $skip);
            }
        } else {
            // Berulang pada hari tertentu dalam rentang tanggal
            $request->validate([
                'tanggal_mulai' => 'required|date',
                'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
                'hari_operasi'  => 'required|array|min:1',
                'hari_operasi.*'=> 'integer|between:0,6',
            ]);

            $hari   = array_map('intval', $request->hari_operasi);
            $cursor = Carbon::parse($request->tanggal_mulai);
            $akhir  = Carbon::parse($request->tanggal_akhir);

            while ($cursor->lte($akhir)) {
                if (in_array($cursor->dayOfWeek, $hari)) {
                    $tanggal = $cursor->format('Y-m-d');
                    [$dibuat, $skip] = $this->buatJadwal($kapal->id, $rute->id, $tanggal, $jam, $request->kapasitas, $dibuat, $skip);
                }
                $cursor->addDay();
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => "$dibuat jadwal berhasil dibuat" . ($skip > 0 ? ", $skip dilewati (duplikat)" : "") . ".",
        ]);
    }

    /**
     * Hapus semua jadwal mendatang untuk kombinasi kapal + jam tertentu.
     */
    public function hapus(Request $request): JsonResponse
    {
        $request->validate([
            'kapal_id' => 'required|exists:kapal,id',
            'jam'      => 'required|string',
        ]);

        $hapus = Jadwal::where('kapal_id', $request->kapal_id)
            ->where('jam_keberangkatan', 'like', $request->jam . '%')
            ->where('tanggal', '>=', today())
            ->whereDoesntHave('booking')
            ->delete();

        $adaBooking = Jadwal::where('kapal_id', $request->kapal_id)
            ->where('jam_keberangkatan', 'like', $request->jam . '%')
            ->where('tanggal', '>=', today())
            ->count();

        $msg = "$hapus jadwal dihapus.";
        if ($adaBooking > 0) {
            $msg .= " $adaBooking jadwal tidak bisa dihapus karena sudah memiliki booking.";
        }

        return response()->json(['status' => 'success', 'message' => $msg]);
    }

    /**
     * Helper: buat satu jadwal dengan cek duplikat.
     */
    private function buatJadwal(int $kapalId, int $ruteId, string $tanggal, string $jam, int $kapasitas, int $dibuat, int $skip): array
    {
        $exists = Jadwal::where('kapal_id', $kapalId)
            ->where('tanggal', $tanggal)
            ->where('jam_keberangkatan', $jam)
            ->exists();

        if ($exists) {
            return [$dibuat, $skip + 1];
        }

        Jadwal::create([
            'kapal_id'          => $kapalId,
            'rute_id'           => $ruteId,
            'tanggal'           => $tanggal,
            'jam_keberangkatan' => $jam,
            'kursi_tersedia'    => $kapasitas,
        ]);

        return [$dibuat + 1, $skip];
    }
}