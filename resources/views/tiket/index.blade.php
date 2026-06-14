@extends('layouts.app')
@section('title', 'Tiket Saya')

@section('content')
<div style="padding:48px 0 60px;min-height:70vh;">
    <div class="container" style="max-width:560px;">

        {{-- HEADER --}}
        <div style="margin-bottom:28px;">
            <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:4px;">Tiket Saya</h1>
            <p style="color:var(--text-muted);font-size:.875rem;">Riwayat & status perjalanan Anda</p>
        </div>

        {{-- BELUM PERNAH BOOKING --}}
        @if(!$adaSesi)
        <div style="text-align:center;padding:60px 24px;">
            <div style="width:72px;height:72px;border-radius:50%;background:var(--bg);border:1.5px solid var(--border);
                        display:flex;align-items:center;justify-content:center;
                        font-size:1.8rem;color:var(--text-muted);margin:0 auto 20px;opacity:.5;">
                <i class="bi bi-ticket-perforated"></i>
            </div>
            <p style="font-weight:700;font-size:1rem;color:var(--text-primary);margin-bottom:8px;">
                Maaf, tiket tidak tersedia
            </p>
            <p style="color:var(--text-muted);font-size:.875rem;line-height:1.65;max-width:320px;margin:0 auto 24px;">
                Anda belum memiliki tiket. Pesan tiket terlebih dahulu untuk melihat riwayat perjalanan.
            </p>
            <a href="{{ route('jadwal', ['tanggal' => today()->format('Y-m-d')]) }}"
               class="btn btn-primary">
                <i class="bi bi-calendar3"></i> Lihat Jadwal
            </a>
        </div>

        {{-- PUNYA SESI TAPI TIDAK ADA TIKET --}}
        @elseif($tikets->isEmpty())
        <div style="text-align:center;padding:60px 24px;">
            <div style="width:72px;height:72px;border-radius:50%;background:var(--bg);border:1.5px solid var(--border);
                        display:flex;align-items:center;justify-content:center;
                        font-size:1.8rem;color:var(--text-muted);margin:0 auto 20px;opacity:.5;">
                <i class="bi bi-ticket-perforated"></i>
            </div>
            <p style="font-weight:700;font-size:1rem;color:var(--text-primary);margin-bottom:8px;">
                Maaf, tiket tidak tersedia
            </p>
            <p style="color:var(--text-muted);font-size:.875rem;line-height:1.65;max-width:320px;margin:0 auto 24px;">
                Tidak ada tiket yang terkait dengan sesi ini.
            </p>
            <a href="{{ route('jadwal', ['tanggal' => today()->format('Y-m-d')]) }}"
               class="btn btn-primary">
                <i class="bi bi-calendar3"></i> Pesan Tiket
            </a>
        </div>

        {{-- ADA TIKET --}}
        @else
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach($tikets as $t)
            @php
                $lewat = $t->jadwal->tanggal->isPast() && !$t->jadwal->tanggal->isToday();
                $statusLabel = match(true) {
                    $lewat                                  => 'Selesai',
                    $t->status_pembayaran === 'sudah_bayar' => 'Lunas',
                    $t->status_pembayaran === 'dibatalkan'  => 'Dibatalkan',
                    default                                 => 'Aktif',
                };
                $statusBg = match(true) {
                    $lewat                                  => 'var(--border-light)',
                    $t->status_pembayaran === 'sudah_bayar' => 'var(--accent-light)',
                    $t->status_pembayaran === 'dibatalkan'  => 'var(--danger-light)',
                    default                                 => 'var(--primary-light)',
                };
                $statusColor = match(true) {
                    $lewat                                  => 'var(--text-muted)',
                    $t->status_pembayaran === 'sudah_bayar' => '#15803D',
                    $t->status_pembayaran === 'dibatalkan'  => '#991B1B',
                    default                                 => 'var(--primary-dark)',
                };
            @endphp

            <div style="background:var(--surface);border:1.5px solid var(--border);
                        border-radius:var(--radius-lg);padding:18px 20px;
                        transition:all .2s;display:flex;align-items:center;gap:16px;"
                 onmouseover="this.style.borderColor='var(--primary)';this.style.boxShadow='0 4px 16px rgba(14,165,233,.1)'"
                 onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">

                {{-- IKON --}}
                <div style="width:44px;height:44px;border-radius:12px;
                            background:{{ $lewat ? 'var(--bg)' : 'var(--primary-light)' }};
                            display:flex;align-items:center;justify-content:center;
                            color:{{ $lewat ? 'var(--text-muted)' : 'var(--primary)' }};
                            font-size:1.2rem;flex-shrink:0;">
                    <i class="bi bi-ship"></i>
                </div>

                {{-- INFO --}}
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:700;font-size:.95rem;margin-bottom:3px;">
                        {{ $t->jadwal->rute->pelabuhan_asal }}
                        <i class="bi bi-arrow-right" style="font-size:.75rem;margin:0 3px;color:var(--text-muted);"></i>
                        {{ $t->jadwal->rute->pelabuhan_tujuan }}
                    </div>
                    <div style="font-size:.8rem;color:var(--text-secondary);margin-bottom:3px;">
                        {{ $t->jadwal->tanggal->translatedFormat('D, d M') }}
                        &nbsp;·&nbsp;
                        {{ \Carbon\Carbon::parse($t->jadwal->jam_keberangkatan)->format('H:i') }} WIB
                        &nbsp;·&nbsp;
                        {{ $t->jumlah_tiket }} tiket
                    </div>
                    <div style="font-size:.72rem;color:var(--text-muted);
                                font-family:'Courier New',monospace;letter-spacing:.5px;">
                        {{ $t->kode_booking }}
                    </div>
                </div>

                {{-- BADGE + TOMBOL --}}
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;flex-shrink:0;">
                    <span style="background:{{ $statusBg }};color:{{ $statusColor }};
                                 font-size:.72rem;font-weight:700;
                                 padding:3px 12px;border-radius:999px;white-space:nowrap;">
                        {{ $statusLabel }}
                    </span>
                    <a href="{{ route('booking.tiket', $t->kode_booking) }}"
                       style="display:inline-flex;align-items:center;gap:6px;
                              padding:7px 16px;border-radius:999px;
                              border:1.5px solid var(--primary);
                              color:var(--primary);background:transparent;
                              font-size:.8rem;font-weight:600;
                              text-decoration:none;white-space:nowrap;
                              transition:all .2s;"
                       onmouseover="this.style.background='var(--primary)';this.style.color='white'"
                       onmouseout="this.style.background='transparent';this.style.color='var(--primary)'">
                        Lihat Tiket
                    </a>
                </div>

            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>
@endsection