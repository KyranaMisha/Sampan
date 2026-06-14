@extends('layouts.admin')
@section('title', 'Manajemen Kapal')
@section('page-title', 'Kapal')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Manajemen Kapal</div>
            <div class="page-subtitle">Daftar armada kapal yang terdaftar dalam sistem</div>
        </div>
        <a href="{{ route('admin.kapal.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kapal
        </a>
    </div>
</div>

{{-- SUMMARY --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 20px;display:flex;align-items:center;gap:14px;">
        <div style="width:44px;height:44px;border-radius:var(--radius);background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
            <i class="bi bi-ship"></i>
        </div>
        <div>
            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:2px;">Total Armada</div>
            <div style="font-family:'Poppins',sans-serif;font-size:1.6rem;font-weight:800;line-height:1;">{{ $kapal->total() }}</div>
        </div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 20px;display:flex;align-items:center;gap:14px;">
        <div style="width:44px;height:44px;border-radius:var(--radius);background:var(--accent-light);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
            <i class="bi bi-people"></i>
        </div>
        <div>
            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:2px;">Total Kapasitas</div>
            <div style="font-family:'Poppins',sans-serif;font-size:1.6rem;font-weight:800;line-height:1;">{{ $kapal->sum('kapasitas_penumpang') }}</div>
        </div>
    </div>
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 20px;display:flex;align-items:center;gap:14px;">
        <div style="width:44px;height:44px;border-radius:var(--radius);background:#F3E8FF;color:#7C3AED;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;">
            <i class="bi bi-calendar3"></i>
        </div>
        <div>
            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:2px;">Total Jadwal</div>
            <div style="font-family:'Poppins',sans-serif;font-size:1.6rem;font-weight:800;line-height:1;">{{ $kapal->sum('jadwal_count') }}</div>
        </div>
    </div>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-ship" style="color:var(--primary);margin-right:8px;"></i>Daftar Kapal</h3>
        <span style="font-size:.8rem;color:var(--text-muted);">{{ $kapal->total() }} armada terdaftar</span>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:48px;">#</th>
                    <th>Nama Kapal</th>
                    <th>Kapasitas</th>
                    <th>Tarif</th>
                    <th>Jadwal</th>
                    <th style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kapal as $k)
            <tr>
                <td style="color:var(--text-muted);font-size:.8rem;">{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:38px;height:38px;border-radius:var(--radius-sm);background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:.95rem;flex-shrink:0;">
                            <i class="bi bi-ship"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.9rem;">{{ $k->nama_kapal }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);">ID #{{ $k->id }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-weight:700;font-size:.9rem;">{{ $k->kapasitas_penumpang }}</span>
                    <span style="font-size:.75rem;color:var(--text-muted);margin-left:4px;">penumpang</span>
                </td>
                <td>
                    @if($k->tarif)
                        <span style="font-family:'Poppins',sans-serif;font-weight:700;color:var(--primary);">
                            Rp {{ number_format($k->tarif->harga_tiket, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="badge badge-danger">Belum ada tarif</span>
                    @endif
                </td>
                <td>
                    @if($k->jadwal_count > 0)
                        <span class="badge badge-success">{{ $k->jadwal_count }} jadwal</span>
                    @else
                        <span class="badge badge-neutral">Belum ada jadwal</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.kapal.edit', $k) }}"
                           style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--warning);transition:all .2s;font-size:.9rem;"
                           onmouseover="this.style.background='var(--warning-light)';this.style.borderColor='var(--warning)'"
                           onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                           title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        {{-- Tombol hapus: panggil fungsi dengan passing data eksplisit --}}
                        <button type="button"
                                onclick="showDeleteModal('{{ $k->nama_kapal }}', {{ $k->id }})"
                                style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--danger);transition:all .2s;font-size:.9rem;cursor:pointer;"
                                onmouseover="this.style.background='var(--danger-light)';this.style.borderColor='var(--danger)'"
                                onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                                title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        {{-- Form hapus tersembunyi, disubmit via JS --}}
                        <form id="deleteForm-{{ $k->id }}"
                              method="POST"
                              action="{{ route('admin.kapal.destroy', $k) }}"
                              style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-ship"></i></div>
                        <p style="font-size:.95rem;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum ada kapal terdaftar</p>
                        <p>Klik "Tambah Kapal" untuk mendaftarkan armada baru.</p>
                        <a href="{{ route('admin.kapal.create') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex;">
                            <i class="bi bi-plus-circle"></i> Tambah Kapal
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($kapal->hasPages())
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span style="font-size:.82rem;color:var(--text-muted);">
            Menampilkan {{ $kapal->firstItem() }}–{{ $kapal->lastItem() }} dari {{ $kapal->total() }} kapal
        </span>
        {{ $kapal->links() }}
    </div>
    @endif
</div>

{{-- =====================================================
     MODAL HAPUS — awalnya HIDDEN, ditampilkan via JS
     PERBAIKAN BUG: tidak pakai display:none + display:flex
     dalam satu style attribute
====================================================== --}}
<div id="deleteModal"
     style="display:none;"
     onclick="if(event.target===this) closeDeleteModal()"
     aria-modal="true" role="dialog">
    <div style="position:fixed;inset:0;z-index:500;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);">
        <div style="background:var(--surface);border-radius:var(--radius-xl);padding:28px;max-width:400px;width:90%;box-shadow:var(--shadow-lg);animation:modalIn .25s ease;">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--danger-light);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:18px;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h3 style="font-size:1.1rem;margin-bottom:8px;">Hapus Kapal?</h3>
            <p id="deleteModalMsg" style="font-size:.875rem;color:var(--text-secondary);margin-bottom:8px;line-height:1.6;"></p>
            <p style="font-size:.8rem;color:var(--danger);background:var(--danger-light);padding:10px 14px;border-radius:8px;margin-bottom:24px;">
                <i class="bi bi-exclamation-circle" style="margin-right:5px;"></i>
                Semua jadwal terkait kapal ini juga akan ikut terhapus.
            </p>
            <div style="display:flex;gap:10px;">
                <button onclick="closeDeleteModal()" class="btn btn-ghost" style="flex:1;">
                    <i class="bi bi-x"></i> Batal
                </button>
                <button id="deleteConfirmBtn" class="btn btn-danger" style="flex:1;">
                    <i class="bi bi-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ============================================================
    // MODAL HAPUS — state disimpan di variabel, bukan global event
    // ============================================================
    let targetDeleteFormId = null;

    function showDeleteModal(namaKapal, kapalId) {
        // Set pesan
        document.getElementById('deleteModalMsg').textContent =
            'Kapal "' + namaKapal + '" akan dihapus secara permanen dari sistem.';

        // Simpan id form yang akan disubmit
        targetDeleteFormId = 'deleteForm-' + kapalId;

        // Tampilkan modal — gunakan block bukan flex langsung di style
        document.getElementById('deleteModal').style.display = 'block';

        // Prevent scroll body
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
        document.body.style.overflow = '';
        targetDeleteFormId = null;
    }

    document.getElementById('deleteConfirmBtn').addEventListener('click', function () {
        if (targetDeleteFormId) {
            const form = document.getElementById(targetDeleteFormId);
            if (form) {
                // Disable tombol agar tidak double submit
                this.disabled = true;
                this.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menghapus...';
                form.submit();
            }
        }
    });

    // Tutup modal dengan ESC
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>
<style>
    @keyframes modalIn {
        from { opacity: 0; transform: scale(.94) translateY(8px); }
        to   { opacity: 1; transform: scale(1)  translateY(0);    }
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
