@extends('layouts.app')
@section('title', 'Pesan Tiket')

@section('content')

<div style="padding:32px 0 60px;">
    <div class="container" style="max-width:640px;">

        {{-- KEMBALI --}}
        <a href="{{ route('jadwal', ['tanggal' => $jadwal->tanggal->format('Y-m-d')]) }}"
           style="display:inline-flex;align-items:center;gap:6px;font-size:.875rem;color:var(--primary);font-weight:600;margin-bottom:20px;text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Pilih jadwal lain
        </a>

        <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:24px;">Pesan Tiket</h1>

        {{-- ERROR --}}
        @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:20px;">
            <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;"></i>
            <div>
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('booking.proses') }}" id="formBooking">
            @csrf
            <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">

            {{-- JADWAL DIPILIH --}}
            <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:20px;color:white;">
                <div style="display:flex;align-items:center;gap:20px;">
                    <div>
                        <div style="font-family:'Poppins',sans-serif;font-size:2rem;font-weight:800;line-height:1;">
                            {{ \Carbon\Carbon::parse($jadwal->jam_keberangkatan)->format('H:i') }}
                        </div>
                        <div style="font-size:.72rem;font-weight:600;opacity:.8;text-transform:uppercase;letter-spacing:.5px;">WIB</div>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:700;font-size:.95rem;margin-bottom:3px;">
                            <i class="bi bi-ship" style="margin-right:5px;opacity:.8;"></i>
                            {{ $jadwal->kapal->nama_kapal }}
                        </div>
                        <div style="font-size:.8rem;opacity:.8;">
                            {{ $jadwal->tanggal->translatedFormat('D, d M Y') }}
                        </div>
                        <span style="display:inline-block;background:rgba(255,255,255,.2);border-radius:999px;font-size:.72rem;font-weight:700;padding:3px 12px;margin-top:8px;">
                            {{ $jadwal->kursi_tersedia }} kursi tersisa
                        </span>
                    </div>
                </div>
            </div>

            {{-- JUMLAH TIKET --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:14px;">
                <div style="display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <div style="font-weight:700;font-size:.95rem;margin-bottom:2px;">Jumlah tiket</div>
                        <div style="font-size:.78rem;color:var(--text-muted);">
                            Maks {{ min(5, $jadwal->kursi_tersedia) }} tiket per pemesanan
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:16px;">
                        <button type="button" id="btnKurang"
                                onclick="ubahJumlah(-1)"
                                style="width:38px;height:38px;border-radius:50%;border:1.5px solid var(--border);background:var(--surface);cursor:pointer;font-size:1.2rem;display:flex;align-items:center;justify-content:center;color:var(--text-secondary);transition:all .2s;"
                                onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
                                onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-secondary)'">
                            <i class="bi bi-dash"></i>
                        </button>
                        <span id="jumlahDisplay" style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:800;min-width:24px;text-align:center;">1</span>
                        <input type="hidden" name="jumlah_tiket" id="inputJumlah" value="1">
                        <button type="button" id="btnTambah"
                                onclick="ubahJumlah(1)"
                                style="width:38px;height:38px;border-radius:50%;background:var(--primary);border:none;cursor:pointer;font-size:1.2rem;display:flex;align-items:center;justify-content:center;color:white;transition:all .2s;box-shadow:0 2px 8px rgba(14,165,233,.3);"
                                onmouseover="this.style.background='var(--primary-dark)'"
                                onmouseout="this.style.background='var(--primary)'">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- TIMER --}}
            <div id="timerBanner" style="background:var(--warning-light);border:1.5px solid var(--warning);border-radius:var(--radius);padding:12px 18px;margin-bottom:14px;display:flex;align-items:center;gap:12px;">
                <i class="bi bi-clock-fill" style="color:var(--warning);flex-shrink:0;"></i>
                <div style="flex:1;font-size:.8rem;font-weight:600;color:#92400E;">
                    Selesaikan dalam batas waktu
                </div>
                <div id="timerDisplay" style="font-family:'Poppins',sans-serif;font-size:1.2rem;font-weight:800;color:#92400E;">03:00</div>
            </div>

            {{-- DATA PENUMPANG (per orang) --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:14px;">
                <div style="font-weight:700;font-size:.95rem;margin-bottom:16px;">Data penumpang</div>
                <div id="penumpangContainer">
                    <div class="penumpang-row" style="margin-bottom:12px;">
                        <label style="display:block;font-size:.78rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px;">Penumpang 1</label>
                        <input type="text"
                               name="penumpang[]"
                               class="form-control"
                               placeholder="Nama lengkap"
                               required>
                    </div>
                </div>
            </div>

            {{-- KONTAK PEMESAN --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px 24px;margin-bottom:14px;">
                <div style="font-weight:700;font-size:.95rem;margin-bottom:16px;">Kontak pemesan</div>

                <div class="form-group" style="margin-bottom:14px;">
                    <label style="display:block;font-size:.78rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px;">Nama pemesan</label>
                    <input type="text"
                           name="nama_penumpang"
                           class="form-control {{ $errors->has('nama_penumpang') ? 'is-invalid' : '' }}"
                           placeholder="Nama lengkap pemesan"
                           value="{{ old('nama_penumpang') }}"
                           required>
                    @error('nama_penumpang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label style="display:block;font-size:.78rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px;">No. HP / WhatsApp</label>
                    <input type="tel"
                           name="no_hp"
                           class="form-control {{ $errors->has('no_hp') ? 'is-invalid' : '' }}"
                           placeholder="08xx-xxxx-xxxx"
                           value="{{ old('no_hp') }}"
                           required>
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- TOTAL + SUBMIT --}}
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 24px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                    <div>
                        <div id="totalLabel" style="font-size:.82rem;color:var(--text-muted);">
                            Total (1 tiket × Rp {{ number_format($tarif->harga_tiket, 0, ',', '.') }})
                        </div>
                        <div id="totalDisplay" style="font-family:'Poppins',sans-serif;font-size:1.5rem;font-weight:800;color:var(--primary);">
                            Rp {{ number_format($tarif->harga_tiket, 0, ',', '.') }}
                        </div>
                        <div style="font-size:.72rem;color:var(--text-muted);margin-top:2px;">Dibayar tunai di loket</div>
                    </div>
                    <button type="submit" class="btn btn-primary" id="btnSubmit"
                            style="padding:14px 24px;border-radius:var(--radius);font-size:.95rem;white-space:nowrap;flex-shrink:0;width:100%;">
                        Pesan & Amankan Kursi <i class="bi bi-arrow-right" style="margin-left:4px;"></i>
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

{{-- MODAL WAKTU HABIS --}}
<div id="modalExpired" style="display:none;position:fixed;inset:0;z-index:500;background:rgba(15,23,42,.6);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
    <div style="background:var(--surface);border-radius:var(--radius-xl);padding:32px;max-width:360px;width:90%;text-align:center;box-shadow:var(--shadow-lg);">
        <div style="width:60px;height:60px;border-radius:50%;background:var(--danger-light);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.6rem;margin:0 auto 18px;">
            <i class="bi bi-clock-fill"></i>
        </div>
        <h3 style="margin-bottom:10px;">Waktu Habis</h3>
        <p style="font-size:.875rem;color:var(--text-secondary);margin-bottom:24px;line-height:1.6;">
            Batas waktu pengisian telah habis. Silakan pilih jadwal kembali.
        </p>
        <a href="{{ route('jadwal', ['tanggal' => $jadwal->tanggal->format('Y-m-d')]) }}"
           class="btn btn-primary" style="width:100%;justify-content:center;">
            Pilih Jadwal Lagi
        </a>
    </div>
</div>

@endsection

@push('scripts')
<script>
const HARGA     = {{ $tarif->harga_tiket }};
const MAX_TIKET = {{ min(5, $jadwal->kursi_tersedia) }};
const EXPIRES   = {{ $expiresAt }};

let jumlah = 1;

// ============================================================
// COUNTER +/-
// ============================================================
function ubahJumlah(delta) {
    const baru = jumlah + delta;
    if (baru < 1 || baru > MAX_TIKET) return;
    jumlah = baru;

    document.getElementById('jumlahDisplay').textContent = jumlah;
    document.getElementById('inputJumlah').value = jumlah;

    // Update total
    const total = jumlah * HARGA;
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('totalLabel').textContent   = 'Total (' + jumlah + ' tiket × Rp ' + HARGA.toLocaleString('id-ID') + ')';

    // Update disable state tombol
    document.getElementById('btnKurang').style.opacity = jumlah <= 1 ? '.35' : '1';
    document.getElementById('btnTambah').style.opacity = jumlah >= MAX_TIKET ? '.35' : '1';

    // Update form penumpang
    updatePenumpangFields();
}

// ============================================================
// FORM PENUMPANG DINAMIS
// ============================================================
function updatePenumpangFields() {
    const container = document.getElementById('penumpangContainer');
    const rows      = container.querySelectorAll('.penumpang-row');

    if (jumlah > rows.length) {
        // Tambah row
        for (let i = rows.length + 1; i <= jumlah; i++) {
            const row = document.createElement('div');
            row.className = 'penumpang-row';
            row.style.marginBottom = '12px';
            row.innerHTML = `
                <label style="display:block;font-size:.78rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px;">
                    Penumpang ${i}
                </label>
                <input type="text" name="penumpang[]" class="form-control"
                       placeholder="Nama lengkap" required
                       style="animation:fadeIn .2s ease;">
            `;
            container.appendChild(row);
        }
    } else if (jumlah < rows.length) {
        // Hapus row lebih
        for (let i = rows.length; i > jumlah; i--) {
            rows[i - 1].remove();
        }
    }
}

// ============================================================
// TIMER 3 MENIT
// ============================================================
const timerEl  = document.getElementById('timerDisplay');
const timerBanner = document.getElementById('timerBanner');
const modalExp = document.getElementById('modalExpired');

function updateTimer() {
    const sisa = EXPIRES - Math.floor(Date.now() / 1000);

    if (sisa <= 0) {
        clearInterval(timerInterval);
        timerEl.textContent = '00:00';
        modalExp.style.display = 'flex';
        document.getElementById('btnSubmit').disabled = true;
        return;
    }

    const m = Math.floor(sisa / 60);
    const s = sisa % 60;
    timerEl.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');

    // Ubah warna saat < 60 detik
    if (sisa < 60) {
        timerBanner.style.background    = 'var(--danger-light)';
        timerBanner.style.borderColor   = 'var(--danger)';
        timerEl.style.color             = 'var(--danger)';
    }
}

const timerInterval = setInterval(updateTimer, 1000);
updateTimer();

// ============================================================
// ANTI DOUBLE SUBMIT
// ============================================================
document.getElementById('formBooking').addEventListener('submit', function() {
    const btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:15px;height:15px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Memproses...';
});
</script>
<style>
@keyframes spin   { to { transform: rotate(360deg); } }
@keyframes fadeIn { from { opacity:0;transform:translateY(-4px); } to { opacity:1;transform:translateY(0); } }
</style>
@endpush
