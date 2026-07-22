@extends('layouts.app')
@section('title', 'E-Tiket — ' . $booking->kode_booking)

@section('content')
<div style="padding:40px 0 60px;">
    <div class="container" style="max-width:480px;">

        <div style="text-align:center;margin-bottom:20px;">
            <h2 style="font-weight:800;font-size:1.3rem;">E-Tiket Penyeberangan</h2>
            <p style="color:var(--text-muted);font-size:.82rem;margin-top:4px;">
                Tunjukkan QR Code ini kepada petugas di pelabuhan
            </p>
        </div>

        {{-- KARTU TIKET --}}
        <div id="tiket" style="background:var(--surface);border-radius:var(--radius-xl);
                    border:1px solid var(--border);box-shadow:var(--shadow-lg);overflow:hidden;">

            {{-- Header --}}
            <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
                        padding:20px 28px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:800;color:white;">
                        <i class="bi bi-water" style="margin-right:7px;"></i>SAMPAN
                    </div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.7);margin-top:2px;">
                        Tiket Kapal Penyeberangan
                    </div>
                </div>
                @if($booking->status_pembayaran === 'sudah_bayar')
                    <span style="background:var(--accent-light);color:#15803D;
                                 padding:4px 14px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        <i class="bi bi-check-circle-fill" style="margin-right:4px;"></i>LUNAS
                    </span>
                @elseif($booking->status_pembayaran === 'dibatalkan')
                    <span style="background:var(--danger-light);color:#991B1B;
                                 padding:4px 14px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        DIBATALKAN
                    </span>
                @else
                    <span style="background:rgba(255,255,255,.2);color:white;
                                 padding:4px 14px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        BELUM BAYAR
                    </span>
                @endif
            </div>

            {{-- Kode Booking --}}
            <div style="padding:14px 28px;background:var(--bg);
                        border-bottom:1.5px dashed var(--border);text-align:center;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                            letter-spacing:1.5px;color:var(--text-muted);margin-bottom:5px;">
                    Kode Booking
                </div>
                <div style="font-family:'Courier New',monospace;font-size:1.4rem;
                            font-weight:800;letter-spacing:3px;color:var(--text-primary);">
                    {{ $booking->kode_booking }}
                </div>
            </div>

            {{-- Rute --}}
            <div style="padding:18px 28px;border-bottom:1px solid var(--border-light);">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                    <div style="text-align:center;flex:1;">
                        <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                                    letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;">Dari</div>
                        <div style="font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:800;">
                            {{ $booking->jadwal->rute->pelabuhan_asal }}
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
                        <i class="bi bi-ship" style="font-size:1.2rem;color:var(--primary);"></i>
                        <i class="bi bi-arrow-right" style="color:var(--primary);font-size:.75rem;"></i>
                    </div>
                    <div style="text-align:center;flex:1;">
                        <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                                    letter-spacing:.7px;color:var(--text-muted);margin-bottom:4px;">Tujuan</div>
                        <div style="font-family:'Poppins',sans-serif;font-size:.95rem;font-weight:800;">
                            {{ $booking->jadwal->rute->pelabuhan_tujuan }}
                        </div>
                    </div>
                </div>
            </div>



            {{-- Detail --}}
            <div style="padding:18px 28px;border-bottom:1.5px dashed var(--border);">
<div class="tiket-detail-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;font-size:.83rem;">                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Nama Pemesan</div>
                        <div style="font-weight:700;">{{ $booking->nama_penumpang }}</div>
                    </div>

                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">No. HP</div>
                        <div style="font-weight:600;">{{ $booking->no_hp }}</div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Tanggal</div>
                        <div style="font-weight:700;">
                            {{ $booking->jadwal->tanggal->translatedFormat('d F Y') }}
                        </div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Jam</div>
                        <div style="font-family:'Poppins',sans-serif;font-size:1.05rem;
                                    font-weight:800;color:var(--primary);">
                            {{ \Carbon\Carbon::parse($booking->jadwal->jam_keberangkatan)->format('H:i') }}
                            <span style="font-size:.7rem;font-weight:600;">WIB</span>
                        </div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Armada</div>
                        <div style="font-weight:600;">{{ $booking->jadwal->kapal->nama_kapal }}</div>
                    </div>
                    <div>
                        <div style="color:var(--text-muted);font-size:.7rem;font-weight:700;
                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px;">Jumlah Tiket</div>
                        <div style="font-weight:700;font-size:1rem;">{{ $booking->jumlah_tiket }} Tiket</div>
                    </div>
                </div>

                {{-- DAFTAR NAMA PENUMPANG YANG NAIK --}}
                <div style="margin-top:14px;padding:12px 16px;
                            background:#F8FAFC;border-radius:10px;
                            border:1.5px solid #E2E8F0;">

                    <div style="font-size:.68rem;font-weight:700;text-transform:capitalize;
                                letter-spacing:.8px;color:#94A3B8;margin-bottom:8px;">
                        <i class="bi bi-people-fill" style="color:#0EA5E9;margin-right:4px;"></i>
                        Penumpang yang Naik ({{ $booking->jumlah_tiket }} orang)
                    </div>

                    @if($booking->detail_penumpang && count($booking->detail_penumpang) > 0)
                        @foreach($booking->detail_penumpang as $i => $nama)
                        <div style="display:flex;align-items:center;gap:8px;
                                    padding:6px 0;
                                    {{ !$loop->last ? 'border-bottom:1px solid #F1F5F9;' : '' }}">
                            <div style="width:22px;height:22px;border-radius:50%;
                                        background:#E0F2FE;color:#0369A1;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:.65rem;font-weight:800;flex-shrink:0;">
                                {{ $i + 1 }}
                            </div>
                            <span style="font-weight:600;font-size:.85rem;">{{ $nama }}</span>
                        </div>
                        @endforeach
                    @else
                        {{-- Fallback: booking lama belum punya detail_penumpang --}}
                        <div style="display:flex;align-items:center;gap:8px;padding:6px 0;">
                            <div style="width:22px;height:22px;border-radius:50%;
                                        background:#E0F2FE;color:#0369A1;
                                        display:flex;align-items:center;justify-content:center;
                                        font-size:.65rem;font-weight:800;flex-shrink:0;">1</div>
                            <span style="font-weight:600;font-size:.85rem;">
                                {{ $booking->nama_penumpang }}
                            </span>
                        </div>
                    @endif

                    {{-- Nama Pemesan --}}
                    <div style="margin-top:8px;padding-top:8px;
                                border-top:1px dashed #E2E8F0;
                                font-size:.72rem;color:#94A3B8;">
                        <i class="bi bi-person-check" style="margin-right:3px;"></i>
                        Dipesan oleh:
                        <strong style="color:#64748B;">{{ $booking->nama_penumpang }}</strong>
                        · {{ $booking->no_hp }}
                    </div>
                </div>

                <div style="height:1px;background:var(--border);margin:14px 0;"></div>

                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="font-size:.82rem;color:var(--text-muted);">Total Pembayaran</div>
                </div>

                {{-- <div style="height:1px;background:var(--border);margin:14px 0;"></div>

                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div style="font-size:.82rem;color:var(--text-muted);">Total Pembayaran</div>
                    <div style="font-family:'Poppins',sans-serif;font-size:1.3rem;
                                font-weight:800;color:var(--primary);">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- QR CODE --}}
            @php
                $qrPath     = $booking->qr_code_path;
                $qrFullPath = $qrPath ? storage_path('app/public/' . $qrPath) : null;
                $qrExists   = $qrFullPath && file_exists($qrFullPath);
            @endphp

            <div style="padding:22px 28px;text-align:center;">
                <div style="font-size:.68rem;font-weight:700;text-transform:uppercase;
                            letter-spacing:1px;color:var(--text-muted);margin-bottom:14px;">
                    Scan QR Code ini kepada Petugas
                </div>

                @if($qrExists)
                <div style="display:inline-block;background:white;padding:12px;
                            border-radius:var(--radius);border:1px solid var(--border);
                            box-shadow:var(--shadow-sm);">
                    {!! file_get_contents($qrFullPath) !!}
                </div>
                @else
                {{-- Generate QR on the fly jika file tidak ada --}}
                <div style="display:inline-flex;flex-direction:column;align-items:center;gap:10px;
                            padding:24px;background:var(--bg);border:1.5px dashed var(--border);
                            border-radius:var(--radius);">
                    <i class="bi bi-qr-code" style="font-size:3rem;color:var(--text-muted);opacity:.4;"></i>
                    <span style="font-size:.78rem;color:var(--text-muted);">
                        QR Code: {{ $booking->kode_booking }}
                    </span>
                </div>
                @endif

                <div style="margin-top:10px;font-size:.75rem;color:var(--text-muted);">
                    Berlaku untuk <strong>{{ $booking->jumlah_tiket }} penumpang</strong>
                </div>
            </div>

            {{-- Footer Tiket --}}
            <div style="background:var(--bg);padding:12px 28px;border-top:1px solid var(--border);
                        text-align:center;font-size:.75rem;color:var(--text-muted);">
                <i class="bi bi-info-circle" style="margin-right:4px;"></i>
                Bayar di loket pelabuhan sebelum keberangkatan
            </div>

        </div>

        {{-- TOMBOL AKSI --}}
        <div style="display:flex;gap:10px;margin-top:18px;justify-content:center;flex-wrap:wrap;">
            <button onclick="window.print()" class="btn btn-ghost btn-sm">
                <i class="bi bi-printer"></i> Cetak
            </button>
            <a href="javascript:history.back()" class="btn btn-ghost btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('beranda') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-house-door"></i> Beranda
            </a>
        </div>

    </div>
</div>
@endsection

@push('extra-styles')
<style>
@media print {
    .navbar, .mobile-menu, footer,
    div[style*="margin-top:18px"] { display: none !important; }
    .page-body { padding-top: 0 !important; }
    body { background: white !important; }
    #tiket { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
@endpush
