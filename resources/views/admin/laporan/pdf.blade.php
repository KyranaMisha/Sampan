<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan — Sampan</title>
    <style>
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'DejaVu Sans',Arial,sans-serif;font-size:11px;color:#1E293B;background:white; }
        @page { margin:18mm 15mm; }

        .header { display:table;width:100%;padding-bottom:14px;border-bottom:2px solid #0EA5E9;margin-bottom:20px; }
        .header-left  { display:table-cell;vertical-align:middle; }
        .header-right { display:table-cell;vertical-align:middle;text-align:right; }
        .brand { font-size:16px;font-weight:bold;color:#0F172A; }
        .brand-sub { font-size:9px;color:#64748B;margin-top:2px; }
        .periode-label { font-size:8px;font-weight:bold;text-transform:uppercase;letter-spacing:.5px;color:#94A3B8; }
        .periode-val { font-size:10px;font-weight:bold;margin-top:2px; }

        .summary { display:table;width:100%;margin-bottom:22px;border-spacing:0; }
        .sum-cell { display:table-cell;width:25%;padding:14px 16px;vertical-align:top;border:1px solid #E2E8F0; }
        .sum-cell:first-child { border-radius:8px 0 0 8px; }
        .sum-cell:last-child  { background:#0EA5E9;border-color:#0EA5E9;border-radius:0 8px 8px 0; }
        .sum-label { font-size:8px;font-weight:bold;text-transform:uppercase;letter-spacing:.5px;color:#64748B;margin-bottom:4px; }
        .sum-label-white { font-size:8px;font-weight:bold;text-transform:uppercase;letter-spacing:.5px;color:rgba(255,255,255,.7);margin-bottom:4px; }
        .sum-val { font-size:18px;font-weight:bold;color:#0F172A;line-height:1; }
        .sum-val-white { font-size:14px;font-weight:bold;color:white;line-height:1; }

        .section-title { font-size:11px;font-weight:bold;margin-bottom:10px; }
        table { width:100%;border-collapse:collapse;font-size:10px;margin-bottom:24px; }
        thead th { padding:9px 10px;text-align:left;font-size:8.5px;font-weight:bold;text-transform:uppercase;letter-spacing:.4px;color:#64748B;border-bottom:1.5px solid #0F172A; }
        thead th.right  { text-align:right; }
        thead th.center { text-align:center; }
        tbody td { padding:10px 10px;border-bottom:1px solid #F1F5F9;vertical-align:middle; }
        tbody td.right  { text-align:right;font-weight:600;color:#0369A1; }
        tbody td.center { text-align:center; }
        tbody td.jam { font-weight:bold;color:#0EA5E9; }
        tbody tr:nth-child(even) { background:#F8FAFC; }

        .footer { margin-top:16px;padding-top:10px;border-top:1px solid #E2E8F0;text-align:right;font-size:8.5px;color:#94A3B8; }

        .page-footer { position:fixed;bottom:0;left:0;right:0;padding:6px 0;border-top:1px solid #E2E8F0;display:table;width:100%;font-size:8px;color:#94A3B8; }
        .pf-l { display:table-cell; }
        .pf-r { display:table-cell;text-align:right; }
    </style>
</head>
<body>

<div class="page-footer">
    <div class="pf-l">Sampan — Sistem Tiket Kapal Penyeberangan Sleko–Kampung Laut</div>
    <div class="pf-r">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
</div>

{{-- HEADER --}}
<div class="header">
    <div class="header-left">
        <div class="brand">Sampan — Laporan Penjualan</div>
        <div class="brand-sub">Rute Pelabuhan Sleko — Kampung Laut</div>
    </div>
    <div class="header-right">
        <div class="periode-label">Periode</div>
        <div class="periode-val">
            {{ $dari->translatedFormat('D, d M') }} — {{ $sampai->translatedFormat('D, d M Y') }}
        </div>
    </div>
</div>

{{-- SUMMARY --}}
<div class="summary">
    <div class="sum-cell">
        <div class="sum-label">Tiket terjual</div>
        <div class="sum-val">{{ number_format($totalTiket) }}</div>
    </div>
    <div class="sum-cell">
        <div class="sum-label">Transaksi</div>
        <div class="sum-val">{{ number_format($totalTransaksi) }}</div>
    </div>
    <div class="sum-cell">
        <div class="sum-label">Dibatalkan</div>
        <div class="sum-val" style="{{ $totalDibatalkan > 0 ? 'color:#EF4444;' : '' }}">{{ $totalDibatalkan }}</div>
    </div>
    <div class="sum-cell">
        <div class="sum-label-white">Total pendapatan</div>
        <div class="sum-val-white">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
    </div>
</div>

{{-- RINCIAN HARIAN --}}
<div class="section-title">Rincian harian</div>
<table>
    <thead>
        <tr>
            <th>TANGGAL</th>
            <th class="center">TRANSAKSI</th>
            <th class="center">TIKET</th>
            <th class="right">PENDAPATAN</th>
        </tr>
    </thead>
    <tbody>
    @forelse($rincianHarian as $r)
    <tr>
        <td style="font-weight:600;">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('D, d M Y') }}</td>
        <td class="center">{{ $r->transaksi }}</td>
        <td class="center">{{ $r->tiket }}</td>
        <td class="right">Rp {{ number_format($r->pendapatan, 0, ',', '.') }}</td>
    </tr>
    @empty
    <tr><td colspan="4" style="text-align:center;padding:16px;color:#94A3B8;">Tidak ada data.</td></tr>
    @endforelse
    </tbody>
</table>

{{-- RINCIAN PER JADWAL --}}
@if($rincianJadwal->isNotEmpty())
<div class="section-title">Rincian per jadwal</div>
<table>
    <thead>
        <tr>
            <th style="width:70px;">JAM</th>
            <th>KAPAL</th>
            <th class="center" style="width:60px;">TIKET</th>
            <th class="right">PENDAPATAN</th>
        </tr>
    </thead>
    <tbody>
    @foreach($rincianJadwal as $r)
    <tr>
        <td class="jam">{{ $r->jam }}</td>
        <td>{{ $r->nama_kapal }}</td>
        <td class="center">{{ $r->tiket }}</td>
        <td class="right">Rp {{ number_format($r->pendapatan, 0, ',', '.') }}</td>
    </tr>
    @endforeach
    </tbody>
</table>
@endif

<div class="footer">Dicetak dari Sampan · {{ now()->translatedFormat('d M Y, H:i') }} WIB</div>

</body>
</html>