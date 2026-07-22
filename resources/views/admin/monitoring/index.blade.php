@extends('layouts.admin')
@section('title', 'Monitoring Booking')
@section('page-title', 'Monitoring Booking')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Monitoring Booking</div>
            <div class="page-subtitle">Pantau seluruh pemesanan tiket secara real-time</div>
        </div>
    </div>
</div>

{{-- STATS --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Booking</div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
        </div>
        <div class="stat-icon" style="background:var(--primary-light);color:var(--primary);">
            <i class="bi bi-ticket-perforated"></i>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Lunas</div>
            <div class="stat-value" style="color:var(--accent);">{{ $stats['lunas'] }}</div>
        </div>
        <div class="stat-icon" style="background:var(--accent-light);color:var(--accent);">
            <i class="bi bi-check-circle"></i>
        </div>
    </div>
    <div class="stat-card">
        <div>
            <div class="stat-label">Dibatalkan</div>
            <div class="stat-value" style="color:var(--danger);">{{ $stats['dibatalkan'] }}</div>
        </div>
        <div class="stat-icon" style="background:var(--danger-light);color:var(--danger);">
            <i class="bi bi-x-circle"></i>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="filter-bar">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;width:100%;">
        <div class="filter-field" style="flex:2;min-width:200px;">
            <label>Cari kode / nama penumpang</label>
            <div style="position:relative;">
                <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;pointer-events:none;"></i>
                <input type="text" name="cari" class="form-control"
                       placeholder="SPK-XXXX atau nama..."
                       value="{{ request('cari') }}"
                       style="padding-left:36px;">
            </div>
        </div>
        <div class="filter-field" style="max-width:160px;">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="belum_bayar" {{ request('status')=='belum_bayar'?'selected':'' }}>Belum Bayar</option>
                <option value="sudah_bayar" {{ request('status')=='sudah_bayar'?'selected':'' }}>Lunas</option>
                <option value="dibatalkan"  {{ request('status')=='dibatalkan' ?'selected':'' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="filter-field" style="max-width:160px;">
            <label>Tanggal Booking</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request()->hasAny(['cari','status','tanggal']))
            <a href="{{ route('admin.monitoring') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-eye" style="color:var(--primary);margin-right:8px;"></i>Data Booking</h3>
        <span style="font-size:.8rem;color:var(--text-muted);">{{ $bookings->total() }} transaksi</span>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Jam</th>
                    <th>Penumpang</th>
                    <th style="text-align:center;">Tiket</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $b)
            <tr>
                <td>
                    <code style="font-family:'Courier New',monospace;font-size:.78rem;font-weight:700;color:var(--primary-dark);background:var(--primary-light);padding:2px 8px;border-radius:5px;">
                        {{ $b->kode_booking }}
                    </code>
                    <div style="font-size:.72rem;color:var(--text-muted);margin-top:3px;">
                        {{ $b->tanggal_booking->format('d M Y') }}
                    </div>
                </td>
                <td>
                    <div style="font-family:'Poppins',sans-serif;font-weight:700;color:var(--primary);">
                        {{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }}
                    </div>
                    <div style="font-size:.72rem;color:var(--text-muted);">
                        {{ $b->jadwal->tanggal->format('d M') }}
                    </div>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.875rem;">{{ $b->nama_penumpang }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">
                        {{ $b->no_hp }}
                        <span style="margin-left:4px;">· {{ $b->jadwal->kapal->nama_kapal }}</span>
                    </div>
                </td>
                <td style="text-align:center;font-weight:700;font-size:.95rem;">{{ $b->jumlah_tiket }}</td>
                <td style="font-weight:600;color:var(--text-primary);">
                    Rp {{ number_format($b->total_harga, 0, ',', '.') }}
                </td>
                <td>
                    @if($b->status_pembayaran === 'sudah_bayar')
                        <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                    @elseif($b->status_pembayaran === 'dibatalkan')
                        <span class="badge badge-danger"><i class="bi bi-x-circle-fill"></i> Dibatalkan</span>
                    @else
                        <span class="badge badge-warning"><i class="bi bi-clock-fill"></i> Belum Bayar</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        {{-- Tombol sesuai status --}}
                        @if($b->status_pembayaran === 'belum_bayar')
                        <form method="POST" action="{{ route('admin.monitoring.updateStatus', $b) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_pembayaran" value="sudah_bayar">
                            <button type="submit" class="btn btn-success btn-sm" style="font-size:.72rem;padding:5px 12px;">
                                Lunas
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.monitoring.updateStatus', $b) }}"
                              onsubmit="return confirm('Batalkan booking {{ $b->kode_booking }}?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_pembayaran" value="dibatalkan">
                            <button type="submit" class="btn btn-ghost btn-sm" style="font-size:.72rem;padding:5px 12px;color:var(--danger);border-color:var(--danger);">
                                Batalkan
                            </button>
                        </form>
                        @elseif($b->status_pembayaran === 'sudah_bayar')
                        <form method="POST" action="{{ route('admin.monitoring.updateStatus', $b) }}"
                              onsubmit="return confirm('Tandai sebagai selesai?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_pembayaran" value="dibatalkan">
                            <button type="submit" class="btn btn-ghost btn-sm" style="font-size:.72rem;padding:5px 12px;">
                                Batalkan
                            </button>
                        </form>
                        @else
                        <span style="font-size:.75rem;color:var(--text-muted);font-style:italic;">—</span>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                        <p>Tidak ada data booking.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span style="font-size:.82rem;color:var(--text-muted);">
            {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }}
        </span>
        {{ $bookings->links() }}
    </div>
    @endif
</div>

@endsection
