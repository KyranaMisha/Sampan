@extends('layouts.app')
@section('title', 'Jadwal Penyeberangan')

@section('content')

<div style="padding:48px 0;">
    <div class="container">

        {{-- PAGE HEADER --}}
        <div style="margin-bottom:32px;">
            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:var(--primary);margin-bottom:6px;">Penyeberangan</div>
            <h1 style="font-size:2rem;font-weight:800;margin-bottom:8px;">Jadwal Kapal</h1>
            <p style="color:var(--text-secondary);">Sleko (Cilacap) ↔ Kampung Laut — Temukan jadwal yang sesuai perjalanan Anda</p>
        </div>

        {{-- FILTER --}}
        <div class="card mb-24" style="margin-bottom:24px;">
            <div class="card-body">
                <form method="GET" action="{{ route('jadwal') }}" style="display:flex;gap:16px;flex-wrap:wrap;align-items:flex-end;">
                    <div style="flex:1;min-width:180px;">
                        <label class="form-label">Tanggal Keberangkatan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}" min="{{ today()->format('Y-m-d') }}">
                    </div>
                    <div style="flex:1;min-width:220px;">
                        <label class="form-label">Pilih Rute</label>
                        <select name="rute_id" class="form-select">
                            <option value="">Semua Rute</option>
                            @foreach($rute as $r)
                            <option value="{{ $r->id }}" {{ request('rute_id') == $r->id ? 'selected' : '' }}>
                                {{ $r->pelabuhan_asal }} → {{ $r->pelabuhan_tujuan }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari Jadwal
                        </button>
                        <a href="{{ route('jadwal') }}" class="btn btn-ghost">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- JADWAL LIST --}}
        @if($jadwal->isEmpty())
        <div class="card">
            <div class="card-body empty-state">
                <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                <p style="font-size:1rem;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Jadwal tidak ditemukan</p>
                <p>Coba ubah filter pencarian atau pilih tanggal lain.</p>
            </div>
        </div>
        @else

        <div style="display:grid;gap:14px;">
            @foreach($jadwal as $j)
            <div class="card" style="transition:var(--transition);" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
                <div style="padding:20px 24px;display:flex;align-items:center;gap:24px;flex-wrap:wrap;">

                    {{-- Waktu --}}
                    <div style="text-align:center;min-width:80px;">
                        <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;color:var(--primary);line-height:1;">
                            {{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}
                        </div>
                        <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;">WIB</div>
                    </div>

                    <div style="width:1px;height:52px;background:var(--border);flex-shrink:0;"></div>

                    {{-- Info Rute --}}
                    <div style="flex:1;min-width:200px;">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                            <span style="font-weight:600;font-size:.95rem;">{{ $j->rute->pelabuhan_asal }}</span>
                            <i class="bi bi-arrow-right" style="color:var(--text-muted);"></i>
                            <span style="font-weight:600;font-size:.95rem;">{{ $j->rute->pelabuhan_tujuan }}</span>
                        </div>
                        <div style="font-size:.82rem;color:var(--text-secondary);">
                            <i class="bi bi-calendar3" style="margin-right:5px;"></i>
                            {{ $j->tanggal->translatedFormat('l, d F Y') }}
                        </div>
                    </div>

                    {{-- Kapal --}}
                    <div style="min-width:160px;">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:4px;">Armada</div>
                        <div style="font-weight:600;font-size:.9rem;">{{ $j->kapal->nama_kapal }}</div>
                        {{-- <span class="tag">Gate {{ $j->kapal->gate }}</span> --}}
                    </div>

                    {{-- Kursi --}}
                    <div style="min-width:130px;text-align:center;">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:6px;">Ketersediaan</div>
                        @if($j->kursi_tersedia > 10)
                        <div style="display:flex;align-items:center;gap:6px;justify-content:center;">
                            <div style="width:8px;height:8px;border-radius:50%;background:var(--accent);"></div>
                            <span style="font-weight:700;font-size:.9rem;color:#15803D;">{{ $j->kursi_tersedia }} kursi</span>
                        </div>
                        @elseif($j->kursi_tersedia > 0)
                        <div style="display:flex;align-items:center;gap:6px;justify-content:center;">
                            <div style="width:8px;height:8px;border-radius:50%;background:var(--warning);"></div>
                            <span style="font-weight:700;font-size:.9rem;color:#92400E;">Sisa {{ $j->kursi_tersedia }}</span>
                        </div>
                        @else
                        <span class="badge badge-danger">Kursi Habis</span>
                        @endif
                    </div>

                    {{-- CTA --}}
                    <div>
                        @if($j->kursi_tersedia > 0)
                        <a href="{{ route('booking.form', ['jadwal_id' => $j->id]) }}" class="btn btn-primary">
                            <i class="bi bi-ticket-perforated"></i> Pesan
                        </a>
                        @else
                        <button class="btn btn-ghost" disabled>Penuh</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($jadwal->hasPages())
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px;flex-wrap:wrap;gap:12px;">
            <span style="font-size:.82rem;color:var(--text-muted);">
                Menampilkan {{ $jadwal->firstItem() }}–{{ $jadwal->lastItem() }} dari {{ $jadwal->total() }} jadwal
            </span>
            {{ $jadwal->links() }}
        </div>
        @endif

        @endif
    </div>
</div>

@endsection
