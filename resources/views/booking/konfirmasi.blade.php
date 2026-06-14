@extends('layouts.app')
@section('title', 'Kursi Berhasil Diamankan')

@section('content')

<div style="padding:40px 0 60px;">
    <div class="container" style="max-width:560px;">

        {{-- SUCCESS ICON --}}
        <div style="text-align:center;margin-bottom:32px;">
            <div style="width:72px;height:72px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 24px rgba(34,197,94,.35);">
                <i class="bi bi-check-lg" style="color:white;font-size:2rem;"></i>
            </div>
            <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:10px;">Kursi berhasil diamankan!</h1>
            <p style="color:var(--text-secondary);font-size:.9rem;line-height:1.65;max-width:380px;margin:0 auto;">
                Pesanan tercatat. Selesaikan pembayaran tunai di loket Pelabuhan Sleko sebelum keberangkatan.
            </p>
        </div>

        {{-- RINGKASAN BOOKING --}}
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-xl);overflow:hidden;margin-bottom:20px;">

            <div style="padding:20px 24px;border-bottom:1px solid var(--border);">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <span style="font-size:.875rem;font-weight:600;color:var(--text-muted);">Kode Booking</span>
                    <span style="font-family:'Courier New',monospace;font-size:1.1rem;font-weight:800;color:var(--primary);letter-spacing:2px;">
                        {{ $booking->kode_booking }}
                    </span>
                </div>
            </div>

            <div style="padding:20px 24px;">
                <div style="display:flex;flex-direction:column;gap:13px;font-size:.875rem;">

                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Rute</span>
                        <span style="font-weight:700;">
                            {{ $booking->jadwal->rute->pelabuhan_asal }}
                            <i class="bi bi-arrow-right" style="margin:0 4px;color:var(--text-muted);font-size:.75rem;"></i>
                            {{ $booking->jadwal->rute->pelabuhan_tujuan }}
                        </span>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Tanggal & Jam</span>
                        <span style="font-weight:700;">
                            {{ $booking->jadwal->tanggal->translatedFormat('D, d M') }} ·
                            {{ \Carbon\Carbon::parse($booking->jadwal->jam_keberangkatan)->format('H:i') }}
                        </span>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Kapal</span>
                        <span style="font-weight:700;">{{ $booking->jadwal->kapal->nama_kapal }}</span>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Jumlah</span>
                        <span style="font-weight:700;">{{ $booking->jumlah_tiket }} tiket</span>
                    </div>

                    <div style="height:1px;background:var(--border);"></div>

                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Total bayar di loket</span>
                        <span style="font-family:'Poppins',sans-serif;font-size:1.2rem;font-weight:800;color:var(--primary);">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- STATUS BANNER --}}
            <div style="margin:0 24px 20px;padding:12px 16px;background:var(--warning-light);border-radius:var(--radius-sm);display:flex;align-items:flex-start;gap:10px;">
                <i class="bi bi-clock" style="color:var(--warning);font-size:1rem;flex-shrink:0;margin-top:1px;"></i>
                <div style="font-size:.8rem;color:#92400E;font-weight:500;line-height:1.5;">
                    Status: <strong>Belum dibayar</strong> — bayar tunai di loket.
                    Datang 15 menit sebelum keberangkatan.
                </div>
            </div>

        </div>

        {{-- TOMBOL LIHAT E-TIKET --}}
        <a href="{{ route('booking.tiket', $booking->kode_booking) }}"
           class="btn btn-primary"
           style="width:100%;justify-content:center;padding:16px;font-size:1rem;border-radius:var(--radius-lg);box-shadow:0 4px 14px rgba(14,165,233,.35);">
            <i class="bi bi-qr-code" style="margin-right:8px;"></i>
            Lihat E-Tiket
        </a>

        <div style="display:flex;gap:12px;margin-top:12px;justify-content:center;">
            <button onclick="window.print()" class="btn btn-ghost btn-sm">
                <i class="bi bi-printer"></i> Cetak
            </button>
            <a href="{{ route('beranda') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-house-door"></i> Beranda
            </a>
        </div>

    </div>
</div>

@endsection

@push('extra-styles')
<style>
@media print {
    .navbar,.mobile-menu,footer,.btn { display:none !important; }
    .page-body { padding-top:0 !important; }
}
</style>
@endpush