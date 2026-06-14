@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Laporan Penjualan</div>
            <div class="page-subtitle">Rekap pemesanan & pendapatan per periode</div>
        </div>
        <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <form method="GET" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
                <div>
                    <label style="display:block;font-size:.75rem;font-weight:600;color:var(--text-muted);margin-bottom:5px;">Dari</label>
                    <input type="date" name="dari" class="form-control" style="width:150px;"
                           value="{{ $dari->format('Y-m-d') }}">
                </div>
                <div>
                    <label style="display:block;font-size:.75rem;font-weight:600;color:var(--text-muted);margin-bottom:5px;">Sampai</label>
                    <input type="date" name="sampai" class="form-control" style="width:150px;"
                           value="{{ $sampai->format('Y-m-d') }}">
                </div>
                <button type="submit" class="btn btn-ghost btn-sm" style="margin-bottom:1px;">Terapkan</button>
            </form>
            <a href="{{ route('admin.laporan.pdf', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]) }}"
               class="btn btn-primary btn-sm" style="margin-bottom:1px;">
                <i class="bi bi-file-earmark-pdf"></i> Cetak / PDF
            </a>
        </div>
    </div>
</div>

{{-- LAPORAN PREVIEW (mirip hasil PDF) --}}
<div class="card">
    <div style="padding:28px 32px;">

        {{-- Header dokumen --}}
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;padding-bottom:20px;border-bottom:2px solid var(--primary);">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:40px;height:40px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;">
                    <i class="bi bi-water"></i>
                </div>
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.05rem;">Sampan — Laporan Penjualan</div>
                    <div style="font-size:.78rem;color:var(--text-muted);">Rute Pelabuhan Sleko — Kampung Laut</div>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:3px;">PERIODE</div>
                <div style="font-size:.9rem;font-weight:700;color:var(--text-primary);">
                    {{ $dari->translatedFormat('D, d M') }} — {{ $sampai->translatedFormat('D, d M Y') }}
                </div>
            </div>
        </div>

        {{-- SUMMARY --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:20px;margin-bottom:32px;">
            <div>
                <div style="font-size:.78rem;font-weight:600;color:var(--text-muted);margin-bottom:4px;">Tiket terjual</div>
                <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;color:var(--text-primary);">{{ number_format($totalTiket) }}</div>
            </div>
            <div>
                <div style="font-size:.78rem;font-weight:600;color:var(--text-muted);margin-bottom:4px;">Transaksi</div>
                <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;color:var(--text-primary);">{{ number_format($totalTransaksi) }}</div>
            </div>
            <div>
                <div style="font-size:.78rem;font-weight:600;color:var(--text-muted);margin-bottom:4px;">Dibatalkan</div>
                <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;color:{{ $totalDibatalkan > 0 ? 'var(--danger)' : 'var(--text-primary)' }};">
                    {{ number_format($totalDibatalkan) }}
                </div>
            </div>
            <div style="background:var(--primary);border-radius:var(--radius);padding:16px 24px;min-width:200px;">
                <div style="font-size:.72rem;font-weight:600;color:rgba(255,255,255,.7);margin-bottom:4px;">Total pendapatan</div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:800;color:white;">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
            </div>
        </div>

        {{-- RINCIAN HARIAN --}}
        <div style="margin-bottom:32px;">
            <div style="font-weight:700;font-size:.95rem;margin-bottom:14px;">Rincian harian</div>
            <table style="width:100%;border-collapse:collapse;font-size:.875rem;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--border);">
                        <th style="padding:10px 0;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">TANGGAL</th>
                        <th style="padding:10px 0;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">TRANSAKSI</th>
                        <th style="padding:10px 0;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">TIKET</th>
                        <th style="padding:10px 0;text-align:right;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">PENDAPATAN</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rincianHarian as $r)
                <tr style="border-bottom:1px solid var(--border-light);">
                    <td style="padding:12px 0;font-weight:600;">
                        {{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('D, d M') }}
                    </td>
                    <td style="padding:12px 0;text-align:center;">{{ $r->transaksi }}</td>
                    <td style="padding:12px 0;text-align:center;">{{ $r->tiket }}</td>
                    <td style="padding:12px 0;text-align:right;font-weight:700;color:var(--primary);">
                        Rp {{ number_format($r->pendapatan, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:24px 0;text-align:center;color:var(--text-muted);font-size:.875rem;">
                        Tidak ada data untuk periode ini.
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- RINCIAN PER JADWAL --}}
        @if($rincianJadwal->isNotEmpty())
        <div>
            <div style="font-weight:700;font-size:.95rem;margin-bottom:14px;">Rincian per jadwal</div>
            <table style="width:100%;border-collapse:collapse;font-size:.875rem;">
                <thead>
                    <tr style="border-bottom:1.5px solid var(--border);">
                        <th style="padding:10px 0;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);width:80px;">JAM</th>
                        <th style="padding:10px 0;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">KAPAL</th>
                        <th style="padding:10px 0;text-align:center;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);width:80px;">TIKET</th>
                        <th style="padding:10px 0;text-align:right;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">PENDAPATAN</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($rincianJadwal as $r)
                <tr style="border-bottom:1px solid var(--border-light);">
                    <td style="padding:12px 0;font-family:'Poppins',sans-serif;font-weight:700;color:var(--primary);">{{ $r->jam }}</td>
                    <td style="padding:12px 0;">{{ $r->nama_kapal }}</td>
                    <td style="padding:12px 0;text-align:center;font-weight:600;">{{ $r->tiket }}</td>
                    <td style="padding:12px 0;text-align:right;font-weight:700;color:var(--primary);">
                        Rp {{ number_format($r->pendapatan, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Footer --}}
        <div style="margin-top:28px;padding-top:16px;border-top:1px solid var(--border);text-align:right;font-size:.75rem;color:var(--text-muted);">
            Dicetak dari Sampan · {{ now()->translatedFormat('d M Y, H:i') }}
        </div>

    </div>
</div>

@endsection