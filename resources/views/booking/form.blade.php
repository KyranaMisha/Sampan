@extends('layouts.app')
@section('title', 'Pesan Tiket')

@section('content')
<div style="padding:48px 0;">
    <div class="container" style="max-width:860px;">

        {{-- BREADCRUMB --}}
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:28px;font-size:.85rem;color:var(--text-muted);">
            <a href="{{ route('beranda') }}" style="color:var(--text-muted);">Beranda</a>
            <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
            <a href="{{ route('jadwal') }}" style="color:var(--text-muted);">Jadwal</a>
            <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
            <span style="color:var(--primary);font-weight:600;">Pesan Tiket</span>
        </div>

        {{-- STEP INDICATOR --}}
        <div style="display:flex;align-items:center;gap:0;margin-bottom:36px;">
            @foreach([
                ['num'=>'1','label'=>'Pilih Jadwal','done'=>true],
                ['num'=>'2','label'=>'Data Penumpang','active'=>true],
                ['num'=>'3','label'=>'Konfirmasi'],
            ] as $step)
            <div style="display:flex;align-items:center;flex:1;">
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;position:relative;z-index:1;">
                    <div style="width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.82rem;font-weight:700;
                        background:{{ isset($step['done']) ? 'var(--accent)' : (isset($step['active']) ? 'var(--primary)' : 'var(--border)') }};
                        color:{{ isset($step['done']) || isset($step['active']) ? 'white' : 'var(--text-muted)' }};">
                        @if(isset($step['done']))<i class="bi bi-check"></i>@else{{ $step['num'] }}@endif
                    </div>
                    <span style="font-size:.72rem;font-weight:600;color:{{ isset($step['active']) ? 'var(--primary)' : 'var(--text-muted)' }};white-space:nowrap;">
                        {{ $step['label'] }}
                    </span>
                </div>
                @if(!$loop->last)
                <div style="flex:1;height:2px;margin:0 8px;margin-bottom:22px;background:{{ isset($step['done']) ? 'var(--accent)' : 'var(--border)' }};"></div>
                @endif
            </div>
            @endforeach
        </div>

        <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start;">

            {{-- FORM --}}
            <div>
                {{-- TIMER BANNER --}}
                <div id="timerBanner" style="background:var(--warning-light);border:1.5px solid var(--warning);border-radius:var(--radius);padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
                    <i class="bi bi-clock-fill" style="color:var(--warning);font-size:1.1rem;flex-shrink:0;"></i>
                    <div style="flex:1;">
                        <div style="font-size:.82rem;font-weight:600;color:#92400E;">Sisa waktu pengisian</div>
                        <div style="font-size:.78rem;color:#92400E;opacity:.8;">Selesaikan dalam waktu yang tersedia</div>
                    </div>
                    <div id="timerDisplay" style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:800;color:#92400E;min-width:60px;text-align:center;">
                        03:00
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-person-fill" style="color:var(--primary);margin-right:8px;"></i>Data Penumpang</h3>
                    </div>
                    <div class="card-body">

                        @if($errors->any())
                        <div class="alert alert-error">
                            <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;"></i>
                            <div>
                                <strong>Periksa kembali:</strong>
                                <ul style="margin:6px 0 0;padding-left:16px;">
                                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('booking.proses') }}" id="formBooking">
                            @csrf
                            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">

                            <div class="form-group">
                                <label class="form-label">Nama Penumpang <span class="required">*</span></label>
                                <input type="text" name="nama_penumpang"
                                       class="form-control {{ $errors->has('nama_penumpang') ? 'is-invalid' : '' }}"
                                       placeholder="Nama lengkap sesuai KTP"
                                       value="{{ old('nama_penumpang') }}" required autofocus>
                                @error('nama_penumpang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Nomor HP <span class="required">*</span></label>
                                <input type="tel" name="no_hp"
                                       class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                                       placeholder="08xx-xxxx-xxxx"
                                       value="{{ old('no_hp') }}" required>
                                <div style="font-size:.75rem;color:var(--text-muted);margin-top:5px;">
                                    <i class="bi bi-info-circle" style="margin-right:3px;"></i>
                                    Gunakan nomor ini untuk cek tiket di "Tiket Saya"
                                </div>
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Jumlah Tiket <span class="required">*</span></label>
                                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                    @for($i=1; $i<=min(20,$jadwal->kursi_tersedia); $i++)
                                    <label style="cursor:pointer;">
                                        <input type="radio" name="jumlah_tiket" value="{{ $i }}"
                                               id="tiket{{ $i }}"
                                               {{ old('jumlah_tiket', 1) == $i ? 'checked' : '' }}
                                               style="display:none;" class="tiket-radio">
                                        <div class="tiket-btn" data-value="{{ $i }}"
                                             style="width:44px;height:44px;border-radius:var(--radius-sm);border:1.5px solid {{ old('jumlah_tiket',1)==$i ? 'var(--primary)' : 'var(--border)' }};background:{{ old('jumlah_tiket',1)==$i ? 'var(--primary)' : 'var(--surface)' }};color:{{ old('jumlah_tiket',1)==$i ? 'white' : 'var(--text-primary)' }};display:flex;align-items:center;justify-content:center;font-weight:700;transition:var(--transition);cursor:pointer;">
                                            {{ $i }}
                                        </div>
                                    </label>
                                    @endfor
                                </div>
                                <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px;">
                                    Tersedia {{ $jadwal->kursi_tersedia }} kursi
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary"
                                    style="width:100%;padding:13px;font-size:.95rem;border-radius:var(--radius);"
                                    id="btnBooking">
                                <i class="bi bi-ticket-perforated"></i> Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- RINGKASAN --}}
            <div>
                <div class="card" style="position:sticky;top:80px;">
                    <div class="card-header">
                        <h3 style="font-size:.9rem;">Ringkasan Perjalanan</h3>
                    </div>
                    <div class="card-body" style="padding:20px;">
                        <div style="display:flex;align-items:center;gap:12px;padding:14px;background:var(--primary-light);border-radius:var(--radius);margin-bottom:18px;">
                            <i class="bi bi-ship" style="font-size:1.5rem;color:var(--primary);flex-shrink:0;"></i>
                            <div>
                                <div style="font-weight:700;font-size:.9rem;">{{ $jadwal->kapal->nama_kapal }}</div>
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:11px;font-size:.85rem;">
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--text-muted);">Rute</span>
                                <span style="font-weight:600;text-align:right;max-width:160px;">{{ $jadwal->rute->pelabuhan_asal }} → {{ $jadwal->rute->pelabuhan_tujuan }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--text-muted);">Tanggal</span>
                                <span style="font-weight:600;">{{ $jadwal->tanggal->translatedFormat('d M Y') }}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--text-muted);">Jam</span>
                                <span style="font-weight:700;color:var(--primary);">{{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }} WIB</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;">
                                <span style="color:var(--text-muted);">Harga/tiket</span>
                                <span style="font-weight:600;">Rp {{ number_format($tarif->harga_tiket, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div style="height:1px;background:var(--border);margin:16px 0;"></div>

                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:.82rem;color:var(--text-muted);">Total Bayar</span>
                            <div id="totalHarga" style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:800;color:var(--primary);">
                                Rp {{ number_format($tarif->harga_tiket, 0, ',', '.') }}
                            </div>
                        </div>

                        <div style="margin-top:14px;padding:11px 14px;background:var(--warning-light);border-radius:var(--radius-sm);font-size:.78rem;color:#92400E;display:flex;gap:8px;align-items:flex-start;">
                            <i class="bi bi-info-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                            Bayar langsung di loket pelabuhan saat keberangkatan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL WAKTU HABIS --}}
<div id="expiredModal" style="display:none;position:fixed;inset:0;z-index:500;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:var(--surface);border-radius:var(--radius-xl);padding:32px;max-width:380px;width:90%;text-align:center;box-shadow:var(--shadow-lg);animation:modalIn .25s ease;">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--danger-light);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 18px;">
            <i class="bi bi-clock-fill"></i>
        </div>
        <h3 style="font-size:1.1rem;margin-bottom:10px;">Waktu Habis!</h3>
        <p style="font-size:.875rem;color:var(--text-secondary);margin-bottom:24px;line-height:1.6;">
            Batas waktu 3 menit telah habis. Kursi yang Anda pilih telah dilepas kembali. Silakan pilih jadwal lagi.
        </p>
        <a href="{{ route('jadwal') }}" class="btn btn-primary" style="width:100%;">
            <i class="bi bi-calendar3"></i> Pilih Jadwal Lagi
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script>
const harga      = {{ $tarif->harga_tiket }};
const expiresAt  = {{ $expiresAt }};  // Unix timestamp dari server

// ============================================================
// TIMER 3 MENIT
// ============================================================
const timerDisplay = document.getElementById('timerDisplay');
const timerBanner  = document.getElementById('timerBanner');
const expiredModal = document.getElementById('expiredModal');

function updateTimer() {
    const now       = Math.floor(Date.now() / 1000);
    const remaining = expiresAt - now;

    if (remaining <= 0) {
        // Waktu habis
        clearInterval(timerInterval);
        timerDisplay.textContent = '00:00';
        expiredModal.style.display = 'flex';
        document.getElementById('btnBooking').disabled = true;
        return;
    }

    const menit  = Math.floor(remaining / 60);
    const detik  = remaining % 60;
    timerDisplay.textContent = String(menit).padStart(2,'0') + ':' + String(detik).padStart(2,'0');

    // Warning saat < 60 detik
    if (remaining <= 60) {
        timerBanner.style.background = 'var(--danger-light)';
        timerBanner.style.borderColor = 'var(--danger)';
        timerDisplay.style.color = 'var(--danger)';
        timerBanner.querySelector('i').style.color = 'var(--danger)';
        timerBanner.querySelectorAll('div').forEach(d => d.style.color = '#991B1B');
    }
}

const timerInterval = setInterval(updateTimer, 1000);
updateTimer(); // Langsung jalankan sekali

// ============================================================
// SELECTOR JUMLAH TIKET
// ============================================================
function formatRp(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

document.querySelectorAll('.tiket-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.tiket-btn').forEach(btn => {
            btn.style.background    = 'var(--surface)';
            btn.style.color         = 'var(--text-primary)';
            btn.style.borderColor   = 'var(--border)';
        });
        const btn = this.parentElement.querySelector('.tiket-btn');
        btn.style.background  = 'var(--primary)';
        btn.style.color       = 'white';
        btn.style.borderColor = 'var(--primary)';
        document.getElementById('totalHarga').textContent = formatRp(parseInt(this.value) * harga);
    });
});

document.querySelectorAll('.tiket-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const radio = document.getElementById('tiket' + this.dataset.value);
        if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change')); }
    });
});

// Anti double submit
document.getElementById('formBooking').addEventListener('submit', function() {
    const btn = document.getElementById('btnBooking');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Memproses...';
});
</script>
<style>
@keyframes spin    { to { transform: rotate(360deg); } }
@keyframes modalIn { from { opacity:0; transform:scale(.94) translateY(8px); } to { opacity:1; transform:scale(1) translateY(0); } }
</style>
@endpush
