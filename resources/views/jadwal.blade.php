@extends('layouts.app')
@section('title', 'Jadwal Keberangkatan')

@section('content')

<div style="padding:32px 0 60px;">
    <div class="container" style="max-width:720px;">

        {{-- KEMBALI --}}
        <a href="{{ route('beranda') }}"
           style="display:inline-flex;align-items:center;gap:6px;font-size:.875rem;color:var(--primary);font-weight:600;margin-bottom:20px;text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        {{-- HEADING --}}
        <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:4px;">Jadwal Keberangkatan</h1>
        <p style="color:var(--text-muted);font-size:.875rem;margin-bottom:24px;">
            Sleko → Kampung Laut ·
            {{ $tanggalDipilih->translatedFormat('D, d M') }}
        </p>

        {{-- FILTER RUTE --}}
        <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
            <a href="{{ route('jadwal', ['tanggal' => $tanggalDipilih->format('Y-m-d')]) }}"
            style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;
                    border-radius:999px;font-size:.82rem;font-weight:600;text-decoration:none;
                    transition:all .2s;
                    {{ !$ruteDipilih ? 'background:var(--primary);color:white;' : 'background:var(--surface);color:var(--text-secondary);border:1.5px solid var(--border);' }}">
                <i class="bi bi-grid"></i> Semua Rute
            </a>
            @foreach($rutes as $r)
            <a href="{{ route('jadwal', ['tanggal' => $tanggalDipilih->format('Y-m-d'), 'rute_id' => $r->id]) }}"
            style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;
                    border-radius:999px;font-size:.82rem;font-weight:600;text-decoration:none;
                    transition:all .2s;
                    {{ $ruteDipilih && $ruteDipilih->id === $r->id ? 'background:var(--primary);color:white;' : 'background:var(--surface);color:var(--text-secondary);border:1.5px solid var(--border);' }}">
                <i class="bi bi-arrow-right-circle"></i>
                {{ $r->pelabuhan_asal }} → {{ $r->pelabuhan_tujuan }}
            </a>
            @endforeach
        </div>

        {{-- DATE PICKER --}}
        <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;margin-bottom:28px;">
            @foreach($tanggalPicker as $tgl)
            <a href="{{ route('jadwal', array_filter(['tanggal' => $tgl['tanggal'], 'rute_id' => request('rute_id')])) }}"               style="flex-shrink:0;width:58px;text-align:center;padding:10px 6px;border-radius:12px;text-decoration:none;transition:all .2s;
                      {{ $tgl['is_selected'] ? 'background:var(--primary);color:white;' : 'background:var(--surface);color:var(--text-primary);border:1.5px solid var(--border);' }}"
               onmouseover="{{ $tgl['is_selected'] ? '' : "this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" }}"
               onmouseout="{{ $tgl['is_selected'] ? '' : "this.style.borderColor='var(--border)';this.style.color='var(--text-primary)'" }}">
                <div style="font-size:.68rem;font-weight:600;opacity:.75;margin-bottom:4px;">
                    {{ $tgl['hari_singkat'] }}
                </div>
                <div style="font-size:1.2rem;font-weight:800;font-family:'Poppins',sans-serif;line-height:1;">
                    {{ $tgl['hari_angka'] }}
                </div>
                <div style="font-size:.68rem;margin-top:4px;opacity:.75;">
                    {{ $tgl['bulan_singkat'] }}
                </div>
            </a>
            @endforeach
        </div>

        {{-- DAFTAR JADWAL --}}
        @if($jadwals->isEmpty())
        <div style="text-align:center;padding:60px 24px;color:var(--text-muted);">
            <i class="bi bi-calendar-x" style="font-size:3rem;display:block;margin-bottom:16px;opacity:.3;"></i>
            <p style="font-weight:600;font-size:1rem;color:var(--text-primary);margin-bottom:6px;">
                Tidak ada jadwal
            </p>
            <p style="font-size:.875rem;">
                Belum ada jadwal keberangkatan untuk tanggal ini.
            </p>
        </div>
        @else
        <div style="display:flex;flex-direction:column;gap:14px;">
            @foreach($jadwals as $j)
            @php
                $tarif   = $j->kapal->tarif;
                $harga   = $tarif?->harga_tiket ?? 0;
                $kap     = $j->kapal->kapasitas_penumpang;
                $terpakai= $kap - $j->kursi_tersedia;
                $pct     = $kap > 0 ? round(($terpakai / $kap) * 100) : 0;
                $habis   = $j->kursi_tersedia <= 0;
            @endphp

            <div style="background:var(--surface);border:1.5px solid {{ $habis ? 'var(--border)' : 'var(--border)' }};border-radius:var(--radius-lg);padding:20px 24px;
                        transition:all .2s;opacity:{{ $habis ? '.55' : '1' }};"
                 @if(!$habis)
                 onmouseover="this.style.borderColor='var(--primary)';this.style.boxShadow='0 4px 20px rgba(14,165,233,.1)'"
                 onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                 @endif>
                <div style="display:flex;align-items:center;gap:24px;">

                    {{-- Jam --}}
                    <div style="min-width:70px;">
                        <div style="font-family:'Poppins',sans-serif;font-size:1.6rem;font-weight:800;color:var(--primary);line-height:1;">
                            {{ \Carbon\Carbon::parse($j->jam_keberangkatan)->format('H:i') }}
                        </div>
                        <div style="font-size:.7rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-top:2px;">WIB</div>
                    </div>

                    <div style="width:1px;height:52px;background:var(--border);flex-shrink:0;"></div>

                    {{-- Info Kapal --}}
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                            <i class="bi bi-ship" style="color:var(--text-muted);font-size:.875rem;"></i>
                            <span style="font-weight:700;font-size:.9rem;">{{ $j->kapal->nama_kapal }}</span>
                        </div>

                        {{-- Progress bar kursi --}}
                        <div style="margin-bottom:5px;">
                            <div style="height:5px;background:var(--border);border-radius:999px;overflow:hidden;max-width:200px;">
                                <div style="height:100%;width:{{ $pct }}%;border-radius:999px;background:{{ $pct>=90?'var(--danger)':($pct>=60?'var(--warning)':'var(--primary)') }};transition:width .3s;"></div>
                            </div>
                        </div>

                        <div style="font-size:.78rem;font-weight:600;
                            color:{{ $habis ? 'var(--danger)' : ($j->kursi_tersedia <= 5 ? 'var(--warning)' : 'var(--primary)') }};">
                            @if($habis)
                                Kursi habis
                            @else
                                {{ $j->kursi_tersedia }} kursi tersisa
                            @endif
                        </div>
                    </div>

                    {{-- Harga + Tombol --}}
                    <div style="text-align:right;flex-shrink:0;">
                        @if($harga > 0)
                        <div style="font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:800;color:var(--text-primary);margin-bottom:2px;">
                            Rp {{ number_format($harga, 0, ',', '.') }}
                        </div>
                        <div style="font-size:.72rem;color:var(--text-muted);margin-bottom:10px;">/ orang</div>
                        @endif

                        @if(!$habis)
                        <a href="{{ route('booking.form', ['jadwal_id' => $j->id]) }}"
                           class="btn btn-primary btn-sm"
                           style="border-radius:999px;padding:9px 22px;">
                            Pilih
                        </a>
                        @else
                        <span class="badge badge-danger" style="border-radius:999px;padding:7px 16px;">Penuh</span>
                        @endif
                    </div>

                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>

@endsection
