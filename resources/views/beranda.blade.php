@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr auto;gap:40px;align-items:center;">
            <div class="hero-content">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Pelabuhan Sleko, Cilacap
                </div>
                <h1 class="hero-title">
                    Booking Tiket Kapal
                    <span class="highlight">Sleko → Kampung Laut</span>
                </h1>
                <p class="hero-sub">
                    Pesan tiket penyeberangan secara online. Kursi terjamin, pembayaran mudah langsung di pelabuhan saat keberangkatan.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('jadwal') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-calendar3"></i> Lihat Jadwal
                    </a>
                    <a href="#jadwal-tersedia" class="btn btn-lg" style="background:rgba(255,255,255,.12);color:white;border:1.5px solid rgba(255,255,255,.25);backdrop-filter:blur(8px);">
                        <i class="bi bi-ticket-perforated"></i> Pesan Tiket
                    </a>
                </div>
            </div>
            <div class="hero-visual d-none d-lg-block" style="display:none;">
                <i class="bi bi-ship hero-ship-icon"></i>
            </div>
        </div>
    </div>
    <div class="hero-wave"></div>
</section>

{{-- WEATHER STRIP --}}
<section class="weather-strip">
    <div class="container">
        <div class="weather-inner">
            <div class="weather-status {{ $cuaca['status_layar']['class'] === 'success' ? '' : ($cuaca['status_layar']['class'] === 'warning' ? 'ws-warning' : 'ws-danger') }}"
                 style="background:{{ $cuaca['status_layar']['class'] === 'success' ? 'var(--accent-light)' : ($cuaca['status_layar']['class'] === 'warning' ? 'var(--warning-light)' : 'var(--danger-light)') }};
                        color:{{ $cuaca['status_layar']['class'] === 'success' ? '#15803D' : ($cuaca['status_layar']['class'] === 'warning' ? '#92400E' : '#991B1B') }};">
                <i class="bi bi-{{ $cuaca['status_layar']['icon'] }}"></i>
                {{ $cuaca['status_layar']['label'] }}
            </div>

            <div class="weather-item">
                <img src="https://openweathermap.org/img/wn/{{ $cuaca['ikon'] }}@2x.png" width="38" alt="" style="margin:-6px 0;">
                <div>
                    <div class="weather-item-val">{{ $cuaca['suhu'] }}°C</div>
                    <div class="weather-item-label">{{ $cuaca['kondisi'] }}</div>
                </div>
            </div>

            <div style="width:1px;height:36px;background:var(--border);"></div>

            <div class="weather-item">
                <i class="bi bi-wind" style="color:var(--primary);font-size:1.1rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['kecepatan_angin'] }} m/s</div>
                    <div class="weather-item-label">Angin {{ $cuaca['arah_angin'] }}</div>
                </div>
            </div>

            <div class="weather-item">
                <i class="bi bi-tsunami" style="color:#6366F1;font-size:1.1rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['tinggi_ombak'] }}</div>
                    <div class="weather-item-label">Tinggi Ombak</div>
                </div>
            </div>

            <div class="weather-item">
                <i class="bi bi-droplet-half" style="color:var(--primary);font-size:1.1rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['kelembapan'] }}%</div>
                    <div class="weather-item-label">Kelembapan</div>
                </div>
            </div>

            <div class="weather-update" style="margin-left:auto;">
                <i class="bi bi-clock" style="margin-right:4px;"></i>
                Diperbarui {{ $cuaca['terakhir_update'] }} WIB
            </div>
        </div>
    </div>
</section>

{{-- FITUR --}}
<section class="section-sm">
    <div class="container">
        <div class="grid-4">
            @foreach([
                ['bg'=>'var(--primary-light)','color'=>'var(--primary)','icon'=>'phone','title'=>'Booking Online','desc'=>'Pesan tiket dari mana saja tanpa perlu ke pelabuhan terlebih dahulu'],
                ['bg'=>'var(--accent-light)','color'=>'var(--accent)','icon'=>'qr-code','title'=>'QR Code Tiket','desc'=>'Setiap tiket dilengkapi QR Code unik sebagai bukti pemesanan'],
                ['bg'=>'var(--warning-light)','color'=>'var(--warning)','icon'=>'cash-coin','title'=>'Bayar di Tempat','desc'=>'Tidak perlu transfer — bayar langsung di loket pelabuhan'],
                ['bg'=>'#F3E8FF','color'=>'#7C3AED','icon'=>'shield-check','title'=>'Kursi Terjamin','desc'=>'Sistem kami memastikan tidak ada bentrok pemesanan kursi'],
            ] as $f)
            <div class="feature-card">
                <div class="feature-icon" style="background:{{ $f['bg'] }};color:{{ $f['color'] }};">
                    <i class="bi bi-{{ $f['icon'] }}"></i>
                </div>
                <div class="feature-title">{{ $f['title'] }}</div>
                <p class="feature-desc">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- JADWAL TERSEDIA --}}
<section class="section-sm" id="jadwal-tersedia" style="background:var(--bg);">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;">
            <div>
                <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:var(--primary);margin-bottom:6px;">Jadwal Kapal</div>
                <h2 style="font-size:1.5rem;font-weight:800;margin:0;">Keberangkatan Tersedia</h2>
            </div>
            <a href="{{ route('jadwal') }}" class="btn btn-ghost">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($jadwalTersedia->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
            <p>Tidak ada jadwal tersedia saat ini.<br>Silakan cek kembali besok.</p>
        </div>
        @else
        <div class="grid-3">
            @foreach($jadwalTersedia as $j)
            <div class="jadwal-card" onclick="window.location='{{ route('booking.form', ['jadwal_id' => $j->id]) }}'">
                <div class="jadwal-route">
                    {{ $j->rute->pelabuhan_asal }}
                    <i class="bi bi-arrow-right" style="margin:0 4px;font-size:.65rem;"></i>
                    {{ $j->rute->pelabuhan_tujuan }}
                </div>
                <div class="jadwal-time">{{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}</div>
                <div class="jadwal-date">
                    <i class="bi bi-calendar3" style="margin-right:4px;color:var(--text-muted);"></i>
                    {{ $j->tanggal->translatedFormat('l, d F Y') }}
                </div>
                <div style="font-size:.82rem;color:var(--text-secondary);">
                    <i class="bi bi-ship" style="margin-right:5px;"></i>
                    {{ $j->kapal->nama_kapal }}
                    {{-- <span class="tag" style="margin-left:6px;">Gate {{ $j->kapal->gate }}</span> --}}
                </div>
                <div class="jadwal-meta">
                    @if($j->kursi_tersedia > 10)
                    <div class="seat-indicator" style="color:#15803D;">
                        <span class="seat-dot" style="background:var(--accent);"></span>
                        {{ $j->kursi_tersedia }} kursi tersedia
                    </div>
                    @elseif($j->kursi_tersedia > 0)
                    <div class="seat-indicator" style="color:#92400E;">
                        <span class="seat-dot" style="background:var(--warning);"></span>
                        Sisa {{ $j->kursi_tersedia }} kursi
                    </div>
                    @else
                    <div class="seat-indicator" style="color:#991B1B;">
                        <span class="seat-dot" style="background:var(--danger);"></span>
                        Kursi habis
                    </div>
                    @endif
                    @if($j->kursi_tersedia > 0)
                    <a href="{{ route('booking.form', ['jadwal_id' => $j->id]) }}" class="btn btn-primary btn-sm" onclick="event.stopPropagation()">
                        Pesan <i class="bi bi-arrow-right"></i>
                    </a>
                    @else
                    <span class="badge badge-danger">Penuh</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="section-sm" style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);">
    <div class="container" style="text-align:center;">
        <h2 style="font-size:1.7rem;font-weight:800;color:white;margin-bottom:12px;">Siap Menyeberang?</h2>
        <p style="color:rgba(255,255,255,.75);margin-bottom:28px;font-size:1rem;">Pesan tiket sekarang dan perjalanan Anda terjamin.</p>
        <a href="{{ route('jadwal') }}" class="btn btn-lg" style="background:white;color:var(--primary);font-weight:700;">
            <i class="bi bi-ticket-perforated"></i> Pesan Tiket Sekarang
        </a>
    </div>
</section>

@endsection
