@extends('layouts.admin')
@section('title', 'Manajemen Jadwal')
@section('page-title', 'Jadwal')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Manajemen Jadwal</div>
            <div class="page-subtitle">Kelola jadwal keberangkatan kapal penyeberangan</div>
        </div>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>
</div>

{{-- FILTER --}}
<div class="filter-bar">
    <form method="GET">
        <div class="filter-field">
            <label>Filter Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Filter
            </button>
            @if(request('tanggal'))
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-x"></i> Reset
            </a>
            @endif
        </div>
    </form>
</div>

{{-- TABEL --}}
<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-calendar3" style="color:var(--primary);margin-right:8px;"></i>Daftar Jadwal</h3>
        <div style="display:flex;align-items:center;gap:10px;">
            @if(request('tanggal'))
            <span class="badge badge-primary">
                <i class="bi bi-calendar-event"></i>
                {{ \Carbon\Carbon::parse(request('tanggal'))->translatedFormat('d M Y') }}
            </span>
            @endif
            <span style="font-size:.8rem;color:var(--text-muted);">{{ $jadwal->total() }} jadwal</span>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Rute</th>
                    <th>Kapal</th>
                    <th>Kursi</th>
                    <th>Status</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($jadwal as $j)
            <tr>
                <td>
                    <div style="font-weight:600;font-size:.875rem;">{{ $j->tanggal->translatedFormat('d M Y') }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted);">{{ $j->tanggal->translatedFormat('l') }}</div>
                </td>
                <td>
                    <span style="font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:700;color:var(--primary);">
                        {{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}
                    </span>
                    <span style="font-size:.72rem;color:var(--text-muted);margin-left:3px;">WIB</span>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:6px;font-size:.85rem;">
                        <span style="font-weight:600;">{{ $j->rute->pelabuhan_asal }}</span>
                        <i class="bi bi-arrow-right" style="color:var(--text-muted);font-size:.7rem;"></i>
                        <span style="font-weight:600;">{{ $j->rute->pelabuhan_tujuan }}</span>
                    </div>
                </td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:28px;height:28px;border-radius:7px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:.75rem;flex-shrink:0;">
                            <i class="bi bi-ship"></i>
                        </div>
                        <div>
                            <div style="font-size:.85rem;font-weight:600;">{{ $j->kapal->nama_kapal }}</div>
                            {{-- <span style="font-size:.72rem;color:var(--text-muted);">Gate {{ $j->kapal->gate }}</span> --}}
                        </div>
                    </div>
                </td>
                <td>
                    {{-- Seat progress bar --}}
                    @php
                        $kapasitas   = $j->kapal->kapasitas_penumpang;
                        $terpakai    = $kapasitas - $j->kursi_tersedia;
                        $persen      = $kapasitas > 0 ? round(($terpakai / $kapasitas) * 100) : 0;
                    @endphp
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                            <span style="font-size:.8rem;font-weight:600;">{{ $j->kursi_tersedia }}</span>
                            <span style="font-size:.72rem;color:var(--text-muted);">/ {{ $kapasitas }}</span>
                        </div>
                        <div style="height:5px;background:var(--border);border-radius:999px;overflow:hidden;width:90px;">
                            <div style="height:100%;border-radius:999px;transition:width .3s;
                                width:{{ $persen }}%;
                                background:{{ $persen >= 90 ? 'var(--danger)' : ($persen >= 60 ? 'var(--warning)' : 'var(--accent)') }};">
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    @if($j->tanggal->isFuture() || $j->tanggal->isToday())
                        @if($j->kursi_tersedia > 10)
                            <span class="badge badge-success"><i class="bi bi-circle-fill" style="font-size:.45rem;"></i> Tersedia</span>
                        @elseif($j->kursi_tersedia > 0)
                            <span class="badge badge-warning"><i class="bi bi-circle-fill" style="font-size:.45rem;"></i> Hampir Penuh</span>
                        @else
                            <span class="badge badge-danger"><i class="bi bi-circle-fill" style="font-size:.45rem;"></i> Penuh</span>
                        @endif
                    @else
                        <span class="badge badge-neutral">Selesai</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.jadwal.edit', $j) }}"
                           style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--warning);transition:all .2s;font-size:.9rem;"
                           onmouseover="this.style.background='var(--warning-light)';this.style.borderColor='var(--warning)'"
                           onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                           title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini? Booking terkait juga akan terhapus.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--danger);transition:all .2s;font-size:.9rem;cursor:pointer;"
                                    onmouseover="this.style.background='var(--danger-light)';this.style.borderColor='var(--danger)'"
                                    onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                                    title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                        <p style="font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum ada jadwal</p>
                        <p>Tambahkan jadwal keberangkatan baru.</p>
                        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex;">
                            <i class="bi bi-plus-circle"></i> Tambah Jadwal
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($jadwal->hasPages())
    <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <span style="font-size:.82rem;color:var(--text-muted);">
            Menampilkan {{ $jadwal->firstItem() }}–{{ $jadwal->lastItem() }} dari {{ $jadwal->total() }} jadwal
        </span>
        {{ $jadwal->links() }}
    </div>
    @endif
</div>

@endsection
