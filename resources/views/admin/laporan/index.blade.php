@extends('layouts.admin')
@section('title', 'Laporan Booking')
@section('page-title', 'Laporan')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Laporan Pemesanan</div>
            <div class="page-subtitle">Rekapitulasi data booking dan pendapatan</div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="filter-bar">
    <form method="GET">
        <div class="filter-field">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
        </div>
        <div class="filter-field">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i> Tampilkan</button>
            <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn btn-sm" style="background:var(--danger);color:white;">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        </div>
    </form>
</div>

{{-- SUMMARY CARDS --}}
<div class="grid-3" style="margin-bottom:24px;">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Booking</div>
            <div class="stat-value">{{ $bookings->count() }}</div>
            <div class="stat-sub">Dalam periode ini</div>
        </div>
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);"><i class="bi bi-ticket-perforated"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Tiket Terjual</div>
            <div class="stat-value">{{ $totalTiket }}</div>
            <div class="stat-sub">Tiket keseluruhan</div>
        </div>
        <div class="stat-icon" style="background:var(--accent-light);color:var(--accent);"><i class="bi bi-people"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Pendapatan Lunas</div>
            <div class="stat-value" style="font-size:1.4rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="stat-sub">Status sudah bayar</div>
        </div>
        <div class="stat-icon" style="background:var(--warning-light);color:var(--warning);"><i class="bi bi-cash-coin"></i></div>
    </div>
</div>

{{-- TABLE --}}
<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-table" style="color:var(--primary);margin-right:8px;"></i>Detail Pemesanan</h3>
        <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn btn-sm" style="background:var(--danger);color:white;">
            <i class="bi bi-download"></i> Download PDF
        </a>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tgl Booking</th>
                    <th>Kode Booking</th>
                    <th>Penumpang</th>
                    <th>Jadwal & Rute</th>
                    <th>Tiket</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $i => $b)
            <tr>
                <td style="color:var(--text-muted);font-size:.8rem;">{{ $i+1 }}</td>
                <td style="font-size:.82rem;">{{ $b->tanggal_booking->format('d/m/Y') }}</td>
                <td><code class="booking-code">{{ $b->kode_booking }}</code></td>
                <td>
                    <div style="font-weight:600;font-size:.875rem;">{{ $b->nama_penumpang }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $b->no_hp }}</div>
                </td>
                <td>
                    <div style="font-size:.82rem;font-weight:600;">{{ $b->jadwal->tanggal->format('d/m/Y') }} · {{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $b->jadwal->rute->pelabuhan_asal }} → {{ $b->jadwal->rute->pelabuhan_tujuan }}</div>
                </td>
                <td style="text-align:center;font-weight:700;">{{ $b->jumlah_tiket }}</td>
                <td style="font-weight:600;color:var(--primary);">Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                <td>
                    @if($b->status_pembayaran === 'sudah_bayar')
                        <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                    @elseif($b->status_pembayaran === 'dibatalkan')
                        <span class="badge badge-danger"><i class="bi bi-x-circle-fill"></i> Batal</span>
                    @else
                        <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Menunggu</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8"><div class="empty-state"><div class="empty-icon"><i class="bi bi-file-earmark-x"></i></div><p>Tidak ada data untuk periode ini.</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
