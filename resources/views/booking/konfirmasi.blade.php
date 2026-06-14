@extends('layouts.app')
@section('title', 'Tiket — ' . $booking->kode_booking)

@section('content')
<div style="padding:48px 0;">
    <div class="container" style="max-width:600px;">

        @include('booking._tiket', ['booking' => $booking])

        <div style="display:flex;gap:12px;margin-top:22px;justify-content:center;flex-wrap:wrap;">
            <button onclick="window.print()" class="btn btn-ghost">
                <i class="bi bi-printer"></i> Cetak Tiket
            </button>
            <a href="{{ route('jadwal') }}" class="btn btn-primary">
                <i class="bi bi-calendar3"></i> Pesan Lagi
            </a>
        </div>

    </div>
</div>
@endsection

@push('extra-styles')
<style>
@media print {
    .navbar, .mobile-menu, footer,
    div[style*="margin-top:22px"] { display: none !important; }
    .page-body { padding-top: 0 !important; }
    body { background: white !important; }
    #tiket { box-shadow: none !important; border: 1px solid #ddd !important; }
}
</style>
@endpush
