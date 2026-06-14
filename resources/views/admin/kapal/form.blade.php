@extends('layouts.admin')
@section('title', $kapal ? 'Edit Kapal' : 'Tambah Kapal')
@section('page-title', $kapal ? 'Edit Kapal' : 'Tambah Kapal')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">{{ $kapal ? 'Edit Kapal' : 'Tambah Kapal Baru' }}</div>
            <div class="page-subtitle">{{ $kapal ? 'Perbarui informasi armada kapal' : 'Daftarkan armada baru ke sistem' }}</div>
        </div>
        <a href="{{ route('admin.kapal.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;max-width:900px;">

    <div class="card">
        <div class="card-header">
            <h3>
                <i class="bi bi-ship" style="color:var(--primary);margin-right:8px;"></i>
                {{ $kapal ? 'Edit Data Kapal' : 'Data Kapal Baru' }}
            </h3>
        </div>
        <div class="card-body">

            @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <div>
                    <div style="font-weight:600;margin-bottom:6px;">Mohon perbaiki kesalahan berikut:</div>
                    <ul style="padding-left:16px;margin:0;">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form method="POST"
                  action="{{ $kapal ? route('admin.kapal.update', $kapal) : route('admin.kapal.store') }}"
                  id="kapalForm">
                @csrf
                @if($kapal) @method('PUT') @endif

                <div class="form-group">
                    <label class="form-label">Nama Kapal <span class="req">*</span></label>
                    <input type="text"
                           name="nama_kapal"
                           class="form-control {{ $errors->has('nama_kapal') ? 'is-invalid' : '' }}"
                           placeholder="Contoh: KM Sleko Jaya"
                           value="{{ old('nama_kapal', $kapal?->nama_kapal) }}"
                           required autofocus>
                    @error('nama_kapal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kapasitas Penumpang <span class="req">*</span></label>
                    <div style="position:relative;">
                        <input type="number"
                               name="kapasitas_penumpang"
                               class="form-control {{ $errors->has('kapasitas_penumpang') ? 'is-invalid' : '' }}"
                               placeholder="50" min="1" max="1000"
                               value="{{ old('kapasitas_penumpang', $kapal?->kapasitas_penumpang) }}"
                               required>
                        <span style="position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:.75rem;color:var(--text-muted);pointer-events:none;">orang</span>
                    </div>
                    @error('kapasitas_penumpang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="height:1px;background:var(--border);margin:8px 0 22px;"></div>

                {{-- Tombol aksi — TIDAK ada onclick ke modal, tidak ada konfirmasi hapus --}}
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="bi bi-{{ $kapal ? 'check-lg' : 'plus-circle' }}"></i>
                        {{ $kapal ? 'Simpan Perubahan' : 'Tambah Kapal' }}
                    </button>
                    {{-- Tombol batal adalah link biasa, BUKAN button type submit --}}
                    <a href="{{ route('admin.kapal.index') }}" class="btn btn-ghost">
                        <i class="bi bi-x"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header">
                <h3 style="font-size:.9rem;"><i class="bi bi-info-circle" style="color:var(--primary);margin-right:6px;"></i>Panduan</h3>
            </div>
            <div class="card-body" style="padding:16px 20px;">
                <ul style="padding-left:18px;margin:0;font-size:.82rem;color:var(--text-secondary);line-height:2.1;">
                    <li>Nama kapal harus unik dan mudah dikenali</li>
                    <li>Kapasitas adalah jumlah maksimal penumpang</li>
                    <li>Tarif kapal diatur di menu <strong>Tarif</strong></li>
                    <li>Jadwal baru otomatis menggunakan kapasitas ini</li>
                </ul>
            </div>
        </div>

        @if($kapal)
        <div class="card">
            <div class="card-header">
                <h3 style="font-size:.9rem;"><i class="bi bi-bar-chart" style="color:var(--primary);margin-right:6px;"></i>Statistik</h3>
            </div>
            <div class="card-body" style="padding:16px 20px;">
                <div style="display:flex;flex-direction:column;gap:12px;font-size:.85rem;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Total Jadwal</span>
                        <strong>{{ $kapal->jadwal()->count() }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Jadwal Aktif</span>
                        <strong>{{ $kapal->jadwal()->where('tanggal', '>=', today())->count() }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Tarif Saat Ini</span>
                        <strong style="color:var(--primary);">
                            {{ $kapal->tarif ? 'Rp '.number_format($kapal->tarif->harga_tiket,0,',','.') : 'Belum diatur' }}
                        </strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Dibuat</span>
                        <strong>{{ $kapal->created_at->format('d M Y') }}</strong>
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
    // Anti double submit — HANYA di form ini, tidak ada fungsi modal lain
    document.getElementById('kapalForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menyimpan...';
    });
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endpush
