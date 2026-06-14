<div id="tiket" style="background:var(--surface);border-radius:var(--radius-xl);border:1px solid var(--border);box-shadow:var(--shadow-lg);overflow:hidden;max-width:560px;margin:0 auto;">

    {{-- HEADER --}}
    <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);padding:20px 28px;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:800;color:white;">
                    <i class="bi bi-water" style="margin-right:8px;"></i>SAMPAN
                </div>
                <div style="font-size:.75rem;color:rgba(255,255,255,.7);margin-top:2px;">Tiket Kapal Penyeberangan</div>
            </div>
            <div>
                @if($booking->status_pembayaran === 'sudah_bayar')
                    <span style="background:var(--accent-light);color:#15803D;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        <i class="bi bi-check-circle-fill" style="margin-right:4px;"></i>LUNAS
                    </span>
                @elseif($booking->status_pembayaran === 'dibatalkan')
                    <span style="background:var(--danger-light);color:#991B1B;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        DIBATALKAN
                    </span>
                @else
                    <span style="background:rgba(255,255,255,.2);color:white;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700;">
                        BELUM BAYAR
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- KODE BOOKING --}}
    <div style="padding:16px 28px;background:var(--bg);border-bottom:1.5px dashed var(--border);text-align:center;">
        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--text-muted);margin-bottom:6px;">Kode Booking</div>
        <div style="font-family:'Courier New',monospace;font-size:1.5rem;font-weight:800;letter-spacing:4px;color:var(--text-primary);">
            {{ $booking->kode_booking }}
        </div>
    </div>

    {{-- RUTE --}}
    <div style="padding:20px 28px;border-bottom:1px solid var(--border-light);">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <div style="text-align:center;flex:1;">
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:4px;">Dari</div>
                <div style="font-family:'Poppins',sans-serif;font-size:1rem;font-weight:800;">
                    {{ $booking->jadwal->rute->pelabuhan_asal }}
                </div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
                <i class="bi bi-ship" style="font-size:1.3rem;color:var(--primary);"></i>
                <i class="bi bi-arrow-right" style="color:var(--primary);font-size:.8rem;"></i>
            </div>
            <div style="text-align:center;flex:1;">
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:4px;">Tujuan</div>
                <div style="font-family:'Poppins',sans-serif;font-size:1rem;font-weight:800;">
                    {{ $booking->jadwal->rute->pelabuhan_tujuan }}
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL --}}
    <div style="padding:20px 28px;border-bottom:1.5px dashed var(--border);">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:.85rem;">
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">Penumpang</div>
                <div style="font-weight:700;">{{ $booking->nama_penumpang }}</div>
            </div>
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">No. HP</div>
                <div style="font-weight:600;">{{ $booking->no_hp }}</div>
            </div>
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">Tanggal</div>
                <div style="font-weight:700;">{{ $booking->jadwal->tanggal->translatedFormat('d F Y') }}</div>
            </div>
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">Jam</div>
                <div style="font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:800;color:var(--primary);">
                    {{ \Carbon\Carbon::parse($booking->jadwal->jam_keberangkatan)->format('H:i') }}
                    <span style="font-size:.72rem;font-weight:600;">WIB</span>
                </div>
            </div>
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">Armada</div>
                <div style="font-weight:600;">{{ $booking->jadwal->kapal->nama_kapal }}</div>
            </div>
            <div>
                <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);margin-bottom:4px;">Jumlah Tiket</div>
                <div style="font-weight:700;font-size:1rem;">{{ $booking->jumlah_tiket }} Tiket</div>
            </div>
        </div>

        <div style="height:1px;background:var(--border);margin:16px 0;"></div>

        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div style="font-size:.82rem;color:var(--text-muted);">Total Pembayaran</div>
            <div style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:800;color:var(--primary);">
                Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- QR CODE --}}
    <div style="padding:24px 28px;text-align:center;">
        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);margin-bottom:14px;">
            Tunjukkan QR Code Ini kepada Petugas
        </div>

        @php
            $qrPath     = $booking->qr_code_path;
            $qrFullPath = $qrPath ? storage_path('app/public/' . $qrPath) : null;
            $qrExists   = $qrFullPath && file_exists($qrFullPath);
        @endphp

        @if($qrExists)
            {{-- Render SVG langsung dari file --}}
            <div style="display:inline-block;background:white;padding:14px;border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);">
                {!! file_get_contents($qrFullPath) !!}
            </div>
        @else
            {{-- Fallback: QR belum tersedia --}}
            <div style="display:inline-flex;flex-direction:column;align-items:center;gap:10px;padding:24px;background:var(--bg);border:1.5px dashed var(--border);border-radius:var(--radius);">
                <i class="bi bi-qr-code" style="font-size:3rem;color:var(--text-muted);opacity:.4;"></i>
                <span style="font-size:.78rem;color:var(--text-muted);">QR Code sedang diproses</span>
            </div>
        @endif

        <div style="margin-top:10px;font-size:.75rem;color:var(--text-muted);">
            Berlaku untuk <strong>{{ $booking->jumlah_tiket }} penumpang</strong>
        </div>
    </div>

    {{-- FOOTER TIKET --}}
    <div style="background:var(--bg);padding:12px 28px;border-top:1px solid var(--border);text-align:center;font-size:.75rem;color:var(--text-muted);">
        <i class="bi bi-info-circle" style="margin-right:4px;"></i>
        Bayar di loket pelabuhan sebelum keberangkatan
    </div>

</div>
