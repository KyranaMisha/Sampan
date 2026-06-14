@extends('layouts.admin')
@section('title', 'Data Booking')
@section('page-title', 'Data Booking')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Data Booking</div>
            <div class="page-subtitle">Kelola semua pemesanan tiket dan status pembayaran</div>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="filter-bar">
    <form method="GET">
        <div class="filter-field">
            <label>Cari</label>
            <input type="text" name="search" class="form-control"
                   placeholder="Kode booking, nama, atau HP..."
                   value="{{ request('search') }}">
        </div>
        <div class="filter-field" style="max-width:170px;">
            <label>Tanggal Booking</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        <div class="filter-field" style="max-width:170px;">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Menunggu</option>
                <option value="sudah_bayar" {{ request('status') === 'sudah_bayar' ? 'selected' : '' }}>Lunas</option>
                <option value="dibatalkan"  {{ request('status') === 'dibatalkan'  ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.booking.index') }}" class="btn btn-ghost btn-sm">Reset</a>
        </div>
    </form>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-ticket-perforated" style="color:var(--primary);margin-right:8px;"></i>Daftar Booking</h3>
        <span style="font-size:.8rem;color:var(--text-muted);">{{ $bookings->total() }} transaksi ditemukan</span>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Penumpang</th>
                    <th>Jadwal</th>
                    <th style="text-align:center;">Tiket</th>
                    <th>Total</th>
                    <th>Tgl Booking</th>
                    <th>Status</th>
                    <th style="width:130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $b)
            <tr>
                <td>
                    <code style="font-family:'Courier New',monospace;background:var(--bg);border:1px solid var(--border);padding:2px 8px;border-radius:6px;font-size:.8rem;color:var(--primary-dark);">
                        {{ $b->kode_booking }}
                    </code>
                </td>
                <td>
                    <div style="font-weight:600;font-size:.875rem;">{{ $b->nama_penumpang }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $b->no_hp }}</div>
                </td>
                <td>
                    <div style="font-size:.82rem;font-weight:600;">
                        {{ $b->jadwal->tanggal->format('d/m/Y') }}
                        &middot;
                        {{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }}
                    </div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $b->jadwal->kapal->nama_kapal }}</div>
                </td>
                <td style="text-align:center;font-weight:700;">{{ $b->jumlah_tiket }}</td>
                <td style="font-weight:700;color:var(--primary);">Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                <td style="font-size:.82rem;color:var(--text-secondary);">{{ $b->tanggal_booking->format('d/m/Y') }}</td>
                <td>
                    @if($b->status_pembayaran === 'sudah_bayar')
                        <span class="badge badge-success">
                            <i class="bi bi-check-circle-fill"></i> Lunas
                        </span>
                    @elseif($b->status_pembayaran === 'dibatalkan')
                        <span class="badge badge-danger">
                            <i class="bi bi-x-circle-fill"></i> Dibatalkan
                        </span>
                    @else
                        <span class="badge badge-warning">
                            <i class="bi bi-clock-fill"></i> Menunggu
                        </span>
                    @endif
                </td>
                <td>
                    {{-- Tombol Ubah Status --}}
                    <button type="button"
                            onclick="showStatusModal(
                                {{ $b->id }},
                                '{{ $b->kode_booking }}',
                                '{{ $b->nama_penumpang }}',
                                '{{ $b->status_pembayaran }}'
                            )"
                            class="btn btn-ghost btn-sm">
                        <i class="bi bi-arrow-repeat"></i> Ubah Status
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                        <p>Tidak ada data booking ditemukan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span style="font-size:.82rem;color:var(--text-muted);">
            Menampilkan {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }} booking
        </span>
        {{ $bookings->links() }}
    </div>
    @endif
</div>

{{-- =====================================================
     MODAL UBAH STATUS PEMBAYARAN
====================================================== --}}
<div id="statusModal" style="display:none;">
    <div style="position:fixed;inset:0;z-index:500;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.5);backdrop-filter:blur(4px);">
        <div style="background:var(--surface);border-radius:var(--radius-xl);padding:28px;max-width:420px;width:90%;box-shadow:var(--shadow-lg);animation:modalIn .25s ease;">

            {{-- Header --}}
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;">
                <div>
                    <h3 style="font-size:1.05rem;margin-bottom:4px;">Ubah Status Pembayaran</h3>
                    <p id="statusModalDesc" style="font-size:.82rem;color:var(--text-muted);"></p>
                </div>
                <button onclick="closeStatusModal()"
                        style="border:none;background:none;cursor:pointer;padding:4px;color:var(--text-muted);font-size:1.2rem;line-height:1;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- Info booking --}}
            <div style="background:var(--bg);border-radius:var(--radius);padding:14px 16px;margin-bottom:20px;font-size:.85rem;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span style="color:var(--text-muted);">Kode Booking</span>
                    <code id="statusKode" style="font-weight:700;color:var(--primary-dark);"></code>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Penumpang</span>
                    <strong id="statusNama"></strong>
                </div>
            </div>

            {{-- Pilihan status --}}
            <form id="statusForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group" style="margin-bottom:20px;">
                    <label class="form-label">Pilih Status Baru</label>
                    <div style="display:flex;flex-direction:column;gap:10px;">

                        {{-- Opsi: Lunas --}}
                        <label id="opt-sudah_bayar" style="display:flex;align-items:center;gap:12px;padding:12px 16px;border:1.5px solid var(--border);border-radius:var(--radius-sm);cursor:pointer;transition:all .2s;"
                               onmouseover="this.style.borderColor='var(--accent)'"
                               onmouseout="if(!document.getElementById('radio-sudah_bayar').checked) this.style.borderColor='var(--border)'">
                            <input type="radio" name="status_pembayaran" value="sudah_bayar" id="radio-sudah_bayar"
                                   style="accent-color:var(--accent);width:16px;height:16px;flex-shrink:0;"
                                   onchange="updateStatusOption()">
                            <div>
                                <div style="font-weight:600;font-size:.875rem;color:#15803D;">
                                    <i class="bi bi-check-circle-fill" style="margin-right:5px;color:var(--accent);"></i>
                                    Lunas
                                </div>
                                <div style="font-size:.75rem;color:var(--text-muted);">Pembayaran sudah diterima di pelabuhan</div>
                            </div>
                        </label>

                        {{-- Opsi: Menunggu --}}
                        <label id="opt-belum_bayar" style="display:flex;align-items:center;gap:12px;padding:12px 16px;border:1.5px solid var(--border);border-radius:var(--radius-sm);cursor:pointer;transition:all .2s;"
                               onmouseover="this.style.borderColor='var(--warning)'"
                               onmouseout="if(!document.getElementById('radio-belum_bayar').checked) this.style.borderColor='var(--border)'">
                            <input type="radio" name="status_pembayaran" value="belum_bayar" id="radio-belum_bayar"
                                   style="accent-color:var(--warning);width:16px;height:16px;flex-shrink:0;"
                                   onchange="updateStatusOption()">
                            <div>
                                <div style="font-weight:600;font-size:.875rem;color:#92400E;">
                                    <i class="bi bi-clock-fill" style="margin-right:5px;color:var(--warning);"></i>
                                    Menunggu Pembayaran
                                </div>
                                <div style="font-size:.75rem;color:var(--text-muted);">Belum melakukan pembayaran</div>
                            </div>
                        </label>

                        {{-- Opsi: Dibatalkan --}}
                        <label id="opt-dibatalkan" style="display:flex;align-items:center;gap:12px;padding:12px 16px;border:1.5px solid var(--border);border-radius:var(--radius-sm);cursor:pointer;transition:all .2s;"
                               onmouseover="this.style.borderColor='var(--danger)'"
                               onmouseout="if(!document.getElementById('radio-dibatalkan').checked) this.style.borderColor='var(--border)'">
                            <input type="radio" name="status_pembayaran" value="dibatalkan" id="radio-dibatalkan"
                                   style="accent-color:var(--danger);width:16px;height:16px;flex-shrink:0;"
                                   onchange="updateStatusOption()">
                            <div>
                                <div style="font-weight:600;font-size:.875rem;color:#991B1B;">
                                    <i class="bi bi-x-circle-fill" style="margin-right:5px;color:var(--danger);"></i>
                                    Dibatalkan
                                </div>
                                <div style="font-size:.75rem;color:var(--text-muted);">Booking dibatalkan, kursi dikembalikan</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div style="display:flex;gap:10px;">
                    <button type="button" onclick="closeStatusModal()" class="btn btn-ghost" style="flex:1;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" style="flex:1;" id="statusSubmitBtn">
                        <i class="bi bi-check-lg"></i> Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function showStatusModal(bookingId, kode, nama, statusSaatIni) {
        // Set info
        document.getElementById('statusModalDesc').textContent = 'Memperbarui status untuk booking di bawah ini.';
        document.getElementById('statusKode').textContent = kode;
        document.getElementById('statusNama').textContent = nama;

        // Set action form ke route yang benar
        document.getElementById('statusForm').action = '/admin/booking/' + bookingId + '/status';

        // Pilih radio sesuai status saat ini
        const radioEl = document.getElementById('radio-' + statusSaatIni);
        if (radioEl) {
            radioEl.checked = true;
            updateStatusOption();
        }

        document.getElementById('statusModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeStatusModal() {
        document.getElementById('statusModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    function updateStatusOption() {
        // Update visual border sesuai radio yang dipilih
        const opts = ['sudah_bayar', 'belum_bayar', 'dibatalkan'];
        const colors = {
            'sudah_bayar': 'var(--accent)',
            'belum_bayar': 'var(--warning)',
            'dibatalkan' : 'var(--danger)'
        };
        opts.forEach(function(val) {
            const el = document.getElementById('opt-' + val);
            const radio = document.getElementById('radio-' + val);
            if (radio && radio.checked) {
                el.style.borderColor = colors[val];
                el.style.background  = 'var(--bg)';
            } else {
                el.style.borderColor = 'var(--border)';
                el.style.background  = 'var(--surface)';
            }
        });
    }

    // Anti double submit
    document.getElementById('statusForm').addEventListener('submit', function() {
        const btn = document.getElementById('statusSubmitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span style="width:14px;height:14px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Menyimpan...';
    });

    // Close dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeStatusModal();
    });
</script>
<style>
    @keyframes modalIn { from { opacity:0; transform:scale(.94) translateY(8px); } to { opacity:1; transform:scale(1) translateY(0); } }
    @keyframes spin { to { transform:rotate(360deg); } }
</style>
@endpush
