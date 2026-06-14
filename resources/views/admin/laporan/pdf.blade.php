<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pendapatan — Sampan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1E293B;
            background: #ffffff;
        }

        @page {
            margin: 18mm 15mm 22mm 15mm;
        }

        /* ===== HEADER ===== */
        .header {
            border-bottom: 2.5px solid #0EA5E9;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .header-row {
            display: table;
            width: 100%;
        }
        .header-left {
            display: table-cell;
            vertical-align: middle;
        }
        .header-right {
            display: table-cell;
            text-align: right;
            vertical-align: middle;
        }
        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #0F172A;
            letter-spacing: -0.5px;
        }
        .brand span { color: #0EA5E9; }
        .brand-sub {
            font-size: 9.5px;
            color: #64748B;
            margin-top: 2px;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #0369A1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-period {
            font-size: 9.5px;
            color: #64748B;
            margin-top: 3px;
        }

        /* ===== SUMMARY BOX ===== */
        .summary-wrap {
            display: table;
            width: 100%;
            margin-bottom: 22px;
            border-spacing: 0;
        }
        .summary-cell {
            display: table-cell;
            width: 33.33%;
            padding: 14px 16px;
            border: 1px solid #E2E8F0;
        }
        .summary-cell:first-child { border-radius: 8px 0 0 8px; }
        .summary-cell:last-child  { border-radius: 0 8px 8px 0; border-left: none; }
        .summary-cell.mid         { border-left: none; }
        .s-label {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748B;
            margin-bottom: 5px;
        }
        .s-value {
            font-size: 18px;
            font-weight: bold;
            line-height: 1;
        }
        .s-sub { font-size: 8.5px; color: #94A3B8; margin-top: 3px; }
        .blue  .s-value { color: #0369A1; }
        .green .s-value { color: #15803D; }
        .amber .s-value { color: #B45309; font-size: 14px; }

        /* ===== TABLE ===== */
        .section-label {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748B;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        thead tr {
            background-color: #0F172A;
        }
        thead th {
            padding: 10px 12px;
            text-align: left;
            color: #FFFFFF;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        thead th.right { text-align: right; }
        thead th.center { text-align: center; }

        tbody tr:nth-child(even) { background-color: #F8FAFC; }
        tbody tr:nth-child(odd)  { background-color: #FFFFFF; }

        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #F1F5F9;
            vertical-align: middle;
        }
        tbody td.right  { text-align: right; font-weight: 600; }
        tbody td.center { text-align: center; }
        tbody td.money  { text-align: right; font-weight: bold; color: #0369A1; }
        tbody td.muted  { color: #94A3B8; font-size: 9px; }

        tfoot tr { background-color: #EFF6FF; }
        tfoot td {
            padding: 12px;
            font-weight: bold;
            border-top: 2px solid #0EA5E9;
            font-size: 10.5px;
        }
        tfoot td.money { text-align: right; color: #0369A1; font-size: 12px; }

        /* ===== FOOTER ===== */
        .page-footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            padding: 8px 15mm;
            border-top: 1px solid #E2E8F0;
            display: table;
            width: 100%;
            font-size: 8.5px;
            color: #94A3B8;
        }
        .pf-l { display: table-cell; text-align: left; }
        .pf-r { display: table-cell; text-align: right; }

        .no-data {
            text-align: center;
            padding: 24px;
            color: #94A3B8;
            font-style: italic;
        }
    </style>
</head>
<body>

{{-- FOOTER TETAP --}}
<div class="page-footer">
    <div class="pf-l">Sampan — Sistem Tiket Kapal Penyeberangan Sleko–Kampung Laut</div>
    <div class="pf-r">Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
</div>

{{-- HEADER --}}
<div class="header">
    <div class="header-row">
        <div class="header-left">
            <div class="brand">Sam<span>pan</span></div>
            <div class="brand-sub">Pelabuhan Sleko, Cilacap — Jawa Tengah</div>
        </div>
        <div class="header-right">
            <div class="doc-title">Laporan Pendapatan</div>
            <div class="doc-period">
                Periode: {{ $dari }} s/d {{ $sampai }}
            </div>
        </div>
    </div>
</div>

{{-- SUMMARY --}}
<div class="summary-wrap">
    <div class="summary-cell blue">
        <div class="s-label">Total Booking</div>
        <div class="s-value">{{ number_format($grandTotalBooking) }}</div>
        <div class="s-sub">Transaksi tercatat</div>
    </div>
    <div class="summary-cell green mid">
        <div class="s-label">Tiket Terjual</div>
        <div class="s-value">{{ number_format($grandTotalTiket) }}</div>
        <div class="s-sub">Penumpang terpesan</div>
    </div>
    <div class="summary-cell amber">
        <div class="s-label">Total Pendapatan</div>
        <div class="s-value">Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</div>
        <div class="s-sub">Status lunas saja</div>
    </div>
</div>

{{-- TABLE --}}
<div class="section-label">Rincian Per Tanggal</div>

<table>
    <thead>
        <tr>
            <th style="width:30px;" class="center">#</th>
            <th>Tanggal</th>
            <th class="center">Total Booking</th>
            <th class="center">Total Tiket</th>
            <th class="right">Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporanHarian as $i => $row)
        <tr>
            <td class="center muted">{{ $i + 1 }}</td>
            <td>
                <strong>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}</strong>
                <div class="muted">{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('l') }}</div>
            </td>
            <td class="center">
                <strong>{{ $row->total_booking }}</strong>
                <div class="muted">booking</div>
            </td>
            <td class="center">
                <strong>{{ $row->total_tiket }}</strong>
                <div class="muted">tiket</div>
            </td>
            <td class="money">
                Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="no-data">Tidak ada data untuk periode yang dipilih.</td>
        </tr>
        @endforelse
    </tbody>
    @if($laporanHarian->isNotEmpty())
    <tfoot>
        <tr>
            <td colspan="2"><strong>TOTAL KESELURUHAN</strong></td>
            <td class="center" style="font-weight:bold;">{{ $grandTotalBooking }}</td>
            <td class="center" style="font-weight:bold;">{{ $grandTotalTiket }}</td>
            <td class="money">Rp {{ number_format($grandTotalPendapatan, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
    @endif
</table>

</body>
</html>
