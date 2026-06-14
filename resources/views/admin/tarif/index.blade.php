@extends('layouts.admin')
@section('title', 'Manajemen Tarif')
@section('page-title', 'Tarif')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Manajemen Tarif</div>
            <div class="page-subtitle">Tarif tiket berdasarkan armada kapal</div>
        </div>
        <a href="{{ route('admin.tarif.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Tarif
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="bi bi-tags" style="color:var(--primary);margin-right:8px;"></i>Tarif per Kapal</h3>
        <span style="font-size:.8rem;color:var(--text-muted);">{{ $kapal->total() }} armada</span>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Armada Kapal</th>
                    <th>Kapasitas</th>
                    <th>Harga Tiket</th>
                    <th>Status Tarif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($kapal as $k)
            <tr>
                <td style="color:var(--text-muted);font-size:.8rem;">{{ $loop->iteration }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:36px;height:36px;border-radius:var(--radius-sm);background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">
                            <i class="bi bi-ship"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.9rem;">{{ $k->nama_kapal }}</div>
                            <div style="font-size:.75rem;color:var(--text-muted);">ID #{{ $k->id }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-weight:600;">{{ $k->kapasitas_penumpang }}</span>
                    <span style="font-size:.75rem;color:var(--text-muted);"> penumpang</span>
                </td>
                <td>
                    @if($k->tarif)
                        <span style="font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:800;color:var(--primary);">
                            Rp {{ number_format($k->tarif->harga_tiket, 0, ',', '.') }}
                        </span>
                        <div style="font-size:.72rem;color:var(--text-muted);">per tiket</div>
                    @else
                        <span style="font-size:.875rem;color:var(--text-muted);font-style:italic;">Belum diatur</span>
                    @endif
                </td>
                <td>
                    @if($k->tarif)
                        <span class="badge badge-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                    @else
                        <span class="badge badge-danger"><i class="bi bi-exclamation-circle-fill"></i> Belum Ada Tarif</span>
                    @endif
                </td>
                <td>
                    @if($k->tarif)
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.tarif.edit', $k->tarif) }}"
                               style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--warning);transition:all .2s;"
                               onmouseover="this.style.background='var(--warning-light)';this.style.borderColor='var(--warning)'"
                               onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                               title="Edit Tarif">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.tarif.destroy', $k->tarif) }}"
                                  onsubmit="return confirm('Hapus tarif kapal {{ $k->nama_kapal }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="width:34px;height:34px;border-radius:8px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--danger);transition:all .2s;cursor:pointer;"
                                        onmouseover="this.style.background='var(--danger-light)';this.style.borderColor='var(--danger)'"
                                        onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--border)'"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('admin.tarif.create') }}?kapal_id={{ $k->id }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus"></i> Set Tarif
                        </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="bi bi-tags"></i></div>
                        <p>Belum ada data kapal.</p>
                    </div>
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($kapal->hasPages())
    <div class="card-footer" style="display:flex;justify-content:flex-end;">
        {{ $kapal->links() }}
    </div>
    @endif
</div>

@endsection
