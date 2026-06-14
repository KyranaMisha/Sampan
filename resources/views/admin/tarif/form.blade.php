@extends('layouts.admin')
@section('title', $tarif ? 'Edit Tarif' : 'Tambah Tarif')
@section('page-title', $tarif ? 'Edit Tarif' : 'Tambah Tarif')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">{{ $tarif ? 'Edit Tarif Kapal' : 'Tambah Tarif Baru' }}</div>
            <div class="page-subtitle">{{ $tarif ? 'Perbarui harga tiket untuk armada ini' : 'Atur harga tiket untuk armada kapal' }}</div>
        </div>
        <a href="{{ route('admin.tarif.index') }}" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start;max-width:800px;">

    <div class="card">
        <div class="card-header">
            <h3><i class="bi bi-tags" style="color:var(--primary);margin-right:8px;"></i>{{ $tarif ? 'Edit Tarif' : 'Data Tarif Baru' }}</h3>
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
                  action="{{ $tarif ? route('admin.tarif.update', $tarif) : route('admin.tarif.store') }}"
                  id="tarifForm">
                @csrf
                @if($tarif) @method('PUT') @endif

                <div class="form-group">
                    <label class="form-label">Armada Kapal <span class="req">*</span></label>
                    <select name="kapal_id"
                            class="form-select {{ $errors->has('kapal_id') ? 'is-invalid' : '' }}"
                            required
                            id="selectKapal"
                            {{ $tarif ? 'disabled' : '' }}>
                        <option value="">— Pilih Kapal —</option>
                        @foreach($kapal as $k)
                        <option value="{{ $k->id }}"
                                data-kapasitas="{{ $k->kapasitas_penumpang }}"
                                {{ old('kapal_id', $tarif?->kapal_id ?? request('kapal_id')) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kapal }} (Kapasitas: {{ $k->kapasitas_penumpang }} penumpang)
                        </option>
                        @endforeach
                    </select>
                    {{-- Jika edit, kapal tidak bisa diubah (pakai hidden input) --}}
                    @if($tarif)
                        <input type="hidden" name="kapal_id" value="{{ $tarif->kapal_id }}">
                        <div style="font-size:.75rem;color:var(--text-muted);margin-top:5px;">
                            <i class="bi bi-lock-fill" style="margin-right:3px;"></i>
                            Kapal tidak dapat diubah. Hapus tarif ini jika ingin memindahkan.
                        </div>
                    @endif
                    @error('kapal_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Harga Tiket <span class="req">*</span></label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:.875rem;font-weight:600;color:var(--text-secondary);pointer-events:none;">Rp</span>
                        <input type="number"
                               name="harga_tiket"
                               class="form-control {{ $errors->has('harga_tiket') ? 'is-invalid' : '' }}"
                               placeholder="15000"
                               min="1000" step="500"
                               value="{{ old('harga_tiket', $tarif?->harga_tiket) }}"
                               style="padding-left:40px;"
                               required
                               id="inputHarga">
                    </div>
                    <div id="hargaDisplay" style="margin-top:7px;font-size:.82rem;color:var(--text-muted);"></div>
                    @error('harga_tiket')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div style="height:1px;background:var(--border);margin:8px 0 22px;"></div>

                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="bi bi-{{ $tarif ? 'check-lg' : 'plus-circle' }}"></i>
                        {{ $tarif ? 'Simpan Perubahan' : 'Tambah Tarif' }}
                    </button>
                    <a href="{{ route('admin.tarif.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>

    {{-- PREVIEW --}}
    <div class="card" id="previewCard">
        <div class="card-header">
            <h3 style="font-size:.9rem;"><i class="bi bi-calculator" style="color:var(--primary);margin-right:6px;"></i>Kalkulasi Harga</h3>
        </div>
        <div class="card-body" style="padding:16px 20px;">
            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:6px;">Per Tiket</div>
            <div id="previewHarga" style="font-family:'Poppins',sans-serif;font-size:1.8rem;font-weight:800;color:var(--primary);margin-bottom:16px;">—</div>
            <div style="height:1px;background:var(--border);margin-bottom:14px;"></div>
            <div style="display:flex;flex-direction:column;gap:8px;font-size:.82rem;">
                @foreach([2,5,10] as $n)
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:var(--text-muted);">{{ $n }} tiket</span>
                    <span id="kalk{{ $n }}" style="font-weight:700;">—</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
function formatRp(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

const inputHarga = document.getElementById('inputHarga');

function updatePreview() {
    const val = parseInt(inputHarga.value) || 0;
    if (val >= 1000) {
        document.getElementById('previewHarga').textContent  = formatRp(val);
        document.getElementById('hargaDisplay').textContent  = '≈ ' + formatRp(val) + ' per tiket';
        [2, 5, 10].forEach(n => {
            document.getElementById('kalk' + n).textContent = formatRp(val * n);
        });
    } else {
        document.getElementById('previewHarga').textContent = '—';
        document.getElementById('hargaDisplay').textContent = '';
        [2, 5, 10].forEach(n => {
            document.getElementById('kalk' + n).textContent = '—';
        });
    }
}

inputHarga.addEventListener('input', updatePreview);
updatePreview();

document.getElementById('tarifForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menyimpan...';
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endpush
