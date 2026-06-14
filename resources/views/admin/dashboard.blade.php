@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- WELCOME --}}
<div style="margin-bottom:28px;">
    <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:4px;">Selamat datang, {{ Auth::user()->name }} 👋</h2>
    <p style="color:var(--text-secondary);font-size:.9rem;">Berikut ringkasan aktivitas sistem Sampan hari ini.</p>
</div>

{{-- STAT CARDS --}}
<div class="grid-4" style="margin-bottom:28px;">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Booking</div>
            <div class="stat-value">{{ number_format($stats['total_booking']) }}</div>
            <div class="stat-sub">Sepanjang waktu</div>
        </div>
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);">
            <i class="bi bi-ticket-perforated"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Booking Hari Ini</div>
            <div class="stat-value">{{ $stats['booking_hari_ini'] }}</div>
            <div class="stat-sub">{{ now()->translatedFormat('d F Y') }}</div>
        </div>
        <div class="stat-icon" style="background:var(--accent-light);color:var(--accent);">
            <i class="bi bi-calendar-check"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Belum Dibayar</div>
            <div class="stat-value">{{ $stats['booking_belum_bayar'] }}</div>
            <div class="stat-sub">Perlu konfirmasi</div>
        </div>
        <div class="stat-icon" style="background:var(--warning-light);color:var(--warning);">
            <i class="bi bi-clock-history"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Jadwal Aktif</div>
            <div class="stat-value">{{ $stats['jadwal_aktif'] }}</div>
            <div class="stat-sub">Hari ini & mendatang</div>
        </div>
        <div class="stat-icon" style="background:#F3E8FF;color:#7C3AED;">
            <i class="bi bi-calendar3"></i>
        </div>
    </div>
</div>

{{-- PENDAPATAN BANNER --}}
<div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
        <div style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;color:rgba(255,255,255,.7);margin-bottom:4px;">Pendapatan Hari Ini (Lunas)</div>
        <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;color:white;">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</div>
    </div>
    <a href="{{ route('admin.laporan.index') }}" class="btn" style="background:rgba(255,255,255,.15);color:white;border:1.5px solid rgba(255,255,255,.3);">
        <i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan
    </a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start;">

    {{-- BOOKING TERBARU --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-clock-history" style="color:var(--primary);margin-right:8px;"></i>Booking Terbaru</h3>
            <a href="{{ route('admin.booking.index') }}" class="btn btn-ghost btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Penumpang</th>
                        <th>Jadwal</th>
                        <th>Tiket</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($bookingTerbaru as $b)
                <tr>
                    <td><code class="booking-code">{{ $b->kode_booking }}</code></td>
                    <td>
                        <div style="font-weight:600;font-size:.875rem;">{{ $b->nama_penumpang }}</div>
                        <div style="font-size:.75rem;color:var(--text-muted);">{{ $b->no_hp }}</div>
                    </td>
                    <td>
                        <div style="font-size:.82rem;font-weight:600;">{{ $b->jadwal->tanggal->format('d/m/Y') }}</div>
                        <div style="font-size:.75rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }} — {{ $b->jadwal->kapal->nama_kapal }}</div>
                    </td>
                    <td style="font-weight:700;text-align:center;">{{ $b->jumlah_tiket }}</td>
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
                <tr><td colspan="5" class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><p>Belum ada booking</p></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- JADWAL HARI INI --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-calendar-day" style="color:var(--primary);margin-right:8px;"></i>Jadwal Hari Ini</h3>
        </div>
        <div style="padding:8px;">
            @forelse($jadwalHariIni as $j)
            <div style="display:flex;align-items:center;gap:12px;padding:12px;border-radius:var(--radius-sm);transition:var(--transition);margin-bottom:4px;" onmouseover="this.style.background='var(--bg)'" onmouseout="this.style.background='transparent'">
                <div style="width:48px;height:48px;border-radius:var(--radius-sm);background:var(--primary-light);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-family:'Poppins',sans-serif;font-size:.8rem;font-weight:800;color:var(--primary);">{{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}</span>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.85rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $j->kapal->nama_kapal }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $j->rute->pelabuhan_asal }} → {{ $j->rute->pelabuhan_tujuan }}</div>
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
            <div class="empty-state"><div class="empty-icon"><i class="bi bi-calendar-x"></i></div><p>Tidak ada jadwal hari ini</p></div>
            @endforelse
        </div>
    </div>

</div>
@endsection
