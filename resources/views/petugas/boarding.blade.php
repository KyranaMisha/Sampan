<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Boarding — Sampan Petugas</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <style>
        :root {
            --primary:#0EA5E9;--primary-dark:#0369A1;--primary-light:#E0F2FE;
            --accent:#22C55E;--accent-dark:#16A34A;--accent-light:#DCFCE7;
            --bg:#F8FAFC;--surface:#fff;--border:#E2E8F0;--border-light:#F1F5F9;
            --text-primary:#0F172A;--text-secondary:#64748B;--text-muted:#94A3B8;
            --danger:#EF4444;--danger-light:#FEE2E2;
            --warning:#F59E0B;--warning-light:#FEF3C7;
            --radius-sm:8px;--radius:12px;--radius-lg:16px;--radius-xl:20px;
            --shadow-sm:0 1px 3px rgba(0,0,0,.06);
            --shadow:0 4px 16px rgba(0,0,0,.07);
            --shadow-lg:0 12px 40px rgba(0,0,0,.1);
            --transition:all .2s cubic-bezier(.4,0,.2,1);
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text-primary);-webkit-font-smoothing:antialiased;}
        h1,h2,h3,h4{font-family:'Poppins',sans-serif;font-weight:700;line-height:1.3;}
        a{color:inherit;text-decoration:none;}

        .topbar{background:var(--surface);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:50;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;}
        .brand{display:flex;align-items:center;gap:12px;}
        .brand-logo{width:42px;height:42px;border-radius:11px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:white;font-size:1.1rem;box-shadow:0 4px 12px rgba(14,165,233,.35);}
        .brand-name{font-family:'Poppins',sans-serif;font-weight:800;font-size:1.25rem;}
        .brand-name span{color:var(--primary);}
        .brand-sub{font-size:.75rem;color:var(--text-muted);}
        .topbar-actions{display:flex;align-items:center;gap:12px;}
        .role-tag{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;background:var(--accent-light);color:#15803D;border-radius:999px;font-size:.78rem;font-weight:700;}
        .btn-logout{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:var(--radius-sm);background:var(--surface);color:var(--text-secondary);border:1.5px solid var(--border);font-size:.82rem;font-weight:600;cursor:pointer;transition:var(--transition);}
        .btn-logout:hover{border-color:var(--danger);color:var(--danger);background:var(--danger-light);}

        .container{max-width:960px;margin:0 auto;padding:28px;}
        .page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:16px;}
        .page-title{font-size:1.6rem;font-weight:800;margin-bottom:4px;}
        .page-subtitle{font-size:.9rem;color:var(--text-secondary);}

        .btn-scan{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:var(--radius);background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.9rem;font-weight:700;box-shadow:0 4px 14px rgba(14,165,233,.35);transition:var(--transition);}
        .btn-scan:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(14,165,233,.45);}

        .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
        .stat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 20px;box-shadow:var(--shadow-sm);}
        .stat-card.highlight{background:linear-gradient(135deg,var(--accent),var(--accent-dark));border:none;color:white;}
        .stat-card .stat-label{display:flex;align-items:center;gap:6px;font-size:.82rem;font-weight:600;margin-bottom:8px;color:var(--text-secondary);}
        .stat-card.highlight .stat-label{color:rgba(255,255,255,.85);}
        .stat-card .stat-value{font-family:'Poppins',sans-serif;font-size:2.1rem;font-weight:800;line-height:1;}
        @media(max-width:640px){.stats{grid-template-columns:1fr;}}

        .search-box{position:relative;margin-bottom:18px;}
        .search-box input{width:100%;padding:13px 16px 13px 44px;border:1.5px solid var(--border);border-radius:var(--radius);font-family:'Inter',sans-serif;font-size:.9rem;background:var(--surface);transition:var(--transition);outline:none;}
        .search-box input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,.12);}
        .search-box i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:1rem;}

        .manifest-list{display:flex;flex-direction:column;gap:12px;}
        .manifest-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 22px;display:flex;align-items:center;gap:20px;box-shadow:var(--shadow-sm);transition:var(--transition);}
        .manifest-card:hover{border-color:var(--primary);box-shadow:var(--shadow);}
        .manifest-card.boarded{opacity:.5;background:var(--bg);}
        .manifest-card.boarded:hover{border-color:var(--border);box-shadow:var(--shadow-sm);}
        .manifest-time{text-align:center;min-width:70px;flex-shrink:0;}
        .manifest-time .jam{font-family:'Poppins',sans-serif;font-size:1.6rem;font-weight:800;color:var(--text-primary);line-height:1;}
        .manifest-time .wib{font-size:.68rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-top:4px;}
        .manifest-divider{width:1px;height:44px;background:var(--border);flex-shrink:0;}
        .manifest-info{flex:1;min-width:0;}
        .manifest-kode{color:var(--primary);font-weight:700;font-size:.9rem;font-family:'Courier New',monospace;margin-bottom:2px;}
        .manifest-nama{font-weight:700;font-size:1rem;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .manifest-meta{font-size:.78rem;color:var(--text-secondary);display:flex;gap:8px;flex-wrap:wrap;}
        .manifest-meta .dot{color:var(--text-muted);}
        .manifest-action button{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:var(--radius);background:var(--primary);color:white;border:none;cursor:pointer;font-family:'Inter',sans-serif;font-size:.82rem;font-weight:700;box-shadow:0 2px 8px rgba(14,165,233,.3);transition:var(--transition);white-space:nowrap;}
        .manifest-action button:hover{background:var(--primary-dark);transform:translateY(-1px);}
        .boarded-badge{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:999px;background:var(--accent-light);color:#15803D;font-size:.78rem;font-weight:700;white-space:nowrap;}

        .empty-state{text-align:center;padding:56px 24px;background:var(--surface);border:1.5px dashed var(--border);border-radius:var(--radius-lg);}
        .empty-state i{font-size:3rem;color:var(--text-muted);opacity:.4;}
        .empty-state p{color:var(--text-muted);margin-top:12px;font-size:.9rem;}

        .flash{padding:14px 18px;border-radius:var(--radius);margin-bottom:18px;display:flex;align-items:center;gap:10px;font-size:.875rem;font-weight:500;animation:slideIn .3s ease;}
        .flash.success{background:var(--accent-light);color:#15803D;border:1px solid #BBF7D0;}
        .flash.error{background:var(--danger-light);color:#991B1B;border:1px solid #FECACA;}
        @keyframes slideIn{from{opacity:0;transform:translateY(-8px);}to{opacity:1;transform:translateY(0);}}

        /* MODAL */
        .modal-overlay{display:none;position:fixed;inset:0;z-index:500;background:rgba(15,23,42,.55);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:16px;}
        .modal-overlay.show{display:flex;}
        .modal-box{background:var(--surface);border-radius:var(--radius-xl);max-width:460px;width:100%;box-shadow:var(--shadow-lg);animation:modalIn .25s ease;max-height:92vh;overflow-y:auto;}
        @keyframes modalIn{from{opacity:0;transform:scale(.94) translateY(8px);}to{opacity:1;transform:scale(1) translateY(0);}}
        .modal-header{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid var(--border);}
        .modal-header h3{font-size:1.05rem;display:flex;align-items:center;gap:8px;}
        .modal-close{width:32px;height:32px;border:none;background:var(--bg);border-radius:8px;cursor:pointer;color:var(--text-secondary);display:flex;align-items:center;justify-content:center;transition:var(--transition);}
        .modal-close:hover{background:var(--danger-light);color:var(--danger);}
        .modal-body{padding:24px;}

        /* Scanner */
        #qr-reader-container{width:100%;min-height:280px;border-radius:var(--radius);overflow:hidden;background:#0F172A;position:relative;margin-bottom:14px;}
        #qr-reader{width:100%!important;}
        #qr-reader video{width:100%!important;border-radius:var(--radius);}
        .scan-fallback{color:rgba(255,255,255,.6);text-align:center;padding:60px 20px;}
        .scan-fallback i{font-size:2.5rem;margin-bottom:12px;display:block;opacity:.5;}
        .scan-hint{text-align:center;font-size:.82rem;color:var(--text-muted);margin-bottom:12px;}
        .manual-divider{display:flex;align-items:center;gap:12px;margin:16px 0;font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px;}
        .manual-divider::before,.manual-divider::after{content:'';flex:1;height:1px;background:var(--border);}
        .manual-input{display:flex;gap:8px;}
        .manual-input input{flex:1;padding:11px 14px;border:1.5px solid var(--border);border-radius:var(--radius-sm);font-family:'Courier New',monospace;font-size:.85rem;text-transform:uppercase;letter-spacing:1px;outline:none;transition:var(--transition);}
        .manual-input input:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,.12);}
        .manual-input button{padding:11px 20px;border-radius:var(--radius-sm);background:var(--text-primary);color:white;border:none;font-weight:700;font-size:.85rem;cursor:pointer;transition:var(--transition);}
        .manual-input button:hover{background:var(--primary-dark);}

        /* Result popup */
        .result-icon{width:76px;height:76px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;margin:0 auto 18px;box-shadow:0 8px 24px rgba(0,0,0,.1);}
        .result-icon.ok{background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:white;}
        .result-icon.fail{background:linear-gradient(135deg,var(--danger),#DC2626);color:white;}
        .result-title{text-align:center;font-size:1.4rem;font-weight:800;margin-bottom:6px;}
        .result-sub{text-align:center;color:var(--text-secondary);font-size:.875rem;margin-bottom:22px;}
        .result-detail{background:var(--bg);border-radius:var(--radius);padding:18px 20px;margin-bottom:22px;}
        .result-detail .kode-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--border);}
        .result-detail .kode{color:var(--primary);font-weight:800;font-size:1rem;font-family:'Courier New',monospace;}
        .chip{padding:4px 12px;border-radius:999px;font-size:.7rem;font-weight:700;}
        .chip.aktif{background:var(--accent-light);color:#15803D;}
        .chip.bayar{background:var(--primary-light);color:var(--primary-dark);}
        .chip.used{background:var(--danger-light);color:#991B1B;}
        .row-info{display:flex;justify-content:space-between;align-items:center;font-size:.85rem;padding:6px 0;}
        .row-info .lbl{color:var(--text-muted);}
        .row-info .val{font-weight:700;text-align:right;}
        .row-total{margin-top:10px;padding-top:12px;border-top:1px dashed var(--border);}
        .row-total .lbl{font-weight:600;color:var(--text-primary);}
        .row-total .val{font-family:'Poppins',sans-serif;font-size:1.2rem;font-weight:800;color:var(--accent-dark);}
        .result-actions{display:flex;gap:10px;}
        .btn-r{flex:1;padding:12px;border-radius:var(--radius);font-family:'Inter',sans-serif;font-size:.875rem;font-weight:700;cursor:pointer;transition:var(--transition);display:flex;align-items:center;justify-content:center;gap:6px;}
        .btn-r.ghost{background:var(--surface);color:var(--text-primary);border:1.5px solid var(--border);}
        .btn-r.ghost:hover{background:var(--bg);}
        .btn-r.green{background:linear-gradient(135deg,var(--accent),var(--accent-dark));color:white;border:none;box-shadow:0 4px 14px rgba(34,197,94,.35);}
        .btn-r.green:hover{transform:translateY(-1px);}
        .btn-r.blue{background:var(--primary);color:white;border:none;}
        .btn-r:disabled{opacity:.6;cursor:not-allowed;transform:none!important;}

        @keyframes spin{to{transform:rotate(360deg);}}
    </style>
</head>
<body>

{{-- TOPBAR --}}
<div class="topbar">
    <div class="brand">
        <div class="brand-logo"><i class="bi bi-water"></i></div>
        <div>
            <div class="brand-name">Sam<span>pan</span></div>
            <div class="brand-sub">Penyeberangan Sleko ↔ Kampung Laut</div>
        </div>
    </div>
    <div class="topbar-actions">
        <span class="role-tag"><i class="bi bi-person-badge-fill"></i> Petugas</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</div>

<div class="container">

    @if(session('success'))
    <div class="flash success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Verifikasi Boarding</h1>
            <p class="page-subtitle">Manifest penumpang hari ini · {{ now()->translatedFormat('l, d M Y') }}</p>
        </div>
        <button class="btn-scan" onclick="openScanModal()">
            <i class="bi bi-camera"></i> Scan QR Tiket
        </button>
    </div>

    {{-- STATS --}}
    <div class="stats">
        <div class="stat-card highlight">
            <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Sudah boarding</div>
            <div class="stat-value">{{ $stats['sudah_boarding'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><i class="bi bi-hourglass-split"></i> Menunggu</div>
            <div class="stat-value">{{ $stats['menunggu'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label"><i class="bi bi-people"></i> Total penumpang</div>
            <div class="stat-value">{{ $stats['total_penumpang'] }}</div>
        </div>
    </div>

    {{-- SEARCH --}}
    <form method="GET" class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode booking atau nama penumpang...">
    </form>

    {{-- MANIFEST --}}
    @if($bookings->isEmpty())
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada manifest penumpang untuk hari ini.</p>
            <p style="font-size:.78rem;margin-top:6px;color:var(--text-muted);">
                Booking baru akan muncul otomatis saat ada penumpang yang memesan tiket untuk jadwal hari ini.
            </p>
        </div>
    @else
        <div class="manifest-list">
            @foreach($bookings as $b)
            <div class="manifest-card {{ $b->sudah_digunakan ? 'boarded' : '' }}" id="card-{{ $b->id }}">
                <div class="manifest-time">
                    <div class="jam">{{ \Carbon\Carbon::parse($b->jadwal->jam_keberangkatan)->format('H:i') }}</div>
                    <div class="wib">WIB</div>
                </div>
                <div class="manifest-divider"></div>
                <div class="manifest-info">
                    <div class="manifest-kode">{{ $b->kode_booking }}</div>
                    <div class="manifest-nama">{{ $b->nama_penumpang }}</div>
                    <div class="manifest-meta">
                        <span>{{ $b->jadwal->kapal->nama_kapal }}</span>
                        <span class="dot">·</span>
                        <span>{{ $b->jumlah_tiket }} pax</span>
                        <span class="dot">·</span>
                        <span>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</span>
                        <span class="dot">·</span>
                        @if($b->status_pembayaran === 'sudah_bayar')
                            <span style="color:var(--accent);"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                        @else
                            <span style="color:var(--warning);"><i class="bi bi-clock-fill"></i> Bayar di loket</span>
                        @endif
                    </div>
                </div>
                <div class="manifest-action">
                    @if($b->sudah_digunakan)
                        <span class="boarded-badge">
                            <i class="bi bi-check-circle-fill"></i> Sudah naik
                        </span>
                    @else
                        <button onclick="quickVerify('{{ $b->kode_booking }}')">
                            <i class="bi bi-arrow-right-circle"></i> Tandai Naik
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>

{{-- ============================================
     MODAL SCAN QR
============================================ --}}
<div class="modal-overlay" id="scanModal" onclick="if(event.target===this) closeScanModal()">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="bi bi-camera" style="color:var(--primary);"></i> Scan QR Tiket</h3>
            <button class="modal-close" onclick="closeScanModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body">
            {{-- QR Reader --}}
            <div id="qr-reader-container">
                <div id="qr-reader"></div>
                <div class="scan-fallback" id="scanFallback" style="display:none;">
                    <i class="bi bi-camera"></i>
                    <p><strong>Kamera tidak tersedia</strong></p>
                    <p style="font-size:.78rem;margin-top:4px;">Gunakan simulasi atau input manual di bawah</p>
                </div>
            </div>

            <div class="scan-hint" id="scanStatus">Memulai kamera...</div>

            <div class="manual-divider">Atau Input Manual</div>

            <div class="manual-input">
                <input type="text" id="manualKode" placeholder="SPK-XXXX-XXXX" autocomplete="off"
                       onkeydown="if(event.key==='Enter'){event.preventDefault();manualVerify();}">
                <button type="button" onclick="manualVerify()"><i class="bi bi-search"></i> Cek</button>
            </div>
        </div>
    </div>
</div>

{{-- ============================================
     MODAL HASIL VERIFIKASI
============================================ --}}
<div class="modal-overlay" id="resultModal" onclick="if(event.target===this) closeResultModal()">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="bi bi-ticket-perforated" style="color:var(--primary);"></i> Hasil Verifikasi</h3>
            <button class="modal-close" onclick="closeResultModal()"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="modal-body" id="resultBody"></div>
    </div>
</div>

{{-- CDN html5-qrcode --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
// ============================================================
// GLOBAL STATE
// ============================================================
window.CSRF             = document.querySelector('meta[name="csrf-token"]').content;
window.currentBookingId = null;

let scanner  = null;
let scanning = false;

// ============================================================
// SCAN MODAL
// ============================================================
function openScanModal() {
    document.getElementById('scanModal').classList.add('show');
    document.getElementById('manualKode').value = '';
    document.getElementById('scanStatus').textContent = 'Memulai kamera...';
    document.getElementById('scanFallback').style.display = 'none';
    document.body.style.overflow = 'hidden';
    setTimeout(initScanner, 400);
}

function closeScanModal() {
    document.getElementById('scanModal').classList.remove('show');
    document.body.style.overflow = '';
    stopScanner();
}

function initScanner() {
    if (scanning) return;
    const readerEl = document.getElementById('qr-reader');
    readerEl.innerHTML = '';

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        showScanFallback('Browser tidak mendukung kamera');
        return;
    }

    try {
        scanner = new Html5Qrcode('qr-reader');
        scanner.start(
            { facingMode: 'environment' },
            {
                fps: 10,
                qrbox: function(w, h) {
                    var s = Math.min(w, h) * 0.7;
                    return { width: Math.floor(s), height: Math.floor(s) };
                }
            },
            function(decoded) {
                if (!scanning) return;
                scanning = false;
                stopScanner();
                closeScanModal();
                verifyTicket(decoded);
            },
            function() {}
        ).then(function() {
            scanning = true;
            document.getElementById('scanStatus').textContent = 'Arahkan QR Code ke kamera';
            document.getElementById('scanFallback').style.display = 'none';
        }).catch(function() {
            showScanFallback('Izin kamera ditolak atau tidak tersedia');
        });
    } catch(e) {
        showScanFallback('Gagal inisialisasi scanner');
    }
}

function showScanFallback(msg) {
    document.getElementById('scanFallback').style.display = 'block';
    document.getElementById('scanStatus').textContent = msg + ' — gunakan input manual';
}

function stopScanner() {
    if (scanner && scanning) {
        scanner.stop().then(function() {
            try { scanner.clear(); } catch(e) {}
            scanning = false;
        }).catch(function() { scanning = false; });
    }
}

function manualVerify() {
    var kode = document.getElementById('manualKode').value.trim();
    if (!kode) return;
    closeScanModal();
    verifyTicket(kode);
}

function quickVerify(kode) {
    verifyTicket(kode);
}

// ============================================================
// VERIFY TICKET
// ============================================================
async function verifyTicket(kode) {
    try {
        var res  = await fetch('{{ route("petugas.scan.verify") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.CSRF,
                'Accept':       'application/json',
            },
            body: JSON.stringify({ kode_booking: kode })
        });
        var data = await res.json();
        showResult(data);
    } catch(e) {
        showResult({ valid: false, message: 'Gagal terhubung ke server.' });
    }
}

// ============================================================
// RESULT POPUP
// ============================================================
function showResult(result) {
    var body = document.getElementById('resultBody');

    if (result.valid && result.data) {
        var d = result.data;

        // SIMPAN ID KE GLOBAL STATE — ini yang fix masalah utama
        window.currentBookingId = d.id;

        var penumpangHtml = '';
        if (d.daftar_penumpang && d.daftar_penumpang.length > 0) {
            for (var i = 0; i < d.daftar_penumpang.length; i++) {
                penumpangHtml += '<div style="text-align:right;">' + (i+1) + '. ' + d.daftar_penumpang[i] + '</div>';
            }
        } else {
            penumpangHtml = d.nama_penumpang || '-';
        }

        var statusLabel = d.status_bayar === 'sudah_bayar'
            ? '<span class="chip bayar">Lunas</span>'
            : '<span class="chip aktif">Aktif</span>';

        body.innerHTML =
            '<div class="result-icon ok"><i class="bi bi-check-lg"></i></div>' +
            '<div class="result-title">Tiket Valid</div>' +
            '<div class="result-sub">Tiket cocok dengan manifest</div>' +
            '<div class="result-detail">' +
                '<div class="kode-row">' +
                    '<span class="kode">' + d.kode_booking + '</span>' +
                    statusLabel +
                '</div>' +
                '<div class="row-info" style="align-items:flex-start;">' +
                    '<span class="lbl">Penumpang</span>' +
                    '<span class="val" style="text-align:right;">' + penumpangHtml + '</span>' +
                '</div>' +
                '<div class="row-info">' +
                    '<span class="lbl">Pemesan</span>' +
                    '<span class="val">' + (d.nama_pemesan || '-') + ' · ' + d.no_hp + '</span>' +
                '</div>' +
                '<div class="row-info">' +
                    '<span class="lbl">Jam · Kapal</span>' +
                    '<span class="val">' + d.jam + ' · ' + d.kapal + '</span>' +
                '</div>' +
                '<div class="row-info">' +
                    '<span class="lbl">Rute</span>' +
                    '<span class="val">' + d.rute + '</span>' +
                '</div>' +
                '<div class="row-info">' +
                    '<span class="lbl">Jumlah</span>' +
                    '<span class="val">' + d.jumlah_tiket + ' pax</span>' +
                '</div>' +
                '<div class="row-info">' +
                    '<span class="lbl">Pembayaran</span>' +
                    '<span class="val">' + (d.status_bayar === 'sudah_bayar' ? 'Lunas' : 'Bayar di loket') + '</span>' +
                '</div>' +
                '<div class="row-info row-total">' +
                    '<span class="lbl">Total Harga Tiket</span>' +
                    '<span class="val">' + d.total_harga_fmt + '</span>' +
                '</div>' +
            '</div>' +
            '<div class="result-actions">' +
                '<button class="btn-r ghost" onclick="closeResultModal(); openScanModal();">' +
                    '<i class="bi bi-arrow-clockwise"></i> Scan Lagi' +
                '</button>' +
                '<button class="btn-r green" id="btnKonfirmasi" onclick="window.doKonfirmasi();">' +
                    '<i class="bi bi-check2-circle"></i> Konfirmasi Boarding' +
                '</button>' +
            '</div>';

    } else {
        var isUsed     = result.sudah_digunakan && result.data;
        var detailHtml = '';

        if (isUsed) {
            var d2 = result.data;
            detailHtml =
                '<div class="result-detail">' +
                    '<div class="kode-row">' +
                        '<span class="kode">' + d2.kode_booking + '</span>' +
                        '<span class="chip used">Sudah Boarding</span>' +
                    '</div>' +
                    '<div class="row-info"><span class="lbl">Penumpang</span>' +
                    '<span class="val">' + d2.nama_penumpang + '</span></div>' +
                    '<div class="row-info"><span class="lbl">Jam · Kapal</span>' +
                    '<span class="val">' + d2.jam + ' · ' + d2.kapal + '</span></div>' +
                '</div>';
        }

        body.innerHTML =
            '<div class="result-icon fail"><i class="bi bi-x-lg"></i></div>' +
            '<div class="result-title">' + (isUsed ? 'Tiket Sudah Dipakai' : 'Tiket Tidak Valid') + '</div>' +
            '<div class="result-sub">' + (result.message || 'Tiket tidak ditemukan.') + '</div>' +
            detailHtml +
            '<div class="result-actions">' +
                '<button class="btn-r ghost" style="flex:1;" onclick="closeResultModal();">' +
                    '<i class="bi bi-x"></i> Tutup' +
                '</button>' +
                '<button class="btn-r blue" style="flex:1;" onclick="closeResultModal(); openScanModal();">' +
                    '<i class="bi bi-arrow-clockwise"></i> Scan Lagi' +
                '</button>' +
            '</div>';
    }

    document.getElementById('resultModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeResultModal() {
    document.getElementById('resultModal').classList.remove('show');
    document.body.style.overflow = '';
    window.currentBookingId = null;
}

// ============================================================
// doKonfirmasi — dipanggil dari tombol di dalam innerHTML
// Ambil ID dari window.currentBookingId (bukan dari parameter)
// ============================================================
window.doKonfirmasi = async function() {
    var bookingId = window.currentBookingId;

    if (!bookingId) {
        alert('ID booking tidak ditemukan. Silakan scan ulang.');
        return;
    }

    var btn = document.getElementById('btnKonfirmasi');
    if (!btn) return;

    btn.disabled = true;
    btn.innerHTML =
        '<span style="width:14px;height:14px;border:2px solid white;' +
        'border-top-color:transparent;border-radius:50%;' +
        'animation:spin .7s linear infinite;display:inline-block;"></span> Memproses...';

    var url = '/petugas/boarding/' + bookingId + '/konfirmasi';
    var res, text, data;

    // Step 1: Kirim request
    try {
        res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.CSRF,
                'Accept':       'application/json',
            },
            body: JSON.stringify({})
        });
    } catch(networkErr) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle"></i> Konfirmasi Boarding';
        alert('Tidak dapat terhubung ke server. Periksa koneksi.');
        return;
    }

    // Step 2: Baca sebagai text dulu (lebih aman)
    try {
        text = await res.text();
    } catch(e) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle"></i> Konfirmasi Boarding';
        alert('Gagal membaca response server.');
        return;
    }

    // Step 3: Parse JSON
    try {
        data = JSON.parse(text);
    } catch(e) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle"></i> Konfirmasi Boarding';
        alert('Response server tidak valid.\nStatus: ' + res.status + '\n' + text.substring(0, 200));
        return;
    }

    // Step 4: Handle hasil
    if (res.ok && data.success) {
        closeResultModal();

        // Update kartu manifest langsung tanpa tunggu reload
        var card = document.getElementById('card-' + bookingId);
        if (card) {
            card.classList.add('boarded');
            var actionDiv = card.querySelector('.manifest-action');
            if (actionDiv) {
                actionDiv.innerHTML =
                    '<span class="boarded-badge">' +
                    '<i class="bi bi-check-circle-fill"></i> Sudah naik' +
                    '</span>';
            }
        }

        // Update stat counter
        var vals = document.querySelectorAll('.stat-card .stat-value');
        if (vals[0]) vals[0].textContent = parseInt(vals[0].textContent || 0) + 1;
        if (vals[1]) vals[1].textContent = Math.max(0, parseInt(vals[1].textContent || 0) - 1);

        // Reload setelah 800ms agar data fresh
        setTimeout(function() { window.location.reload(); }, 800);

    } else {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle"></i> Konfirmasi Boarding';
        alert(data.message || 'Gagal konfirmasi. HTTP ' + res.status);
    }
};

// ESC tutup modal
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeScanModal();
        closeResultModal();
    }
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>

</body>
</html>
