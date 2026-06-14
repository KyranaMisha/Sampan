@extends('layouts.app')
@section('title', 'E-Tiket — ' . $booking->kode_booking)

@section('content')
<div style="padding:40px 0 60px;">
    <div class="container" style="max-width:480px;">

        <div style="text-align:center;margin-bottom:20px;">
            <h2 style="font-weight:800;font-size:1.3rem;">E-Tiket Penyeberangan</h2>
            <p style="color:var(--text-muted);font-size:.82rem;">Tunjukkan QR Code ini kepada petugas di pelabuhan</p>
        </div>

        @include('booking._tiket', ['booking' => $booking])

        <div style="display:flex;gap:10px;margin-top:18px;justify-content:center;flex-wrap:wrap;">
            <button onclick="window.print()" class="btn btn-ghost btn-sm">
                <i class="bi bi-printer"></i> Cetak
            </button>
            <a href="{{ route('booking.konfirmasi', $booking->kode_booking) }}" class="btn btn-ghost btn-sm">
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
    .navbar,.mobile-menu,footer,div[style*="margin-top:18px"] { display:none !important; }
    .page-body { padding-top:0 !important; }
    body { background:white !important; }
}
</style>
@endpush