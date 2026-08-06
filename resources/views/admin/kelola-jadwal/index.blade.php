@extends('layouts.admin')
@section('title', 'Kelola Jadwal & Tarif')
@section('page-title', 'Kelola Jadwal')

@push('styles')
<style>
/* Modal styles — scoped */
.kj-modal-bg {
    display: none; position: fixed; inset: 0; z-index: 500;
    background: rgba(15,23,42,.5); backdrop-filter: blur(4px);
    align-items: center; justify-content: center;
}
.kj-modal-bg.open { display: flex; }
.kj-modal {
    background: var(--surface); border-radius: var(--radius-xl);
    padding: 28px 32px; max-width: 520px; width: 90%;
    box-shadow: var(--shadow-lg); animation: kjFadeIn .25s ease;
    max-height: 90vh; overflow-y: auto;
}
@keyframes kjFadeIn { from{opacity:0;transform:scale(.95) translateY(8px)} to{opacity:1;transform:scale(1) translateY(0)} }
.kj-modal h3 { font-size:1.1rem;font-weight:700;margin-bottom:20px; }
.kj-form-group { margin-bottom:16px; }
.kj-label { display:block;font-size:.8rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px; }
.kj-input {
    width:100%;padding:10px 14px;border:1.5px solid var(--border);
    border-radius:8px;font-family:'Inter',sans-serif;font-size:.875rem;
    color:var(--text-primary);background:var(--surface);outline:none;
    transition:all .2s;appearance:none;-webkit-appearance:none;
}
.kj-input:focus { border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,.12); }
.kj-row-2 { display:grid;grid-template-columns:1fr 1fr;gap:12px; }
/* Pola toggle */
.kj-pola-wrap { display:flex;border:1.5px solid var(--border);border-radius:8px;overflow:hidden; }
.kj-pola-btn {
    flex:1;padding:9px;text-align:center;font-size:.82rem;font-weight:600;
    cursor:pointer;border:none;background:transparent;color:var(--text-secondary);
    transition:all .2s;
}
.kj-pola-btn.active { background:var(--primary);color:white; }
/* Hari operasi */
.kj-hari-wrap { display:flex;gap:6px;flex-wrap:wrap; }
.kj-hari-btn {
    padding:7px 14px;border-radius:8px;border:1.5px solid var(--border);
    background:var(--surface);color:var(--text-secondary);
    font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s;
}
.kj-hari-btn.active { background:var(--primary);color:white;border-color:var(--primary); }
.kj-berulang-extra { display:none;margin-top:16px;padding-top:16px;border-top:1px solid var(--border); }
.kj-berulang-extra.show { display:block; }
.kj-date-row { display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px; }
.kj-btn-1bln {
    display:inline-flex;align-items:center;gap:6px;padding:7px 14px;
    background:var(--primary-light);color:var(--primary);border:1.5px solid var(--primary);
    border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;margin-bottom:14px;
}
/* Modal actions */
.kj-modal-actions { display:flex;gap:12px;margin-top:20px; }
.kj-btn-primary {
    flex:1;padding:12px;background:var(--primary);color:white;border:none;
    border-radius:8px;font-size:.9rem;font-weight:700;cursor:pointer;
    transition:all .2s;font-family:'Inter',sans-serif;
}
.kj-btn-primary:hover { background:var(--primary-dark); }
.kj-btn-primary:disabled { opacity:.6;cursor:not-allowed; }
.kj-btn-cancel {
    flex:1;padding:12px;background:var(--bg);color:var(--text-secondary);
    border:1.5px solid var(--border);border-radius:8px;font-size:.9rem;
    font-weight:600;cursor:pointer;transition:all .2s;font-family:'Inter',sans-serif;
}
.kj-btn-cancel:hover { background:var(--border-light); }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Kelola Jadwal & Tarif</div>
            <div class="page-subtitle">Atur rute, kapal, kapasitas & harga</div>
        </div>
        <button class="btn btn-primary" onclick="bukaModal()">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </button>
    </div>
</div>

{{-- TABEL JADWAL --}}
<div class="card">
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:90px;">JAM</th>
                    <th>KAPAL</th>
                    <th style="width:80px;text-align:center;">KURSI</th>
                    <th style="width:120px;">TARIF</th>
                    <th style="width:140px;text-align:right;">AKSI</th>
                </tr>
            </thead>
            <tbody>
            @forelse($templates as $t)
            <tr>
                <td>
                    <span style="font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:800;color:var(--text-primary);">
                        {{ $t->jam }}
                    </span>
                </td>
                <td>
                    <div style="font-weight:700;font-size:.9rem;margin-bottom:2px;">
                        <i class="bi bi-ship" style="color:var(--text-muted);margin-right:5px;font-size:.8rem;"></i>
                        {{ $t->kapal->nama_kapal }}
                    </div>
                    <div style="font-size:.75rem;color:{{ $t->pola === 'permanen' ? 'var(--text-muted)' : 'var(--primary)' }};">
                        @if($t->pola === 'permanen')
                            <i class="bi bi-infinity" style="margin-right:4px;"></i>Permanen · setiap hari
                        @else
                            <i class="bi bi-arrow-repeat" style="margin-right:4px;"></i>Berulang · {{ $t->hari_label }}
                        @endif
                    </div>
                </td>
                <td style="text-align:center;">
                    <span style="font-weight:700;">{{ $t->kursi }}</span>
                </td>
                <td>
                    <span style="font-family:'Poppins',sans-serif;font-weight:800;color:var(--primary);">
                        Rp {{ number_format($t->tarif, 0, ',', '.') }}
                    </span>
                </td>
                <td style="text-align:right;">
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-ghost btn-sm"
                                onclick="editJadwal('{{ $t->kapal->id }}','{{ $t->jam }}','{{ $t->kursi }}','{{ $t->tarif }}','{{ $t->kapal->nama_kapal }}','{{ $t->pola }}')">
                            Edit
                        </button>
                        <button class="btn btn-danger btn-sm"
                                onclick="hapusJadwal('{{ $t->kapal->id }}','{{ $t->jam }}','{{ $t->kapal->nama_kapal }}')">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                        <p>Belum ada jadwal. Klik "Tambah Jadwal" untuk memulai.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================================================
     MODAL TAMBAH / EDIT JADWAL
================================================ --}}
<div class="kj-modal-bg" id="kjModal" onclick="if(event.target===this)tutupModal()">
    <div class="kj-modal">
        <h3 id="modalTitle">Tambah Jadwal Baru</h3>

        <div class="kj-form-group">
            <label class="kj-label">Jam keberangkatan</label>
            <input type="time" id="fjJam" class="kj-input" value="07:00">
        </div>

        <div class="kj-form-group">
            <label class="kj-label">Nama kapal</label>
            <select id="fjKapal" class="kj-input">
                <option value="">— Pilih kapal —</option>
                @foreach($kapals as $k)
                <option value="{{ $k->id }}" data-kapasitas="{{ $k->kapasitas_penumpang }}" data-tarif="{{ $k->tarif?->harga_tiket ?? 15000 }}">
                    {{ $k->nama_kapal }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="kj-form-group">
            <label class="kj-label">Rute</label>
            <select id="fjRute" class="kj-input">
                <option value="">— Pilih rute —</option>
                @foreach($rutes as $r)
                <option value="{{ $r->id }}">
                    {{ $r->pelabuhan_asal }} → {{ $r->pelabuhan_tujuan }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="kj-row-2">
            <div class="kj-form-group">
                <label class="kj-label">Kapasitas kursi</label>
                <input type="number" id="fjKapasitas" class="kj-input" placeholder="32" min="1">
            </div>
            <div class="kj-form-group">
                <label class="kj-label">Tarif (Rp)</label>
                <input type="number" id="fjTarif" class="kj-input" placeholder="15000" min="0" step="500">
            </div>
        </div>

        <div class="kj-form-group">
            <label class="kj-label">Pola jadwal</label>
            <div class="kj-pola-wrap">
                <button type="button" class="kj-pola-btn active" id="btnPermanen" onclick="setPola('permanen')">
                    <i class="bi bi-infinity" style="margin-right:5px;"></i>Permanen
                </button>
                <button type="button" class="kj-pola-btn" id="btnBerulang" onclick="setPola('berulang')">
                    <i class="bi bi-arrow-repeat" style="margin-right:5px;"></i>Berulang (periode)
                </button>
            </div>
            <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px;" id="polaDesc">
                Jadwal berlaku setiap hari tanpa batas waktu.
            </div>
        </div>

        {{-- Extra: Berulang --}}
        <div class="kj-berulang-extra" id="berulangExtra">
            <div class="kj-date-row">
                <div>
                    <label class="kj-label">Mulai</label>
                    <input type="date" id="fjMulai" class="kj-input" value="{{ today()->format('Y-m-d') }}">
                </div>
                <div>
                    <label class="kj-label">Sampai</label>
                    <input type="date" id="fjSampai" class="kj-input" value="{{ today()->addMonth()->format('Y-m-d') }}">
                </div>
            </div>
            <button type="button" class="kj-btn-1bln" onclick="set1Bulan()">
                <i class="bi bi-calendar-range"></i> Set 1 bulan ke depan
            </button>
            <div>
                <label class="kj-label" style="margin-bottom:8px;">Hari operasi</label>
                <div class="kj-hari-wrap">
                    @foreach(['Min'=>0,'Sen'=>1,'Sel'=>2,'Rab'=>3,'Kam'=>4,'Jum'=>5,'Sab'=>6] as $nama => $val)
                    <button type="button" class="kj-hari-btn" data-hari="{{ $val }}" onclick="toggleHari(this)">
                        {{ $nama }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="kj-modal-actions">
            <button type="button" class="kj-btn-cancel" onclick="tutupModal()">Batal</button>
            <button type="button" class="kj-btn-primary" id="kjSimpanBtn" onclick="simpanJadwal()">
                Simpan Jadwal
            </button>
        </div>
    </div>
</div>

{{-- Toast notifikasi --}}
<div id="kjToast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:600;
    background:var(--surface);border-radius:var(--radius);padding:14px 20px;
    box-shadow:var(--shadow-lg);font-size:.875rem;font-weight:500;max-width:360px;
    display:flex;align-items:center;gap:10px;animation:kjFadeIn .3s ease;">
</div>

@endsection

@push('scripts')
<script>
const STORE_URL  = "{{ route('admin.kelola-jadwal.store') }}";
const HAPUS_URL  = "{{ route('admin.kelola-jadwal.hapus') }}";
const CSRF       = "{{ csrf_token() }}";

let polaSaat     = 'permanen';
let isEditMode   = false;
let editKapalId  = null;
let editJam      = null;

// ============================================================
// MODAL OPEN/CLOSE
// ============================================================
function bukaModal(mode = 'tambah') {
    isEditMode = mode === 'edit';
    document.getElementById('modalTitle').textContent = isEditMode ? 'Edit Jadwal' : 'Tambah Jadwal Baru';
    document.getElementById('kjModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function tutupModal() {
    document.getElementById('kjModal').classList.remove('open');
    document.body.style.overflow = '';
    // Reset form
    document.getElementById('fjJam').value       = '07:00';
    document.getElementById('fjKapal').value     = '';
    document.getElementById('fjKapasitas').value = '';
    document.getElementById('fjTarif').value     = '';
    document.getElementById('fjRute').value = '';
    setPola('permanen');
    document.querySelectorAll('.kj-hari-btn').forEach(b => b.classList.remove('active'));
    isEditMode = false;
    editKapalId = null;
    editJam = null;
}

// ============================================================
// EDIT JADWAL
// ============================================================
function editJadwal(kapalId, jam, kapasitas, tarif, namaKapal, pola) {
    editKapalId = kapalId;
    editJam     = jam;

    document.getElementById('fjJam').value       = jam;
    document.getElementById('fjKapal').value     = kapalId;
    document.getElementById('fjKapasitas').value = kapasitas;
    document.getElementById('fjTarif').value     = tarif;
    setPola(pola);

    bukaModal('edit');
}

// ============================================================
// POLA TOGGLE
// ============================================================
function setPola(pola) {
    polaSaat = pola;
    const extra = document.getElementById('berulangExtra');
    const desc  = document.getElementById('polaDesc');

    document.getElementById('btnPermanen').classList.toggle('active', pola === 'permanen');
    document.getElementById('btnBerulang').classList.toggle('active', pola === 'berulang');

    if (pola === 'berulang') {
        extra.classList.add('show');
        desc.textContent = 'Jadwal hanya berlaku pada rentang tanggal & hari operasi terpilih.';
    } else {
        extra.classList.remove('show');
        desc.textContent = 'Jadwal berlaku setiap hari tanpa batas waktu.';
    }
}

function set1Bulan() {
    const today = new Date();
    const next  = new Date();
    next.setMonth(next.getMonth() + 1);
    document.getElementById('fjMulai').value  = today.toISOString().split('T')[0];
    document.getElementById('fjSampai').value = next.toISOString().split('T')[0];
}

function toggleHari(btn) {
    btn.classList.toggle('active');
}

// ============================================================
// AUTO-FILL kapasitas & tarif saat pilih kapal
// ============================================================
document.getElementById('fjKapal').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt && opt.value) {
        document.getElementById('fjKapasitas').value = opt.dataset.kapasitas || '';
        document.getElementById('fjTarif').value     = opt.dataset.tarif     || '';
    }
});

// ============================================================
// SIMPAN
// ============================================================
async function simpanJadwal() {
    const jam      = document.getElementById('fjJam').value;
    const kapalId  = document.getElementById('fjKapal').value;
    const kapasitas= document.getElementById('fjKapasitas').value;
    const tarif    = document.getElementById('fjTarif').value;
    const ruteId = document.getElementById('fjRute').value;


    if (!jam || !kapalId || !kapasitas || !tarif) {
        showToast('Semua field wajib diisi termasuk rute.', 'error');
        return;
    }

    if (polaSaat === 'berulang') {
        const hariDipilih = Array.from(document.querySelectorAll('.kj-hari-btn.active'));
        if (hariDipilih.length === 0) {
            showToast('Pilih minimal satu hari operasi.', 'error');
            return;
        }
    }

    const btn = document.getElementById('kjSimpanBtn');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    const body = {
        jam, kapal_id: kapalId, rute_id:  ruteId, kapasitas, tarif, pola: polaSaat,
    };

    if (polaSaat === 'berulang') {
        body.tanggal_mulai = document.getElementById('fjMulai').value;
        body.tanggal_akhir = document.getElementById('fjSampai').value;
        body.hari_operasi  = Array.from(document.querySelectorAll('.kj-hari-btn.active')).map(b => b.dataset.hari);
    }

    try {
        const res  = await fetch(STORE_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify(body),
        });
        const json = await res.json();

        if (json.status === 'success') {
            showToast(json.message, 'success');
            tutupModal();
            setTimeout(() => location.reload(), 1500);
        } else {
            showToast(json.message || 'Terjadi kesalahan.', 'error');
        }
    } catch(e) {
        showToast('Gagal terhubung ke server.', 'error');
    }

    btn.disabled = false;
    btn.textContent = 'Simpan Jadwal';
}

// ============================================================
// HAPUS
// ============================================================
async function hapusJadwal(kapalId, jam, namaKapal) {
    if (!confirm(`Hapus semua jadwal mendatang untuk "${namaKapal}" jam ${jam}?\n\nJadwal yang sudah memiliki booking tidak akan dihapus.`)) return;

    try {
        const res  = await fetch(HAPUS_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({ kapal_id: kapalId, jam }),
        });
        const json = await res.json();
        showToast(json.message, json.status === 'success' ? 'success' : 'error');
        if (json.status === 'success') setTimeout(() => location.reload(), 1500);
    } catch(e) {
        showToast('Gagal terhubung ke server.', 'error');
    }
}

// ============================================================
// TOAST
// ============================================================
function showToast(msg, type = 'info') {
    const colors = { success: 'var(--accent)', error: 'var(--danger)', info: 'var(--primary)' };
    const icons  = { success: 'check-circle-fill', error: 'x-circle-fill', info: 'info-circle-fill' };
    const toast  = document.getElementById('kjToast');
    toast.style.borderLeft = `4px solid ${colors[type]}`;
    toast.innerHTML = `<i class="bi bi-${icons[type]}" style="color:${colors[type]};flex-shrink:0;"></i> ${msg}`;
    toast.style.display = 'flex';
    setTimeout(() => { toast.style.display = 'none'; }, 3500);
}

// ESC key
document.addEventListener('keydown', e => { if(e.key === 'Escape') tutupModal(); });
</script>
@endpush
