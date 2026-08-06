@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- HERO SECTION --}}
<section class="hero">
    <div class="container">
        <div class="hero-content">

            <h1 class="hero-title">
                Pelabuhan Sleko
                <span class="highlight">→ Kampung Laut</span>
            </h1>

            <div style="display:flex;gap:20px;flex-wrap:wrap;margin-bottom:32px;font-size:.875rem;color:rgba(255,255,255,.7);">
                <span><i class="bi bi-clock" style="margin-right:5px;"></i>± 45 menit</span>
                <span><i class="bi bi-geo-alt" style="margin-right:5px;"></i>± 12 km</span>
                <span><i class="bi bi-boat" style="margin-right:5px;"></i>Kapal Motor</span>
            </div>

            {{-- DATE PICKER --}}
            <div style="background:white;border-radius:var(--radius-xl);padding:24px;max-width:600px;box-shadow:var(--shadow-lg);">
                <p style="font-size:.875rem;font-weight:600;color:var(--text-primary);margin-bottom:16px;">
                    Pilih tanggal penyeberangan
                </p>

                <div style="display:flex;gap:16px;overflow-x:auto;padding-bottom:12px;">
                    @foreach($tanggalPicker as $tgl)
                    <a href="{{ route('jadwal', ['tanggal' => $tgl['tanggal']]) }}"
                       style="flex-shrink:0;width:62px;text-align:center;padding:12px 8px;border-radius:12px;text-decoration:none;transition:all .2s;
                              {{ $tgl['is_today'] ? 'background:var(--primary);color:white;' : 'background:var(--bg);color:var(--text-primary);border:1.5px solid var(--border);' }}"
                       onmouseover="{{ $tgl['is_today'] ? '' : "this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" }}"
                       onmouseout="{{ $tgl['is_today'] ? '' : "this.style.borderColor='var(--border)';this.style.color='var(--text-primary)'" }}">
                        <div style="font-size:.72rem;font-weight:600;opacity:{{ $tgl['is_today'] ? '1' : '.6' }};margin-bottom:4px;">
                            {{ $tgl['hari_singkat'] }}
                        </div>
                        <div style="font-size:1.3rem;font-weight:800;font-family:'Poppins',sans-serif;line-height:1;">
                            {{ $tgl['hari_angka'] }}
                        </div>
                        <div style="font-size:.72rem;opacity:{{ $tgl['is_today'] ? '1' : '.6' }};margin-top:4px;">
                            {{ $tgl['bulan_singkat'] }}
                        </div>
                    </a>
                    @endforeach
                </div>

                <div style="display:flex;gap:8px;margin-bottom:2px;flex-wrap:wrap;">
                    @foreach($rutes as $r)
                    <label style="flex:1;min-width:140px;cursor:pointer;">
                        <input type="radio"
                            name="rute_pilih"
                            value="{{ $r->id }}"
                            id="rute_{{ $r->id }}"
                            style="display:none;"
                            onchange="updateRute({{ $r->id }})">
                        <div class="rute-option" id="rute-card-{{ $r->id }}"
                            style="padding:10px 14px;border-radius:10px;border:1.5px solid var(--border);
                                    background:var(--bg);text-align:center;transition:all .2s;
                                    font-size:.82rem;font-weight:600;color:var(--text-secondary);">
                            <i class="bi bi-arrow-right-circle" style="margin-right:5px;"></i>
                            {{ $r->pelabuhan_asal }} → {{ $r->pelabuhan_tujuan }}
                        </div>
                    </label>
                    @endforeach
                </div>

                <a href="{{ route('jadwal', ['tanggal' => today()->format('Y-m-d')]) }}"
                   class="btn btn-primary"
                   style="width:100%;margin-top:16px;padding:14px;font-size:1rem;border-radius:var(--radius);justify-content:center;">
                    Lihat Jadwal Kapal <i class="bi bi-arrow-right" style="margin-left:4px;"></i>
                </a>
            </div>

        </div>
    </div>
    <div class="hero-wave"></div>
</section>

{{-- CUACA STRIP --}}
<section class="weather-strip">
    <div class="container">
        <div class="weather-inner">
            {{-- Status Layar --}}
            <div class="weather-status"
                 style="background:{{ $cuaca['status_layar']['bg'] }};color:{{ $cuaca['status_layar']['color'] }};">
                <i class="bi bi-{{ $cuaca['status_layar']['icon'] }}"></i>
                {{ $cuaca['status_layar']['label'] }}
            </div>

            <div style="width:1px;height:32px;background:var(--border);"></div>

            {{-- Ikon cuaca --}}
            <div class="weather-item">
                <img src="{{ $cuaca['ikon_url'] }}" width="36" alt="" style="margin:-4px 0;">
                <div>
                    <div class="weather-item-val">{{ $cuaca['kondisi'] }}</div>
                    <div class="weather-item-label">Perairan Sleko – Kampung Laut</div>
                </div>
            </div>

            <div style="width:1px;height:32px;background:var(--border);"></div>

            {{-- Tinggi gelombang --}}
            <div class="weather-item">
                <i class="bi bi-tsunami" style="color:#6366F1;font-size:1.15rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['tinggi_ombak'] }}</div>
                    <div class="weather-item-label">Tinggi Gelombang</div>
                </div>
            </div>

            {{-- Angin --}}
            <div class="weather-item">
                <i class="bi bi-wind" style="color:var(--primary);font-size:1.15rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['kecepatan_angin'] }} m/s</div>
                    <div class="weather-item-label">Kecepatan Angin</div>
                </div>
            </div>

            {{-- Suhu --}}
            <div class="weather-item">
                <i class="bi bi-thermometer-half" style="color:#F59E0B;font-size:1.15rem;"></i>
                <div>
                    <div class="weather-item-val">{{ $cuaca['suhu'] }}°C</div>
                    <div class="weather-item-label">Suhu Udara</div>
                </div>
            </div>

            <div class="weather-update">
                <i class="bi bi-circle-fill" style="font-size:.45rem;color:var(--accent);margin-right:5px;"></i>
                Data langsung · {{ $cuaca['terakhir_update'] }}
            </div>
        </div>
    </div>
</section>

{{-- INFO BAWAH: Pembayaran + Cara Pesan --}}
<section class="section-sm">
    <div class="container">
        <div class="grid-2" style="gap:24px;">

            {{-- Pembayaran Offline --}}
            <div style="background:var(--text-primary);border-radius:var(--radius-xl);padding:32px;color:#94A3B8;">
                <span style="background:#1E293B;color:#94A3B8;font-size:.72rem;font-weight:700;padding:4px 12px;border-radius:999px;text-transform:uppercase;letter-spacing:.5px;margin-bottom:18px;display:inline-block;">
                    Pembayaran Offline
                </span>
                <h2 style="font-size:1.4rem;font-weight:800;color:white;margin-bottom:14px;line-height:1.3;">
                    Bayar langsung di loket pelabuhan
                </h2>
                <p style="font-size:.875rem;line-height:1.75;">
                    Pesan & amankan kursi Anda lewat aplikasi sekarang. Pembayaran tunai dilakukan saat tiba di Pelabuhan Sleko sebelum keberangkatan. Tunjukkan e-tiket QR Anda ke petugas.
                </p>
            </div>

            {{-- Cara Pesan --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-xl);padding:32px;">
                <h3 style="font-size:1rem;font-weight:700;margin-bottom:20px;color:var(--text-primary);">
                    Cara pesan tiket
                </h3>
                <div style="display:flex;flex-direction:column;gap:16px;">
                    @foreach([
                        ['no'=>1,'teks'=>'Pilih tanggal & jam penyeberangan'],
                        ['no'=>2,'teks'=>'Cek ketersediaan kursi & tentukan jumlah tiket'],
                        ['no'=>3,'teks'=>'Terima e-tiket QR, bayar di loket saat tiba'],
                    ] as $step)
                    <div style="display:flex;align-items:center;gap:16px;">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.875rem;flex-shrink:0;">
                            {{ $step['no'] }}
                        </div>
                        <span style="font-size:.875rem;color:var(--text-secondary);font-weight:500;">{{ $step['teks'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
let tanggalDipilih = '{{ today()->format('Y-m-d') }}';
let ruteDipilih    = null;

function updateRute(ruteId) {
    ruteDipilih = ruteId;

    // Update visual rute card
    document.querySelectorAll('[id^="rute-card-"]').forEach(function(el) {
        el.style.background     = 'var(--bg)';
        el.style.borderColor    = 'var(--border)';
        el.style.color          = 'var(--text-secondary)';
    });

    var selected = document.getElementById('rute-card-' + ruteId);
    if (selected) {
        selected.style.background  = 'var(--primary-light)';
        selected.style.borderColor = 'var(--primary)';
        selected.style.color       = 'var(--primary-dark)';
    }

    updateBtnLink();
}

function pilihTanggal(tanggal) {
    tanggalDipilih = tanggal;

    // Update visual tanggal
    document.querySelectorAll('[id^="tgl-"]').forEach(function(el) {
        el.style.background = 'var(--bg)';
        el.style.color      = 'var(--text-primary)';
        el.style.border     = '1.5px solid var(--border)';
    });

    var selected = document.getElementById('tgl-' + tanggal);
    if (selected) {
        selected.style.background = 'var(--primary)';
        selected.style.color      = 'white';
        selected.style.border     = 'none';
    }

    updateBtnLink();
}

function updateBtnLink() {
    var btn    = document.getElementById('btnLihatJadwal');
    var params = '?tanggal=' + tanggalDipilih;
    if (ruteDipilih) params += '&rute_id=' + ruteDipilih;
    btn.href = '{{ route('jadwal') }}' + params;
}

// Auto pilih rute pertama
document.addEventListener('DOMContentLoaded', function() {
    var firstRute = document.querySelector('input[name="rute_pilih"]');
    if (firstRute) {
        firstRute.checked = true;
        updateRute(firstRute.value);
    }
});
</script>
@endpush

@endsection
