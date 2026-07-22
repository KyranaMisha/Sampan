@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Rekapitulasi')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Rekapitulasi</div>
            <div class="page-subtitle">Ringkasan data booking & operasional hari ini</div>
        </div>
        <span style="font-size:.82rem;color:var(--text-muted);">
            {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid-4" style="margin-bottom:24px;">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Booking</div>
            <div class="stat-value">{{ number_format($stats['total_booking']) }}</div>
            <div class="stat-sub">Semua waktu</div>
        </div>
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);">
            <i class="bi bi-ticket-perforated"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Booking Hari Ini</div>
            <div class="stat-value">{{ $stats['booking_hari_ini'] }}</div>
            <div class="stat-sub">{{ now()->format('d M Y') }}</div>
        </div>
        <div class="stat-icon" style="background:var(--accent-light);color:var(--accent);">
            <i class="bi bi-calendar-check"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Belum Bayar</div>
            <div class="stat-value" style="color:var(--warning);">{{ $stats['belum_bayar'] }}</div>
            <div class="stat-sub">Perlu konfirmasi</div>
        </div>
        <div class="stat-icon" style="background:var(--warning-light);color:var(--warning);">
            <i class="bi bi-clock-history"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Jadwal Hari Ini</div>
            <div class="stat-value">{{ $stats['jadwal_hari_ini'] }}</div>
            <div class="stat-sub">Keberangkatan aktif</div>
        </div>
        <div class="stat-icon" style="background:#F3E8FF;color:#7C3AED;">
            <i class="bi bi-calendar3"></i>
        </div>
    </div>
</div>

{{-- PENDAPATAN BANNER --}}
<div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
            border-radius:var(--radius-lg);padding:20px 28px;margin-bottom:24px;
            display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
        <div style="font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;
                    color:rgba(255,255,255,.7);margin-bottom:5px;">Total Pendapatan</div>
        <div style="font-family:'Poppins',sans-serif;font-size:1.8rem;font-weight:800;color:white;">
            Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}
        </div>
        <div style="font-size:.78rem;color:rgba(255,255,255,.6);margin-top:3px;">
            {{ number_format($stats['total_tiket']) }} tiket terjual ·
            {{ $stats['sudah_bayar'] }} transaksi lunas ·
            {{ $stats['dibatalkan'] }} dibatalkan
        </div>
    </div>
    <a href="{{ route('admin.laporan.index') }}"
       style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;
              background:rgba(255,255,255,.15);color:white;border:1.5px solid rgba(255,255,255,.3);
              border-radius:var(--radius-sm);font-size:.875rem;font-weight:600;text-decoration:none;
              transition:all .2s;"
       onmouseover="this.style.background='rgba(255,255,255,.25)'"
       onmouseout="this.style.background='rgba(255,255,255,.15)'">
        <i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">

    {{-- BOOKING TERBARU --}}
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="bi bi-clock-history" style="color:var(--primary);margin-right:8px;"></i>
                Booking Terbaru
            </h3>
            <a href="{{ route('admin.monitoring') }}" class="btn btn-ghost btn-sm">
                Lihat Semua
            </a>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penumpang</th>
                        <th>Jadwal</th>
                        <th style="text-align:center;">Tiket</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($bookingTerbaru as $b)
                <tr>
                    <td>
                        <code style="font-family:'Courier New',monospace;font-size:.75rem;
                                     font-weight:700;color:var(--primary-dark);
                                     background:var(--primary-light);padding:2px 7px;border-radius:5px;">
                            {{ $b->kode_booking }}
                        </code>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:.875rem;">{{ $b->nama_penumpang }}</div>
                        <div style="font-size:.72rem;color:var(--text-muted);">{{ $b->no_hp }}</div>
                    </td>
                    <td>
                        <div style="font-size:.82rem;font-weight:600;">
                            {{ $b->jadwal->tanggal->format('d/m') }}
                            · {{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }}
                        </div>
                        <div style="font-size:.72rem;color:var(--text-muted);">
                            {{ $b->jadwal->kapal->nama_kapal }}
                        </div>
                    </td>
                    <td style="text-align:center;font-weight:700;">{{ $b->jumlah_tiket }}</td>
                    <td>
                        @if($b->status_pembayaran === 'sudah_bayar')
                            <span class="badge badge-success">
                                <i class="bi bi-check-circle-fill"></i> Lunas
                            </span>
                        @elseif($b->status_pembayaran === 'dibatalkan')
                            <span class="badge badge-danger">
                                <i class="bi bi-x-circle-fill"></i> Batal
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <i class="bi bi-clock-fill"></i> Menunggu
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <p>Belum ada booking</p>
                        </div>
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- JADWAL HARI INI --}}
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="bi bi-calendar-day" style="color:var(--primary);margin-right:8px;"></i>
                Jadwal Hari Ini
            </h3>
            <span style="font-size:.75rem;color:var(--text-muted);">
                {{ $jadwalHariIni->count() }} jadwal
            </span>
        </div>
        <div style="padding:8px;">
            @forelse($jadwalHariIni as $j)
            <div style="display:flex;align-items:center;gap:12px;padding:10px 12px;
                        border-radius:var(--radius-sm);transition:background .15s;margin-bottom:2px;"
                 onmouseover="this.style.background='var(--bg)'"
                 onmouseout="this.style.background='transparent'">
                <div style="width:50px;height:50px;border-radius:var(--radius-sm);
                            background:var(--primary-light);display:flex;align-items:center;
                            justify-content:center;flex-shrink:0;">
                    <span style="font-family:'Poppins',sans-serif;font-size:.82rem;
                                 font-weight:800;color:var(--primary);">
                        {{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}
                    </span>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.85rem;
                                white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $j->kapal->nama_kapal }}
                    </div>
                    <div style="font-size:.72rem;color:var(--text-muted);">
                        {{ $j->rute->pelabuhan_asal }} → {{ $j->rute->pelabuhan_tujuan }}
                    </div>
                </div>
                <div>
                    @if($j->kursi_tersedia > 0)
                        <span class="badge badge-success">{{ $j->kursi_tersedia }}</span>
                    @else
                        <span class="badge badge-danger">Penuh</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:32px 16px;">
                <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                <p>Tidak ada jadwal hari ini</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
