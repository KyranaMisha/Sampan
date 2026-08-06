@extends('layouts.admin')
@section('title', 'Kelola Kapal')
@section('page-title', 'Kelola Kapal')

@push('styles')
<style>
.km-modal-bg {
    display:none;position:fixed;inset:0;z-index:500;
    background:rgba(15,23,42,.5);backdrop-filter:blur(4px);
    align-items:center;justify-content:center;
}
.km-modal-bg.open { display:flex; }
.km-modal {
    background:var(--surface);border-radius:var(--radius-xl);
    padding:28px 32px;max-width:440px;width:90%;
    box-shadow:var(--shadow-lg);animation:kmFadeIn .25s ease;
}
@keyframes kmFadeIn {
    from{opacity:0;transform:scale(.95) translateY(8px)}
    to{opacity:1;transform:scale(1) translateY(0)}
}
.km-modal h3 { font-size:1.1rem;font-weight:700;margin-bottom:20px; }
.km-form-group { margin-bottom:16px; }
.km-label { display:block;font-size:.8rem;font-weight:600;color:var(--text-secondary);margin-bottom:6px; }
.km-input {
    width:100%;padding:10px 14px;border:1.5px solid var(--border);
    border-radius:8px;font-family:'Inter',sans-serif;font-size:.875rem;
    color:var(--text-primary);background:var(--surface);outline:none;
    transition:all .2s;
}
.km-input:focus { border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,.12); }
.km-input.error { border-color:var(--danger); }
.km-error { font-size:.75rem;color:var(--danger);margin-top:4px;display:none; }
.km-modal-actions { display:flex;gap:12px;margin-top:24px; }
.km-btn-primary {
    flex:1;padding:12px;background:var(--primary);color:white;border:none;
    border-radius:8px;font-size:.9rem;font-weight:700;cursor:pointer;
    transition:all .2s;font-family:'Inter',sans-serif;
}
.km-btn-primary:hover { background:var(--primary-dark); }
.km-btn-primary:disabled { opacity:.6;cursor:not-allowed; }
.km-btn-cancel {
    flex:1;padding:12px;background:var(--bg);color:var(--text-secondary);
    border:1.5px solid var(--border);border-radius:8px;font-size:.9rem;
    font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;
}
.km-btn-cancel:hover { background:var(--border-light); }

/* Konfirmasi hapus */
.km-confirm-bg {
    display:none;position:fixed;inset:0;z-index:600;
    background:rgba(15,23,42,.55);backdrop-filter:blur(4px);
    align-items:center;justify-content:center;
}
.km-confirm-bg.open { display:flex; }
.km-confirm {
    background:var(--surface);border-radius:var(--radius-xl);
    padding:28px;max-width:380px;width:90%;
    box-shadow:var(--shadow-lg);text-align:center;
    animation:kmFadeIn .2s ease;
}
.km-confirm-icon {
    width:56px;height:56px;border-radius:50%;
    background:var(--danger-light);color:var(--danger);
    display:flex;align-items:center;justify-content:center;
    font-size:1.4rem;margin:0 auto 16px;
}
.km-confirm h4 { font-size:1rem;font-weight:700;margin-bottom:8px; }
.km-confirm p { font-size:.875rem;color:var(--text-secondary);margin-bottom:20px; }
.km-confirm-actions { display:flex;gap:10px; }
.km-btn-hapus {
    flex:1;padding:11px;background:var(--danger);color:white;border:none;
    border-radius:8px;font-size:.875rem;font-weight:700;cursor:pointer;
    font-family:'Inter',sans-serif;transition:all .2s;
}
.km-btn-hapus:hover { background:#DC2626; }
.km-btn-hapus:disabled { opacity:.6;cursor:not-allowed; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Kelola Kapal</div>
            <div class="page-subtitle">Tambah, edit, dan hapus data armada kapal</div>
        </div>
        <button class="btn btn-primary" onclick="bukaModalTambah()">
            <i class="bi bi-plus-circle"></i> Tambah Kapal
        </button>
    </div>
</div>

{{-- TABEL KAPAL --}}
<div class="card">
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>NAMA KAPAL</th>
                    <th style="text-align:center;width:140px;">KAPASITAS</th>
                    <th style="text-align:center;width:140px;">JADWAL AKTIF</th>
                    <th style="text-align:right;width:160px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kapals as $k)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:10px;
                                    background:var(--primary-light);color:var(--primary);
                                    display:flex;align-items:center;justify-content:center;
                                    font-size:1rem;flex-shrink:0;">
                            <i class="bi bi-ship"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:.9rem;">{{ $k->nama_kapal }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);"></div>
                        </div>
                    </div>
                </td>
                <td style="text-align:center;">
                    <span style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.1rem;">
                        {{ $k->kapasitas_penumpang }}
                    </span>
                    <span style="font-size:.75rem;color:var(--text-muted);display:block;">penumpang</span>
                </td>
                <td style="text-align:center;">
                    @php
                        $jadwalAktif = $k->jadwal()->where('tanggal', '>=', today())->count();
                    @endphp
                    @if($jadwalAktif > 0)
                        <span class="badge badge-success">{{ $jadwalAktif }} jadwal</span>
                    @else
                        <span class="badge badge-neutral">Tidak ada</span>
                    @endif
                </td>
                <td style="text-align:right;">
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-ghost btn-sm"
                                onclick="bukaModalEdit({{ $k->id }}, '{{ addslashes($k->nama_kapal) }}', {{ $k->kapasitas_penumpang }})">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                        <button class="btn btn-danger btn-sm"
                                onclick="bukaKonfirmasiHapus({{ $k->id }}, '{{ addslashes($k->nama_kapal) }}')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-ship"></i></div>
                        <p>Belum ada kapal. Klik "Tambah Kapal" untuk memulai.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH / EDIT --}}
<div class="km-modal-bg" id="kmModal" onclick="if(event.target===this) tutupModal()">
    <div class="km-modal">
        <h3 id="kmModalTitle">Tambah Kapal Baru</h3>

        <div class="km-form-group">
            <label class="km-label">Nama Kapal <span style="color:var(--danger);">*</span></label>
            <input type="text" id="kmNama" class="km-input"
                   placeholder="Contoh: KM Kampung Laut 1" maxlength="100">
            <div class="km-error" id="kmNamaErr"></div>
        </div>

        <div class="km-form-group">
            <label class="km-label">Kapasitas Penumpang <span style="color:var(--danger);">*</span></label>
            <input type="number" id="kmKapasitas" class="km-input"
                   placeholder="Contoh: 32" min="1" max="500">
            <div class="km-error" id="kmKapasitasErr"></div>
            <div style="font-size:.72rem;color:var(--text-muted);margin-top:4px;">
                Maksimal 500 penumpang per kapal.
            </div>
        </div>

        <div class="km-modal-actions">
            <button type="button" class="km-btn-cancel" onclick="tutupModal()">Batal</button>
            <button type="button" class="km-btn-primary" id="kmSimpanBtn" onclick="simpanKapal()">
                <i class="bi bi-check-circle"></i> Simpan
            </button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI HAPUS --}}
<div class="km-confirm-bg" id="kmConfirm" onclick="if(event.target===this) tutupKonfirmasi()">
    <div class="km-confirm">
        <div class="km-confirm-icon">
            <i class="bi bi-trash-fill"></i>
        </div>
        <h4>Hapus Kapal?</h4>
        <p id="kmConfirmMsg">Kapal ini akan dihapus permanen beserta semua jadwal mendatang yang tidak memiliki booking.</p>
        <div class="km-confirm-actions">
            <button type="button" class="km-btn-cancel" onclick="tutupKonfirmasi()" style="flex:1;">
                Batal
            </button>
            <button type="button" class="km-btn-hapus" id="kmHapusBtn" onclick="hapusKapal()">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div id="kmToast" style="display:none;position:fixed;bottom:24px;right:24px;z-index:700;
    background:var(--surface);border-radius:var(--radius);padding:14px 20px;
    box-shadow:var(--shadow-lg);font-size:.875rem;font-weight:500;max-width:360px;
    align-items:center;gap:10px;animation:kmFadeIn .3s ease;">
</div>

@endsection

@push('scripts')
<script>
const CSRF       = '{{ csrf_token() }}';
const STORE_URL  = '{{ route("admin.kapal.store") }}';
const BASE_URL   = '/admin/kapal';

let modeEdit     = false;
let editId       = null;
let hapusId      = null;

// ============================================================
// MODAL TAMBAH
// ============================================================
function bukaModalTambah() {
    modeEdit = false;
    editId   = null;
    document.getElementById('kmModalTitle').textContent = 'Tambah Kapal Baru';
    document.getElementById('kmNama').value      = '';
    document.getElementById('kmKapasitas').value = '';
    clearErrors();
    document.getElementById('kmModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('kmNama').focus(), 100);
}

// ============================================================
// MODAL EDIT
// ============================================================
function bukaModalEdit(id, nama, kapasitas) {
    modeEdit = true;
    editId   = id;
    document.getElementById('kmModalTitle').textContent = 'Edit Kapal';
    document.getElementById('kmNama').value      = nama;
    document.getElementById('kmKapasitas').value = kapasitas;
    clearErrors();
    document.getElementById('kmModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('kmNama').focus(), 100);
}

function tutupModal() {
    document.getElementById('kmModal').classList.remove('open');
    document.body.style.overflow = '';
}

function clearErrors() {
    document.getElementById('kmNamaErr').style.display      = 'none';
    document.getElementById('kmKapasitasErr').style.display = 'none';
    document.getElementById('kmNama').classList.remove('error');
    document.getElementById('kmKapasitas').classList.remove('error');
}

// ============================================================
// SIMPAN (TAMBAH / EDIT)
// ============================================================
async function simpanKapal() {
    clearErrors();

    const nama      = document.getElementById('kmNama').value.trim();
    const kapasitas = document.getElementById('kmKapasitas').value;
    let valid = true;

    if (!nama) {
        document.getElementById('kmNamaErr').textContent = 'Nama kapal wajib diisi.';
        document.getElementById('kmNamaErr').style.display = 'block';
        document.getElementById('kmNama').classList.add('error');
        valid = false;
    }

    if (!kapasitas || kapasitas < 1) {
        document.getElementById('kmKapasitasErr').textContent = 'Kapasitas wajib diisi (min. 1).';
        document.getElementById('kmKapasitasErr').style.display = 'block';
        document.getElementById('kmKapasitas').classList.add('error');
        valid = false;
    }

    if (!valid) return;

    const btn = document.getElementById('kmSimpanBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menyimpan...';

    try {
        const url    = modeEdit ? BASE_URL + '/' + editId : STORE_URL;
        const method = modeEdit ? 'PUT' : 'POST';

        const res  = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept':       'application/json',
            },
            body: JSON.stringify({ nama_kapal: nama, kapasitas_penumpang: kapasitas })
        });

        const data = await res.json();

        if (data.status === 'success') {
            tutupModal();
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast(data.message || 'Gagal menyimpan.', 'error');
        }
    } catch(e) {
        showToast('Gagal terhubung ke server.', 'error');
    }

    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-check-circle"></i> Simpan';
}

// ============================================================
// HAPUS
// ============================================================
function bukaKonfirmasiHapus(id, nama) {
    hapusId = id;
    document.getElementById('kmConfirmMsg').textContent =
        'Kapal "' + nama + '" akan dihapus permanen beserta jadwal mendatang yang tidak memiliki booking.';
    document.getElementById('kmConfirm').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function tutupKonfirmasi() {
    document.getElementById('kmConfirm').classList.remove('open');
    document.body.style.overflow = '';
    hapusId = null;
}

async function hapusKapal() {
    if (!hapusId) return;

    const btn = document.getElementById('kmHapusBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menghapus...';

    try {
        const res  = await fetch(BASE_URL + '/' + hapusId, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept':       'application/json',
            }
        });

        const data = await res.json();

        if (data.status === 'success') {
            tutupKonfirmasi();
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast(data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash"></i> Hapus';
        }
    } catch(e) {
        showToast('Gagal terhubung ke server.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-trash"></i> Hapus';
    }
}

// ============================================================
// TOAST
// ============================================================
function showToast(msg, type = 'info') {
    const colors = { success: 'var(--accent)', error: 'var(--danger)', info: 'var(--primary)' };
    const icons  = { success: 'check-circle-fill', error: 'x-circle-fill', info: 'info-circle-fill' };
    const toast  = document.getElementById('kmToast');
    toast.style.borderLeft = '4px solid ' + colors[type];
    toast.innerHTML = '<i class="bi bi-' + icons[type] + '" style="color:' + colors[type] + ';flex-shrink:0;"></i> ' + msg;
    toast.style.display = 'flex';
    setTimeout(() => { toast.style.display = 'none'; }, 3500);
}

// ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        tutupModal();
        tutupKonfirmasi();
    }
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endpush
