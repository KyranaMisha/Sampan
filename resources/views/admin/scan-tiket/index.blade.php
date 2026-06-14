@extends('layouts.admin')
@section('title', 'Scan Tiket & Konfirmasi Pembayaran')
@section('page-title', 'Scan Tiket')

@push('styles')
<style>
/*
 * SCOPED STYLES — semua prefix .sp- (scan-page)
 * Tidak akan mempengaruhi halaman lain
 */
.sp-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 24px;
    align-items: start;
}
.sp-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    overflow: hidden;
}
.sp-card-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: .9rem;
    font-weight: 600;
    gap: 8px;
}
.sp-card-header i { color: var(--primary); font-size: 1rem; }
.sp-card-body { padding: 20px 22px; }

/* Kamera area */
.sp-camera-wrap {
    background: #0F172A;
    border-radius: 10px;
    overflow: hidden;
    min-height: 280px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.sp-camera-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    color: rgba(255,255,255,.3);
    padding: 40px 24px;
    text-align: center;
}
.sp-camera-placeholder i { font-size: 3.5rem; }
.sp-camera-placeholder p { font-size: .82rem; margin: 0; }

/* Override html5-qrcode */
#qr-reader { width: 100% !important; border: none !important; padding: 0 !important; }
#qr-reader video { border-radius: 8px; }
#qr-reader img { display: none !important; }
#qr-reader__scan_region { background: transparent !important; }
#qr-reader__dashboard {
    padding: 12px 0 0 !important;
    background: transparent !important;
}
#qr-reader__dashboard_section_csr button {
    background: var(--primary) !important;
    color: white !important;
    border: none !important;
    padding: 8px 18px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    font-size: .82rem !important;
}
#qr-reader__dashboard_section_fsr button {
    background: var(--bg) !important;
    border: 1.5px solid var(--border) !important;
    padding: 7px 14px !important;
    border-radius: 8px !important;
    font-size: .82rem !important;
    cursor: pointer !important;
}
#qr-reader__status_span {
    font-size: .75rem !important;
    color: var(--text-muted) !important;
}
#qr-reader__camera_selection {
    width: 100% !important;
    padding: 8px 12px !important;
    border: 1.5px solid var(--border) !important;
    border-radius: 8px !important;
    font-size: .82rem !important;
    background: var(--surface) !important;
    color: var(--text-primary) !important;
    margin-bottom: 8px !important;
}

/* Scan flash effect */
.sp-camera-wrap.flash-success {
    box-shadow: 0 0 0 4px #22C55E;
    transition: box-shadow .3s;
}
.sp-camera-wrap.flash-error {
    box-shadow: 0 0 0 4px #EF4444;
    transition: box-shadow .3s;
}
.sp-camera-wrap.flash-warning {
    box-shadow: 0 0 0 4px #F59E0B;
    transition: box-shadow .3s;
}

/* Tombol kamera */
.sp-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: .82rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all .2s;
}
.sp-btn-primary { background: var(--primary); color: white; }
.sp-btn-primary:hover { background: var(--primary-dark); }
.sp-btn-danger { background: transparent; color: var(--danger); border: 1.5px solid var(--danger); }
.sp-btn-danger:hover { background: var(--danger-light); }

/* Divider */
.sp-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 18px 0;
    font-size: .72rem;
    font-weight: 600;
    color: var(--text-muted);
}
.sp-divider::before, .sp-divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

/* Input manual */
.sp-manual {
    display: flex;
    gap: 8px;
}
.sp-manual input {
    flex: 1;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    font-size: .875rem;
    text-transform: uppercase;
    color: var(--text-primary);
    background: var(--surface);
    outline: none;
    transition: all .2s;
    letter-spacing: 1px;
}
.sp-manual input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(14,165,233,.12);
}

/* Stats */
.sp-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.sp-stat {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 14px 16px;
    text-align: center;
    transition: all .2s;
}
.sp-stat:hover { box-shadow: var(--shadow); }
.sp-stat-val {
    font-family: 'Poppins', sans-serif;
    font-size: 1.7rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 4px;
}
.sp-stat-label {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--text-muted);
}

/* Result panel */
.sp-result-wrap { position: sticky; top: 80px; }

/* States */
.sp-state-idle {
    text-align: center;
    padding: 40px 20px;
    color: var(--text-muted);
}
.sp-state-idle i { font-size: 3rem; opacity: .25; display: block; margin-bottom: 14px; }
.sp-state-idle p { font-size: .82rem; line-height: 1.7; margin: 0; }
.sp-state-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px 20px;
    gap: 14px;
    color: var(--text-secondary);
    font-size: .875rem;
}
.sp-spinner {
    width: 36px;
    height: 36px;
    border: 3px solid var(--border);
    border-top-color: var(--primary);
    border-radius: 50%;
    animation: spSpin .7s linear infinite;
}
@keyframes spSpin { to { transform: rotate(360deg); } }

/* Tiket card di result panel */
.sp-tiket-card {
    border-radius: 10px;
    overflow: hidden;
    animation: spFadeIn .3s ease;
}
@keyframes spFadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.sp-tiket-header {
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.sp-tiket-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.sp-tiket-htitle { font-weight: 700; font-size: .95rem; }
.sp-tiket-hsub   { font-size: .78rem; margin-top: 2px; opacity: .8; }

/* Status colors */
.sp-status-success .sp-tiket-header { background: #F0FDF4; color: #166534; }
.sp-status-success .sp-tiket-icon   { background: #BBF7D0; color: #16A34A; }
.sp-status-success                   { border: 1.5px solid #86EFAC; }
.sp-status-warning .sp-tiket-header { background: #FFFBEB; color: #92400E; }
.sp-status-warning .sp-tiket-icon   { background: #FDE68A; color: #D97706; }
.sp-status-warning                   { border: 1.5px solid #FCD34D; }
.sp-status-error .sp-tiket-header   { background: #FEF2F2; color: #991B1B; }
.sp-status-error .sp-tiket-icon     { background: #FECACA; color: #DC2626; }
.sp-status-error                     { border: 1.5px solid #FCA5A5; }
.sp-status-info .sp-tiket-header    { background: var(--primary-light); color: var(--primary-dark); }
.sp-status-info .sp-tiket-icon      { background: #BAE6FD; color: var(--primary); }
.sp-status-info                      { border: 1.5px solid #7DD3FC; }

/* Detail rows */
.sp-tiket-detail {
    padding: 14px 18px;
    display: flex;
    flex-direction: column;
    gap: 9px;
    font-size: .82rem;
    background: var(--surface);
}
.sp-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
}
.sp-detail-row .dr-label { color: var(--text-muted); flex-shrink: 0; }
.sp-detail-row .dr-val   { font-weight: 600; text-align: right; }
.sp-detail-divider       { height: 1px; background: var(--border-light); margin: 3px 0; }

/* ACTION BUTTON AREA */
.sp-action-area {
    padding: 16px 18px;
    background: var(--bg);
    border-top: 1px solid var(--border);
}

/* Tombol Tandai Bayar */
.sp-btn-pay {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #22C55E, #16A34A);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: .95rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(34,197,94,.35);
    font-family: 'Inter', sans-serif;
}
.sp-btn-pay:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(34,197,94,.45);
}
.sp-btn-pay:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Badge status di action area */
.sp-status-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px;
    border-radius: 10px;
    font-size: .875rem;
    font-weight: 700;
}
.sp-status-badge.lunas    { background: var(--accent-light); color: #15803D; }
.sp-status-badge.digunakan{ background: var(--warning-light); color: #92400E; }
.sp-status-badge.batal    { background: var(--danger-light);  color: #991B1B; }

/* Reset button */
.sp-btn-reset {
    width: 100%;
    margin-top: 10px;
    padding: 9px;
    background: var(--surface);
    color: var(--text-secondary);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-size: .82rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-family: 'Inter', sans-serif;
}
.sp-btn-reset:hover { background: var(--bg); color: var(--text-primary); }

/* Status badge di header */
.sp-scan-status {
    display: inline-flex;
    align-items: center;
    font-size: .78rem;
    font-weight: 600;
    padding: 5px 14px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text-muted);
    gap: 6px;
    transition: all .3s;
}
.sp-scan-status.aktif {
    color: var(--accent);
    border-color: #86EFAC;
    background: var(--accent-light);
}
.sp-pulse {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--text-muted);
    display: inline-block;
    flex-shrink: 0;
}
.sp-pulse.aktif {
    background: var(--accent);
    animation: spPulse 1.5s ease-in-out infinite;
}
@keyframes spPulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%     { opacity:.4; transform:scale(1.3); }
}

/* Riwayat */
.sp-riwayat-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 12px;
    border-radius: 8px;
    transition: background .15s;
    cursor: default;
}
.sp-riwayat-item:hover { background: var(--bg); }
.sp-riwayat-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--accent);
    flex-shrink: 0;
}
.sp-riwayat-name { font-weight: 600; font-size: .83rem; flex: 1; min-width: 0; }
.sp-riwayat-code { font-family: 'Courier New', monospace; font-size: .72rem; color: var(--text-muted); }
.sp-riwayat-time { font-size: .72rem; color: var(--text-muted); white-space: nowrap; }

@media (max-width: 900px) {
    .sp-layout { grid-template-columns: 1fr; }
    .sp-result-wrap { position: static; }
}
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="page-header-inner">
        <div>
            <div class="page-title">Scan Tiket & Konfirmasi Pembayaran</div>
            <div class="page-subtitle">Verifikasi boarding dan tandai pembayaran penumpang</div>
        </div>
        <span class="sp-scan-status" id="scanStatus">
            <span class="sp-pulse" id="spPulse"></span>
            <span id="scanStatusText">Kamera mati</span>
        </span>
    </div>
</div>

{{-- STATISTIK --}}
<div class="sp-stats">
    <div class="sp-stat">
        <div class="sp-stat-val" style="color:var(--primary);" id="statScan">{{ $statsHariIni['total_scan'] }}</div>
        <div class="sp-stat-label">Scan Hari Ini</div>
    </div>
    <div class="sp-stat">
        <div class="sp-stat-val" style="color:var(--accent);" id="statBayar">{{ $statsHariIni['sudah_bayar'] }}</div>
        <div class="sp-stat-label">Sudah Bayar</div>
    </div>
    <div class="sp-stat">
        <div class="sp-stat-val" style="color:var(--warning);" id="statBelum">{{ $statsHariIni['belum_bayar'] }}</div>
        <div class="sp-stat-label">Belum Bayar</div>
    </div>
</div>

{{-- MAIN LAYOUT --}}
<div class="sp-layout">

    {{-- KIRI: SCANNER --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Kamera --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-camera-video"></i>
                    <span>Kamera Scanner</span>
                </div>
                <div style="display:flex;gap:8px;">
                    <button class="sp-btn sp-btn-primary" id="btnStart" onclick="startScanner()">
                        <i class="bi bi-camera-video"></i> Aktifkan Kamera
                    </button>
                    <button class="sp-btn sp-btn-danger" id="btnStop" onclick="stopScanner()" style="display:none;">
                        <i class="bi bi-stop-circle"></i> Stop
                    </button>
                </div>
            </div>
            <div class="sp-card-body">
                {{-- Area kamera --}}
                <div class="sp-camera-wrap" id="cameraWrap">
                    <div class="sp-camera-placeholder" id="cameraPlaceholder">
                        <i class="bi bi-qr-code-scan"></i>
                        <p>Klik "Aktifkan Kamera"<br>lalu arahkan ke QR Code tiket</p>
                    </div>
                    <div id="qr-reader" style="width:100%;"></div>
                </div>

                <div class="sp-divider">atau masukkan kode booking secara manual</div>

                {{-- Input manual --}}
                <div class="sp-manual">
                    <input type="text"
                           id="manualInput"
                           placeholder="SPK-XXXXXXXX-DDMMYY"
                           maxlength="30"
                           autocomplete="off"
                           onkeydown="if(event.key==='Enter') verifikasiManual()">
                    <button class="sp-btn sp-btn-primary" onclick="verifikasiManual()">
                        <i class="bi bi-search"></i> Cek
                    </button>
                </div>
                <div style="margin-top:8px;font-size:.72rem;color:var(--text-muted);">
                    <i class="bi bi-info-circle" style="margin-right:3px;"></i>
                    Contoh: <code style="background:var(--bg);padding:1px 7px;border-radius:4px;border:1px solid var(--border);font-size:.72rem;">SPK-ABCD1234-230426</code>
                </div>
            </div>
        </div>

        {{-- Riwayat Scan --}}
        <div class="sp-card">
            <div class="sp-card-header">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Scan Hari Ini</span>
                </div>
                <span style="font-size:.75rem;color:var(--text-muted);" id="riwayatLabel">
                    {{ count($riwayatScan) }} tiket
                </span>
            </div>
            <div style="padding:8px 10px;" id="riwayatList">
                @forelse($riwayatScan as $r)
                <div class="sp-riwayat-item">
                    <div class="sp-riwayat-dot" style="background:{{ $r->status_pembayaran === 'sudah_bayar' ? 'var(--accent)' : 'var(--warning)' }};"></div>
                    <div style="flex:1;min-width:0;">
                        <div class="sp-riwayat-name">{{ $r->nama_penumpang }}</div>
                        <div class="sp-riwayat-code">
                            {{ $r->kode_booking }} ·
                            {{ $r->jadwal->rute->pelabuhan_asal }} → {{ $r->jadwal->rute->pelabuhan_tujuan }}
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div class="sp-riwayat-time">{{ $r->digunakan_pada?->format('H:i') }}</div>
                        <div style="font-size:.65rem;font-weight:700;color:{{ $r->status_pembayaran === 'sudah_bayar' ? '#15803D' : '#92400E' }};">
                            {{ $r->status_pembayaran === 'sudah_bayar' ? 'LUNAS' : 'BLM BAYAR' }}
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:24px;color:var(--text-muted);font-size:.82rem;" id="riwayatEmpty">
                    <i class="bi bi-inbox" style="font-size:1.5rem;display:block;margin-bottom:8px;opacity:.3;"></i>
                    Belum ada scan hari ini
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- KANAN: RESULT PANEL --}}
    <div class="sp-result-wrap">
        <div class="sp-card">
            <div class="sp-card-header">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="bi bi-shield-check"></i>
                    <span>Hasil Verifikasi & Pembayaran</span>
                </div>
            </div>

            {{-- STATE: Idle --}}
            <div id="stateIdle" class="sp-state-idle">
                <i class="bi bi-upc-scan"></i>
                <p>Scan QR Code tiket dengan kamera,<br>atau masukkan kode booking secara manual.</p>
            </div>

            {{-- STATE: Loading --}}
            <div id="stateLoading" class="sp-state-loading" style="display:none;">
                <div class="sp-spinner"></div>
                <span>Memverifikasi tiket...</span>
            </div>

            {{-- STATE: Result --}}
            <div id="stateResult" style="display:none;">

                {{-- Tiket card --}}
                <div class="sp-tiket-card" id="tiketCard">

                    {{-- Header status --}}
                    <div class="sp-tiket-header">
                        <div class="sp-tiket-icon"><i id="tcIcon" class="bi bi-check-lg"></i></div>
                        <div>
                            <div class="sp-tiket-htitle" id="tcTitle">Status</div>
                            <div class="sp-tiket-hsub"  id="tcSubtitle">Keterangan</div>
                        </div>
                    </div>

                    {{-- Detail --}}
                    <div class="sp-tiket-detail" id="tcDetail">
                        {{-- Diisi oleh JS --}}
                    </div>

                    {{-- Area Aksi --}}
                    <div class="sp-action-area" id="actionArea">
                        {{-- Diisi oleh JS berdasarkan status --}}
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
// ============================================================
// CONFIG
// ============================================================
const URL_VERIFY   = "{{ route('admin.scan-tiket.verify') }}";
const URL_MARK_PAY = "{{ route('admin.scan-tiket.mark-paid') }}";
const CSRF         = "{{ csrf_token() }}";

// ============================================================
// STATE
// ============================================================
let html5QrCode    = null;
let isScanning     = false;
let scanCooldown   = false;
let lastScanned    = '';
let currentKode    = '';   // Kode booking yang sedang ditampilkan

// ============================================================
// SCANNER
// ============================================================
async function startScanner() {
    try {
        document.getElementById('cameraPlaceholder').style.display = 'none';
        document.getElementById('btnStart').style.display = 'none';
        document.getElementById('btnStop').style.display  = 'inline-flex';
        setScanBadge(true);

        html5QrCode = new Html5Qrcode('qr-reader');

        await html5QrCode.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            onScanOK,
            () => {} // silent fail per-frame
        );

        isScanning = true;

    } catch (err) {
        toast('Kamera tidak bisa diakses: ' + (err.message || err), 'error');
        resetScanUI();
    }
}

async function stopScanner() {
    if (html5QrCode && isScanning) {
        try { await html5QrCode.stop(); html5QrCode.clear(); } catch(e){}
    }
    isScanning = false;
    document.getElementById('qr-reader').innerHTML = '';
    document.getElementById('cameraPlaceholder').style.display = 'flex';
    resetScanUI();
}

function resetScanUI() {
    document.getElementById('btnStart').style.display = 'inline-flex';
    document.getElementById('btnStop').style.display  = 'none';
    setScanBadge(false);
}

function onScanOK(text) {
    if (scanCooldown || text === lastScanned) return;
    scanCooldown = true;
    lastScanned  = text;
    beep();
    verifikasiKode(text);
    setTimeout(() => { scanCooldown = false; }, 3000);
}

// ============================================================
// VERIFIKASI MANUAL
// ============================================================
function verifikasiManual() {
    const val = document.getElementById('manualInput').value.trim();
    if (!val) { toast('Masukkan kode booking terlebih dahulu.', 'warning'); return; }
    verifikasiKode(val);
}

// ============================================================
// CORE: Verifikasi ke backend
// ============================================================
async function verifikasiKode(kode) {
    setState('loading');

    try {
        const res  = await post(URL_VERIFY, { kode_booking: kode });
        const json = await res.json();
        tampilkan(json);
    } catch(e) {
        tampilkan({
            status: 'error', type: 'network',
            message: 'Gagal terhubung ke server.',
            data: null
        });
    }
}

// ============================================================
// TAMPILKAN HASIL VERIFIKASI
// ============================================================
function tampilkan(json) {
    const data  = json.data;
    const type  = json.type  || json.status;
    const isOk  = json.status === 'success';
    const isWarn= json.status === 'warning';

    // Style tiket card
    let cardClass, iconClass, titleTxt, subTxt;

    if (isOk) {
        cardClass = 'sp-status-success';
        iconClass = 'bi-check-lg';
        titleTxt  = 'Tiket Valid';
        subTxt    = 'Tiket berhasil di-scan';
        flashCamera('success');
        incrCounter('statScan', 1);
    } else if (isWarn || type === 'already_used') {
        cardClass = 'sp-status-warning';
        iconClass = 'bi-exclamation-triangle';
        titleTxt  = 'Perhatian';
        subTxt    = json.message;
        flashCamera('warning');
    } else {
        cardClass = 'sp-status-error';
        iconClass = 'bi-x-lg';
        titleTxt  = 'Tidak Valid';
        subTxt    = json.message;
        flashCamera('error');
    }

    // Update header card
    const card = document.getElementById('tiketCard');
    card.className = 'sp-tiket-card ' + cardClass;
    document.getElementById('tcIcon').className     = 'bi ' + iconClass;
    document.getElementById('tcTitle').textContent  = titleTxt;
    document.getElementById('tcSubtitle').textContent = subTxt;

    // Isi detail
    const detail = document.getElementById('tcDetail');
    detail.innerHTML = '';

    if (data) {
        currentKode = data.kode_booking;

        buildDetail(detail, [
            { l: 'Kode Booking',  v: data.kode_booking },
            { l: 'Penumpang',     v: data.nama_penumpang },
            { l: 'No. HP',        v: data.no_hp },
            '---',
            { l: 'Rute',          v: data.jadwal.rute_asal + ' → ' + data.jadwal.rute_tujuan },
            { l: 'Kapal',         v: data.jadwal.kapal },
            { l: 'Tanggal',       v: data.jadwal.tanggal },
            { l: 'Jam',           v: data.jadwal.jam },
            '---',
            { l: 'Jumlah Tiket',  v: data.jumlah_tiket + ' tiket' },
            { l: 'Total Bayar',   v: data.total_harga },
        ]);

        if (data.sudah_digunakan && data.digunakan_pada) {
            detail.appendChild(makeDivider());
            buildDetail(detail, [
                { l: 'Digunakan Pada', v: data.digunakan_pada, color: 'var(--warning)' },
            ]);
        }

        // Isi area aksi berdasarkan status pembayaran
        renderActionArea(data);
    } else {
        currentKode = '';
        document.getElementById('actionArea').innerHTML = renderResetBtn();
    }

    setState('result');
}

// ============================================================
// RENDER ACTION AREA — inti fitur ini
// ============================================================
function renderActionArea(data) {
    const area = document.getElementById('actionArea');
    const status = data.status_pembayaran;

    let html = '';

    if (status === 'belum_bayar') {
        // TOMBOL UTAMA: Tandai Sudah Dibayar
        html += `
        <div style="margin-bottom:10px;padding:10px 14px;background:var(--warning-light);border-radius:8px;font-size:.78rem;color:#92400E;display:flex;align-items:center;gap:8px;">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>Pembayaran belum dikonfirmasi. Pastikan penumpang sudah membayar di loket.</span>
        </div>
        <button class="sp-btn-pay" id="btnPay" onclick="tandaiBayar()">
            <i class="bi bi-cash-coin"></i>
            Tandai Sudah Dibayar
        </button>`;

    } else if (status === 'sudah_bayar') {
        // Sudah bayar
        html += `
        <div class="sp-status-badge lunas">
            <i class="bi bi-check-circle-fill" style="font-size:1.1rem;"></i>
            <span>Pembayaran Lunas — Siap Boarding</span>
        </div>`;

    } else if (data.sudah_digunakan) {
        // Sudah digunakan
        html += `
        <div class="sp-status-badge digunakan">
            <i class="bi bi-exclamation-triangle-fill" style="font-size:1.1rem;"></i>
            <span>Tiket Sudah Digunakan Sebelumnya</span>
        </div>`;

    } else if (status === 'dibatalkan') {
        // Dibatalkan
        html += `
        <div class="sp-status-badge batal">
            <i class="bi bi-x-circle-fill" style="font-size:1.1rem;"></i>
            <span>Tiket Ini Telah Dibatalkan</span>
        </div>`;
    }

    // Tombol scan lagi selalu ada
    html += `<button class="sp-btn-reset" onclick="resetHasil()">
        <i class="bi bi-arrow-counterclockwise"></i> Scan Tiket Berikutnya
    </button>`;

    area.innerHTML = html;
}

// ============================================================
// TANDAI BAYAR
// ============================================================
async function tandaiBayar() {
    if (!currentKode) return;

    const btn = document.getElementById('btnPay');
    if (!btn) return;

    // Disable tombol + loading
    btn.disabled = true;
    btn.innerHTML = `
        <span style="width:16px;height:16px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spSpin .7s linear infinite;display:inline-block;"></span>
        Memproses...
    `;

    try {
        const res  = await post(URL_MARK_PAY, { kode_booking: currentKode });
        const json = await res.json();

        if (json.status === 'success' || json.status === 'info') {
            // Berhasil — update UI
            toast(json.message, 'success');
            beep(880);
            beep(1100, 150);

            // Update action area langsung
            const area = document.getElementById('actionArea');
            area.innerHTML = `
                <div class="sp-status-badge lunas" style="animation:spFadeIn .3s ease;">
                    <i class="bi bi-check-circle-fill" style="font-size:1.1rem;"></i>
                    <span>Pembayaran Lunas — Siap Boarding</span>
                </div>
                <button class="sp-btn-reset" style="margin-top:10px;" onclick="resetHasil()">
                    <i class="bi bi-arrow-counterclockwise"></i> Scan Tiket Berikutnya
                </button>
            `;

            // Update header card ke success
            const card = document.getElementById('tiketCard');
            card.className = 'sp-tiket-card sp-status-success';
            document.getElementById('tcIcon').className = 'bi bi-check-circle-fill';
            document.getElementById('tcTitle').textContent    = 'Lunas & Boarding';
            document.getElementById('tcSubtitle').textContent = 'Pembayaran berhasil dikonfirmasi';

            // Update counter
            incrCounter('statBayar', 1);
            incrCounter('statBelum', -1);

            // Tambah ke riwayat
            if (json.data) tambahRiwayat(json.data, true);

        } else {
            toast(json.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cash-coin"></i> Tandai Sudah Dibayar';
        }

    } catch(e) {
        toast('Gagal terhubung ke server.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cash-coin"></i> Tandai Sudah Dibayar';
    }
}

// ============================================================
// HELPERS
// ============================================================
function setState(s) {
    ['stateIdle','stateLoading','stateResult'].forEach(id => {
        document.getElementById(id).style.display = 'none';
    });
    const map = { idle:'stateIdle', loading:'stateLoading', result:'stateResult' };
    if (map[s]) {
        const el = document.getElementById(map[s]);
        el.style.display = s === 'loading' ? 'flex' : 'block';
    }
}

function resetHasil() {
    setState('idle');
    document.getElementById('manualInput').value = '';
    currentKode = '';
    lastScanned = '';
}

function buildDetail(container, rows) {
    rows.forEach(row => {
        if (row === '---') { container.appendChild(makeDivider()); return; }
        const el = document.createElement('div');
        el.className = 'sp-detail-row';
        el.innerHTML = `
            <span class="dr-label">${row.l}</span>
            <span class="dr-val" style="${row.color ? 'color:'+row.color+';' : ''}">${row.v}</span>
        `;
        container.appendChild(el);
    });
}

function makeDivider() {
    const d = document.createElement('div');
    d.className = 'sp-detail-divider';
    return d;
}

function renderResetBtn() {
    return `<button class="sp-btn-reset" onclick="resetHasil()">
        <i class="bi bi-arrow-counterclockwise"></i> Scan Tiket Berikutnya
    </button>`;
}

function flashCamera(type) {
    const wrap = document.getElementById('cameraWrap');
    const cls  = { success: 'flash-success', error: 'flash-error', warning: 'flash-warning' };
    wrap.classList.add(cls[type] || 'flash-success');
    setTimeout(() => wrap.classList.remove(cls[type]), 1200);
}

function setScanBadge(aktif) {
    const badge = document.getElementById('scanStatus');
    const dot   = document.getElementById('spPulse');
    const txt   = document.getElementById('scanStatusText');
    if (aktif) {
        badge.classList.add('aktif');
        dot.classList.add('aktif');
        txt.textContent = 'Kamera aktif';
    } else {
        badge.classList.remove('aktif');
        dot.classList.remove('aktif');
        txt.textContent = 'Kamera mati';
    }
}

function incrCounter(id, n) {
    const el = document.getElementById(id);
    if (!el) return;
    const cur = parseInt(el.textContent) || 0;
    el.textContent = Math.max(0, cur + n);
}

function tambahRiwayat(data, lunas) {
    // Hapus placeholder jika ada
    const empty = document.getElementById('riwayatEmpty');
    if (empty) empty.remove();

    const list = document.getElementById('riwayatList');
    const item = document.createElement('div');
    item.className = 'sp-riwayat-item';
    item.style.animation = 'spFadeIn .35s ease';
    const now = new Date();
    const jam = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');

    item.innerHTML = `
        <div class="sp-riwayat-dot" style="background:${lunas ? 'var(--accent)' : 'var(--warning)'};"></div>
        <div style="flex:1;min-width:0;">
            <div class="sp-riwayat-name">${data.nama_penumpang}</div>
            <div class="sp-riwayat-code">${data.kode_booking} · ${data.jadwal?.rute_asal} → ${data.jadwal?.rute_tujuan}</div>
        </div>
        <div style="text-align:right;">
            <div class="sp-riwayat-time">${jam}</div>
            <div style="font-size:.65rem;font-weight:700;color:${lunas ? '#15803D' : '#92400E'};">${lunas ? 'LUNAS' : 'BLM BAYAR'}</div>
        </div>
    `;
    list.insertBefore(item, list.firstChild);

    // Update label
    const label = document.getElementById('riwayatLabel');
    const count = list.querySelectorAll('.sp-riwayat-item').length;
    label.textContent = count + ' tiket';
}

async function post(url, body) {
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
        },
        body: JSON.stringify(body),
    });
}

function toast(msg, type = 'info') {
    const colors = { info:'#0EA5E9', success:'#22C55E', error:'#EF4444', warning:'#F59E0B' };
    const t = document.createElement('div');
    t.style.cssText = `
        position:fixed;bottom:24px;right:24px;z-index:9999;
        background:white;border-left:4px solid ${colors[type]||colors.info};
        padding:13px 18px;border-radius:10px;max-width:340px;
        box-shadow:0 8px 30px rgba(0,0,0,.12);
        font-size:.875rem;font-weight:500;
        animation:spFadeIn .3s ease;
        display:flex;align-items:center;gap:10px;
    `;
    const icons = { success:'check-circle-fill', error:'x-circle-fill', warning:'exclamation-triangle-fill', info:'info-circle-fill' };
    t.innerHTML = `<i class="bi bi-${icons[type]||'info-circle-fill'}" style="color:${colors[type]};font-size:1.1rem;flex-shrink:0;"></i>${msg}`;
    document.body.appendChild(t);
    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transition = 'opacity .3s';
        setTimeout(() => t.remove(), 300);
    }, 3500);
}

function beep(freq = 880, delay = 0) {
    setTimeout(() => {
        try {
            const ctx  = new (window.AudioContext || window.webkitAudioContext)();
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = freq;
            gain.gain.setValueAtTime(.25, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + .18);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + .18);
        } catch(e) {}
    }, delay);
}
</script>

<style>
@keyframes spFadeIn {
    from { opacity:0; transform:translateY(-6px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>
@endpush
