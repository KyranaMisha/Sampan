@extends('layouts.admin')
@section('title', $jadwal ? 'Edit Jadwal' : 'Tambah Jadwal')
@section('page-title', $jadwal ? 'Edit Jadwal' : 'Tambah Jadwal')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">{{ $jadwal ? 'Edit Jadwal' : 'Tambah Jadwal' }}</div>
            <div class="page-subtitle">
                {{ $jadwal ? 'Edit satu jadwal ini saja — tidak mempengaruhi jadwal lain' : 'Buat jadwal tunggal atau jadwal berulang otomatis' }}
            </div>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;max-width:960px;">

    {{-- FORM UTAMA --}}
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="bi bi-calendar-plus" style="color:var(--primary);margin-right:8px;"></i>
                {{ $jadwal ? 'Edit Data Jadwal' : 'Data Jadwal' }}
            </h3>
            @if($jadwal)
            <span style="font-size:.75rem;color:var(--text-muted);background:var(--bg);padding:3px 10px;border-radius:999px;border:1px solid var(--border);">
                <i class="bi bi-pencil-square" style="margin-right:4px;"></i>Edit Satu Jadwal
            </span>
            @endif
        </div>
        <div class="card-body">

            @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <div>
                    <strong style="display:block;margin-bottom:4px;">Periksa kembali:</strong>
                    <ul style="padding-left:16px;margin:0;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form method="POST"
                  action="{{ $jadwal ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}"
                  id="jadwalForm">
                @csrf
                @if($jadwal) @method('PUT') @endif

                {{-- Kapal --}}
                <div class="form-group">
                    <label class="form-label">Armada Kapal <span class="req">*</span></label>
                    <select name="kapal_id" class="form-select {{ $errors->has('kapal_id') ? 'is-invalid' : '' }}"
                            required id="selectKapal">
                        <option value="">— Pilih Kapal —</option>
                        @foreach($kapal as $k)
                        <option value="{{ $k->id }}"
                                data-kapasitas="{{ $k->kapasitas_penumpang }}"
                                {{ old('kapal_id', $jadwal?->kapal_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kapal }} ({{ $k->kapasitas_penumpang }} penumpang)
                        </option>
                        @endforeach
                    </select>
                    @error('kapal_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="kapasitasHint" style="display:none;margin-top:6px;font-size:.78rem;color:var(--primary);">
                        <i class="bi bi-people-fill" style="margin-right:4px;"></i>
                        <span id="kapasitasTxt"></span>
                    </div>
                </div>

                {{-- Rute --}}
                <div class="form-group">
                    <label class="form-label">Rute Penyeberangan <span class="req">*</span></label>
                    <select name="rute_id" class="form-select {{ $errors->has('rute_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Pilih Rute —</option>
                        @foreach($rute as $r)
                        <option value="{{ $r->id }}"
                                {{ old('rute_id', $jadwal?->rute_id) == $r->id ? 'selected' : '' }}>
                            {{ $r->pelabuhan_asal }} → {{ $r->pelabuhan_tujuan }}
                        </option>
                        @endforeach
                    </select>
                    @error('rute_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Tanggal --}}
                <div class="form-group">
                    <label class="form-label">
                        {{ $jadwal ? 'Tanggal Keberangkatan' : 'Tanggal Mulai' }}
                        <span class="req">*</span>
                    </label>
                    <input type="date"
                           name="tanggal"
                           class="form-control {{ $errors->has('tanggal') ? 'is-invalid' : '' }}"
                           value="{{ old('tanggal', $jadwal?->tanggal?->format('Y-m-d')) }}"
                           min="{{ today()->format('Y-m-d') }}"
                           required>
                    @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- ==============================================
                     JAM KEBERANGKATAN
                     - Edit mode: satu input
                     - Create mode: multi-input (bisa tambah)
                =============================================== --}}
                @if($jadwal)
                {{-- Edit: jam tunggal --}}
                <div class="form-group">
                    <label class="form-label">Jam Keberangkatan <span class="req">*</span></label>
                    <input type="time"
                           name="jam_single"
                           class="form-control {{ $errors->has('jam_single') ? 'is-invalid' : '' }}"
                           value="{{ old('jam_single', substr($jadwal->jam_keberangkatan, 0, 5)) }}"
                           required>
                    @error('jam_single')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Edit: kursi --}}
                <div class="form-group">
                    <label class="form-label">Kursi Tersedia</label>
                    <div style="position:relative;">
                        <input type="number"
                               name="kursi_tersedia"
                               class="form-control"
                               min="0"
                               max="{{ $jadwal->kapal->kapasitas_penumpang }}"
                               value="{{ old('kursi_tersedia', $jadwal->kursi_tersedia) }}">
                        <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:.75rem;color:var(--text-muted);">
                            / {{ $jadwal->kapal->kapasitas_penumpang }}
                        </span>
                    </div>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:5px;">
                        <i class="bi bi-exclamation-circle" style="margin-right:3px;"></i>
                        Ubah hanya jika ada kekeliruan data.
                    </div>
                </div>

                @else
                {{-- Create: multi-jam --}}
                <div class="form-group">
                    <label class="form-label">Jam Keberangkatan <span class="req">*</span></label>
                    <div id="jamContainer">
                        <div class="jam-row" style="display:flex;gap:10px;align-items:center;margin-bottom:10px;">
                            <input type="time"
                                   name="jam_keberangkatan[]"
                                   class="form-control {{ $errors->has('jam_keberangkatan.0') ? 'is-invalid' : '' }}"
                                   value="{{ old('jam_keberangkatan.0', '07:00') }}"
                                   required
                                   style="max-width:160px;">
                            <button type="button" onclick="hapusJam(this)"
                                    style="padding:8px 12px;background:var(--danger-light);color:var(--danger);border:1px solid #FECACA;border-radius:8px;cursor:pointer;font-size:.82rem;display:none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" onclick="tambahJam()"
                            style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:var(--primary-light);color:var(--primary);border:1.5px dashed var(--primary);border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;margin-top:4px;">
                        <i class="bi bi-plus-circle"></i> Tambah Jam
                    </button>
                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px;">
                        Bisa tambahkan beberapa jam sekaligus. Duplikat akan otomatis dilewati.
                    </div>
                </div>

                {{-- ==============================================
                     JADWAL BERULANG (hanya saat create)
                =============================================== --}}
                <div style="background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius);padding:18px 20px;margin-bottom:20px;">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;margin-bottom:0;" id="labelBerulang">
                        <div style="position:relative;">
                            <input type="checkbox" id="jadwalBerulang" name="jadwal_berulang" value="1"
                                   {{ old('jadwal_berulang') ? 'checked' : '' }}
                                   style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.9rem;color:var(--text-primary);">
                                <i class="bi bi-arrow-repeat" style="color:var(--primary);margin-right:5px;"></i>
                                Buat jadwal otomatis berulang (1 bulan)
                            </div>
                            <div style="font-size:.75rem;color:var(--text-muted);margin-top:2px;">
                                Sistem akan membuat jadwal setiap minggu selama 1 bulan ke depan
                            </div>
                        </div>
                    </label>

                    {{-- Panel hari berulang (muncul saat checkbox aktif) --}}
                    <div id="panelBerulang" style="{{ old('jadwal_berulang') ? '' : 'display:none;' }} margin-top:16px;padding-top:16px;border-top:1px solid var(--border);">
                        <div style="font-size:.82rem;font-weight:600;color:var(--text-primary);margin-bottom:12px;">
                            Pilih hari yang akan dibuat jadwalnya:
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;">
                            @foreach([0=>'Minggu',1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu'] as $angka => $nama)
                            <label style="display:flex;align-items:center;gap:7px;padding:8px 16px;border:1.5px solid var(--border);border-radius:8px;cursor:pointer;font-size:.82rem;font-weight:500;transition:all .2s;background:var(--surface);"
                                   id="labelHari{{ $angka }}"
                                   onmouseover="this.style.borderColor='var(--primary)'"
                                   onmouseout="updateHariBorder({{ $angka }})">
                                <input type="checkbox"
                                       name="hari_berulang[]"
                                       value="{{ $angka }}"
                                       id="hari{{ $angka }}"
                                       {{ is_array(old('hari_berulang')) && in_array($angka, old('hari_berulang')) ? 'checked' : '' }}
                                       style="accent-color:var(--primary);width:15px;height:15px;"
                                       onchange="updateHariBorder({{ $angka }})">
                                {{ $nama }}
                            </label>
                            @endforeach
                        </div>
                        <div style="margin-top:12px;padding:10px 14px;background:var(--primary-light);border-radius:8px;font-size:.78rem;color:var(--primary-dark);">
                            <i class="bi bi-info-circle" style="margin-right:5px;"></i>
                            Jadwal akan dibuat mulai dari tanggal yang dipilih sampai <strong id="tanggalAkhirHint">1 bulan ke depan</strong>.
                            Jadwal yang sudah ada (duplikat) akan dilewati otomatis.
                        </div>
                    </div>
                </div>

                {{-- Preview ringkasan --}}
                <div id="previewRingkasan" style="display:none;padding:14px 18px;background:var(--accent-light);border:1px solid #BBF7D0;border-radius:var(--radius);margin-bottom:20px;font-size:.82rem;color:#15803D;">
                    <i class="bi bi-calendar-check" style="margin-right:6px;"></i>
                    <span id="previewTeks"></span>
                </div>

                @endif

                <div style="height:1px;background:var(--border);margin:8px 0 22px;"></div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="bi bi-{{ $jadwal ? 'check-lg' : 'plus-circle' }}"></i>
                        {{ $jadwal ? 'Simpan Perubahan' : 'Buat Jadwal' }}
                    </button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>

    {{-- PANEL KANAN --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card">
            <div class="card-header">
                <h3 style="font-size:.9rem;">
                    <i class="bi bi-lightbulb" style="color:var(--warning);margin-right:6px;"></i>Panduan
                </h3>
            </div>
            <div class="card-body" style="padding:16px 20px;">
                <ul style="padding-left:16px;margin:0;font-size:.82rem;color:var(--text-secondary);line-height:2.1;">
                    @if($jadwal)
                    <li>Edit ini hanya mengubah <strong>satu jadwal</strong> ini saja</li>
                    <li>Jadwal lain tidak ikut berubah</li>
                    <li>Kursi hanya diubah jika ada kekeliruan</li>
                    @else
                    <li>Tambah beberapa jam sekaligus untuk efisiensi</li>
                    <li>Mode berulang membuat jadwal setiap minggu</li>
                    <li>Duplikat (kapal+tanggal+jam sama) dilewati otomatis</li>
                    <li>Hasil jadwal tetap bisa diedit/dihapus satu per satu</li>
                    @endif
                </ul>
            </div>
        </div>

        @if($jadwal)
        <div class="card">
            <div class="card-header">
                <h3 style="font-size:.9rem;">
                    <i class="bi bi-bar-chart" style="color:var(--primary);margin-right:6px;"></i>Info Jadwal
                </h3>
            </div>
            <div class="card-body" style="padding:16px 20px;">
                <div style="display:flex;flex-direction:column;gap:11px;font-size:.85rem;">
                    @php
                        $kap   = $jadwal->kapal->kapasitas_penumpang;
                        $pakai = $kap - $jadwal->kursi_tersedia;
                        $pct   = $kap > 0 ? round(($pakai / $kap) * 100) : 0;
                    @endphp
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Total Booking</span>
                        <strong>{{ $jadwal->booking()->count() }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Kursi Terpakai</span>
                        <strong>{{ $pakai }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Kursi Tersedia</span>
                        <strong style="color:var(--accent);">{{ $jadwal->kursi_tersedia }}</strong>
                    </div>
                    <div style="margin-top:4px;">
                        <div style="height:8px;background:var(--border);border-radius:999px;overflow:hidden;">
                            <div style="height:100%;width:{{ $pct }}%;border-radius:999px;background:{{ $pct>=90?'var(--danger)':($pct>=60?'var(--warning)':'var(--accent)') }};transition:width .5s;"></div>
                        </div>
                        <div style="font-size:.72rem;color:var(--text-muted);margin-top:4px;text-align:right;">{{ $pct }}% terisi</div>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
// ============================================================
// KAPASITAS HINT
// ============================================================
const selectKapal = document.getElementById('selectKapal');
if (selectKapal) {
    selectKapal.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const kap = opt.dataset.kapasitas;
        const hint = document.getElementById('kapasitasHint');
        const txt  = document.getElementById('kapasitasTxt');
        if (kap && this.value) {
            txt.textContent = 'Kapasitas ' + kap + ' penumpang. Kursi jadwal baru diset otomatis.';
            hint.style.display = 'block';
        } else {
            hint.style.display = 'none';
        }
    });
    selectKapal.dispatchEvent(new Event('change'));
}

// ============================================================
// MULTI-JAM (hanya create mode)
// ============================================================
let jamCount = 1;

function tambahJam() {
    jamCount++;
    const container = document.getElementById('jamContainer');
    const row = document.createElement('div');
    row.className = 'jam-row';
    row.style.cssText = 'display:flex;gap:10px;align-items:center;margin-bottom:10px;animation:fadeIn .2s ease;';
    row.innerHTML = `
        <input type="time" name="jam_keberangkatan[]" class="form-control"
               style="max-width:160px;" required>
        <button type="button" onclick="hapusJam(this)"
                style="padding:8px 12px;background:var(--danger-light);color:var(--danger);border:1px solid #FECACA;border-radius:8px;cursor:pointer;font-size:.82rem;">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(row);
    updateHapusBtns();
}

function hapusJam(btn) {
    const row = btn.closest('.jam-row');
    row.remove();
    jamCount--;
    updateHapusBtns();
}

function updateHapusBtns() {
    const rows = document.querySelectorAll('.jam-row');
    rows.forEach((row, i) => {
        const btn = row.querySelector('button');
        if (btn) btn.style.display = rows.length > 1 ? 'inline-flex' : 'none';
    });
}

// ============================================================
// JADWAL BERULANG TOGGLE
// ============================================================
const cbBerulang = document.getElementById('jadwalBerulang');
const panelBerulang = document.getElementById('panelBerulang');

if (cbBerulang) {
    cbBerulang.addEventListener('change', function() {
        panelBerulang.style.display = this.checked ? 'block' : 'none';
        updatePreview();
    });
}

function updateHariBorder(angka) {
    const cb    = document.getElementById('hari' + angka);
    const label = document.getElementById('labelHari' + angka);
    if (!cb || !label) return;
    if (cb.checked) {
        label.style.borderColor = 'var(--primary)';
        label.style.background  = 'var(--primary-light)';
        label.style.color       = 'var(--primary)';
    } else {
        label.style.borderColor = 'var(--border)';
        label.style.background  = 'var(--surface)';
        label.style.color       = 'var(--text-primary)';
    }
    updatePreview();
}

// Inisialisasi warna hari dari old values
document.querySelectorAll('[id^="hari"]').forEach(cb => {
    if (cb.checked) {
        const angka = cb.value;
        updateHariBorder(parseInt(angka));
    }
});

// ============================================================
// PREVIEW RINGKASAN
// ============================================================
function updatePreview() {
    const tanggalInput = document.querySelector('[name="tanggal"]');
    const previewEl    = document.getElementById('previewRingkasan');
    const previewTeks  = document.getElementById('previewTeks');
    const hintAkhir    = document.getElementById('tanggalAkhirHint');

    if (!previewEl) return;

    const isBerulang = cbBerulang && cbBerulang.checked;
    const tanggal    = tanggalInput ? tanggalInput.value : '';
    const hariNames  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

    if (!isBerulang || !tanggal) {
        previewEl.style.display = 'none';
        return;
    }

    // Hitung tanggal akhir (+1 bulan)
    const tglMulai = new Date(tanggal);
    const tglAkhir = new Date(tanggal);
    tglAkhir.setMonth(tglAkhir.getMonth() + 1);

    const opts = { day:'2-digit', month:'short', year:'numeric' };
    const fmtAkhir = tglAkhir.toLocaleDateString('id-ID', opts);
    if (hintAkhir) hintAkhir.textContent = fmtAkhir;

    // Hitung jumlah hari yang dipilih
    const hariDipilih = Array.from(document.querySelectorAll('[name="hari_berulang[]"]:checked'))
        .map(cb => hariNames[parseInt(cb.value)]);

    if (hariDipilih.length === 0) {
        previewEl.style.display = 'none';
        return;
    }

    // Hitung jumlah perkiraan jadwal
    let hitungJadwal = 0;
    const cur = new Date(tglMulai);
    const dipilihAngka = Array.from(document.querySelectorAll('[name="hari_berulang[]"]:checked'))
        .map(cb => parseInt(cb.value));
    while (cur <= tglAkhir) {
        if (dipilihAngka.includes(cur.getDay())) hitungJadwal++;
        cur.setDate(cur.getDate() + 1);
    }

    const jamRows = document.querySelectorAll('[name="jam_keberangkatan[]"]');
    const totalJadwal = hitungJadwal * jamRows.length;

    previewTeks.textContent = `Perkiraan akan dibuat ±${totalJadwal} jadwal untuk hari ${hariDipilih.join(', ')} dari ${tglMulai.toLocaleDateString('id-ID', opts)} sampai ${fmtAkhir}.`;
    previewEl.style.display = 'block';
}

// Update preview saat input berubah
document.querySelector('[name="tanggal"]')?.addEventListener('change', updatePreview);
document.querySelectorAll('[name="hari_berulang[]"]')?.forEach(cb => cb.addEventListener('change', updatePreview));

// ============================================================
// ANTI DOUBLE SUBMIT
// ============================================================
document.getElementById('jadwalForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Memproses...';
});
</script>
<style>
@keyframes spin   { to { transform: rotate(360deg); } }
@keyframes fadeIn { from { opacity:0; transform:translateY(-4px); } to { opacity:1; transform:translateY(0); } }
</style>
@endpush
