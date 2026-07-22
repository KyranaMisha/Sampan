<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sampan') — Tiket Kapal Penyeberangan</title>
    <meta name="description" content="Booking tiket kapal penyeberangan Sleko–Kampung Laut secara online">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <style>
        :root {
            --primary:       #0EA5E9;
            --primary-dark:  #0369A1;
            --primary-light: #E0F2FE;
            --accent:        #22C55E;
            --accent-light:  #DCFCE7;
            --bg:            #F8FAFC;
            --surface:       #FFFFFF;
            --border:        #E2E8F0;
            --border-light:  #F1F5F9;
            --text-primary:  #0F172A;
            --text-secondary:#64748B;
            --text-muted:    #94A3B8;
            --danger:        #EF4444;
            --danger-light:  #FEE2E2;
            --warning:       #F59E0B;
            --warning-light: #FEF3C7;
            --radius-sm:     8px;
            --radius:        12px;
            --radius-lg:     16px;
            --radius-xl:     20px;
            --shadow-sm:     0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow:        0 4px 16px rgba(0,0,0,.07), 0 2px 6px rgba(0,0,0,.04);
            --shadow-lg:     0 12px 40px rgba(0,0,0,.1), 0 4px 12px rgba(0,0,0,.05);
            --transition:    all .2s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; font-weight: 700; line-height: 1.3; }
        a { color: inherit; text-decoration: none; }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 64px; display: flex; align-items: center;
            transition: var(--transition);
        }
        .navbar-inner {
            max-width: 1200px; margin: 0 auto; width: 100%;
            padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 10px;
            font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 1.35rem;
        }
        .brand-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1rem;
            box-shadow: 0 4px 12px rgba(14,165,233,.35);
        }
        .brand-dot { color: var(--primary); }
        .navbar-nav { display: flex; align-items: center; gap: 4px; list-style: none; }
        .nav-link {
            padding: 8px 14px; border-radius: var(--radius-sm);
            font-size: .875rem; font-weight: 500; color: var(--text-secondary);
            transition: var(--transition);
            display: flex; align-items: center; gap: 6px;
        }
        .nav-link:hover  { color: var(--primary); background: var(--primary-light); }
        .nav-link.active { color: var(--primary); background: var(--primary-light); font-weight: 600; }
        .hamburger {
            display: none; border: none; background: none; cursor: pointer;
            padding: 8px; border-radius: 8px; color: var(--text-primary); font-size: 1.3rem;
        }
        .mobile-menu {
            display: none; position: fixed; top: 64px; left: 0; right: 0; z-index: 99;
            background: var(--surface); border-bottom: 1px solid var(--border);
            padding: 12px 24px 20px; box-shadow: var(--shadow);
        }
        .mobile-menu.open  { display: block; }
        .mobile-menu .nav-link { padding: 12px 14px; font-size: .95rem; display: flex; }

        /* ===== FLASH ===== */
        .flash-container {
            position: fixed; top: 76px; right: 24px; z-index: 200; max-width: 380px;
        }
        .flash {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 18px; border-radius: var(--radius);
            box-shadow: var(--shadow-lg); margin-bottom: 10px;
            background: var(--surface); border: 1px solid var(--border);
            animation: slideIn .3s ease;
        }
        .flash.success { border-left: 3px solid var(--accent); }
        .flash.error   { border-left: 3px solid var(--danger); }
        .flash-icon { font-size: 1.1rem; flex-shrink: 0; }
        .flash.success .flash-icon { color: var(--accent); }
        .flash.error   .flash-icon { color: var(--danger); }
        .flash-msg     { font-size: .875rem; font-weight: 500; }
        .flash-close   { margin-left: auto; border: none; background: none; color: var(--text-muted); cursor: pointer; }
        @keyframes slideIn { from { opacity:0; transform:translateX(30px); } to { opacity:1; transform:translateX(0); } }

        /* ===== PAGE BODY ===== */
        .page-body { padding-top: 64px; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 22px; border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-weight: 600;
            font-size: .875rem; cursor: pointer; border: none;
            transition: var(--transition); white-space: nowrap; line-height: 1;
        }
        .btn-primary { background: var(--primary); color: white; box-shadow: 0 2px 8px rgba(14,165,233,.3); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-outline { background: transparent; color: var(--primary); border: 1.5px solid var(--primary); }
        .btn-outline:hover { background: var(--primary-light); }
        .btn-ghost { background: var(--bg); color: var(--text-secondary); border: 1.5px solid var(--border); }
        .btn-ghost:hover { background: var(--border-light); color: var(--text-primary); }
        .btn-success { background: var(--accent); color: white; }
        .btn-success:hover { background: #16A34A; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #DC2626; }
        .btn-sm { padding: 7px 14px; font-size: .8rem; border-radius: 8px; }
        .btn-lg { padding: 14px 32px; font-size: 1rem; border-radius: var(--radius); }
        .btn:disabled { opacity: .55; cursor: not-allowed; transform: none !important; }

        /* ===== BADGE ===== */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; font-size: .72rem; font-weight: 600; }
        .badge-primary { background: var(--primary-light); color: var(--primary-dark); }
        .badge-success  { background: var(--accent-light);  color: #15803D; }
        .badge-warning  { background: var(--warning-light); color: #92400E; }
        .badge-danger   { background: var(--danger-light);  color: #991B1B; }
        .badge-neutral  { background: var(--border-light);  color: var(--text-secondary); }

        /* ===== CARD ===== */
        .card { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); overflow: hidden; }
        .card-body   { padding: 24px; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-footer { padding: 16px 24px; border-top: 1px solid var(--border); background: var(--bg); }

        /* ===== FORM ===== */
        .form-group { margin-bottom: 20px; }
        .form-label  { display: block; margin-bottom: 6px; font-size: .875rem; font-weight: 500; }
        .form-label .required { color: var(--danger); margin-left: 2px; }
        .form-control, .form-select {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-size: .875rem;
            color: var(--text-primary); background: var(--surface);
            transition: var(--transition); outline: none; appearance: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14,165,233,.12);
        }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: .78rem; color: var(--danger); margin-top: 5px; }
        .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 12px center; padding-right: 40px;
        }
        .alert { padding: 14px 18px; border-radius: var(--radius); font-size: .875rem; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px; }
        .alert-error   { background: var(--danger-light);  color: #991B1B;  border: 1px solid #FECACA; }
        .alert-success { background: var(--accent-light);  color: #15803D;  border: 1px solid #BBF7D0; }
        .alert-info    { background: var(--primary-light); color: var(--primary-dark); border: 1px solid #BAE6FD; }

        /* ===== TABLE ===== */
        .table-wrapper { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .table thead th {
            padding: 12px 18px; text-align: left;
            font-size: .72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .6px; color: var(--text-muted);
            background: var(--bg); border-bottom: 1px solid var(--border);
        }
        .table tbody td { padding: 14px 18px; border-bottom: 1px solid var(--border-light); vertical-align: middle; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: var(--bg); }

        /* ===== PAGINATION — Kecil & Minimalis ===== */
        .pagination {
            display: flex; gap: 4px; align-items: center;
            flex-wrap: wrap; justify-content: center; margin-top: 20px;
        }
        .pagination .page-item .page-link {
            display: flex; align-items: center; justify-content: center;
            min-width: 30px; height: 30px; padding: 0 8px;
            border-radius: 6px; font-size: .78rem; font-weight: 500;
            color: var(--text-secondary); border: 1px solid var(--border);
            background: var(--surface); transition: var(--transition);
        }
        .pagination .page-item .page-link:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
        .pagination .page-item.active .page-link { background: var(--primary); color: white; border-color: var(--primary); font-weight: 600; }
        .pagination .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

        /* ===== LAYOUT ===== */
        .container  { max-width: 1200px; margin: 0 auto; padding: 0 24px; width: 100%; }
        .section    { padding: 80px 0; }
        .section-sm { padding: 48px 0; }
        .grid-2 { display: grid; grid-template-columns: repeat(2,1fr); gap: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 24px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 24px; }
        @media(max-width:1024px) { .grid-4 { grid-template-columns: repeat(2,1fr); } .grid-3 { grid-template-columns: repeat(2,1fr); } }
        @media(max-width:640px)  {
            .grid-2,.grid-3,.grid-4 { grid-template-columns: 1fr; }
            .hamburger { display: flex; align-items: center; }
            .navbar-nav { display: none; }
        }

        /* ===== FOOTER ===== */
        .footer { background: var(--text-primary); color: #94A3B8; padding: 48px 0 24px; }
        .footer-brand    { font-family: 'Poppins',sans-serif; font-weight: 800; font-size: 1.3rem; color: white; margin-bottom: 8px; }
        .footer-divider  { border: none; border-top: 1px solid #1E293B; margin: 32px 0 20px; }
        .footer-bottom   { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }

        /* ===== HERO ===== */
        .hero { background: linear-gradient(135deg, #0F172A 0%, #0C4A6E 50%, #075985 100%); position: relative; overflow: hidden; padding: 96px 0 76px; }
        .hero::before { content:''; position:absolute; inset:0; background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%230EA5E9' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
        .hero-wave    { position:absolute; bottom:-2px; left:0; right:0; height:80px; background:var(--bg); clip-path:ellipse(55% 100% at 50% 100%); }
        .hero-content { position:relative; z-index:1; color:white; }
        .hero-title   { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; line-height:1.15; margin-bottom:20px; }
        .hero-title .highlight { color:var(--primary); display:block; }
        .hero-sub     { font-size:1.05rem; color:rgba(255,255,255,.7); max-width:520px; margin-bottom:32px; line-height:1.7; }
        .hero-badge   { display:inline-flex; align-items:center; gap:8px; background:rgba(14,165,233,.15); border:1px solid rgba(14,165,233,.3); color:#7DD3FC; padding:6px 14px; border-radius:999px; font-size:.8rem; font-weight:600; margin-bottom:18px; }
        .hero-badge .dot { width:6px; height:6px; border-radius:50%; background:var(--primary); animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.2)} }

        /* ===== WEATHER ===== */
        .weather-strip  { background:var(--surface); border-bottom:1px solid var(--border); padding:12px 0; }
        .weather-inner  { display:flex; align-items:center; gap:28px; flex-wrap:wrap; }
        .weather-status { display:flex; align-items:center; gap:8px; padding:5px 14px; border-radius:999px; font-weight:600; font-size:.82rem; }
        .weather-item   { display:flex; align-items:center; gap:8px; font-size:.83rem; }
        .weather-item-val   { font-weight:600; color:var(--text-primary); }
        .weather-item-label { color:var(--text-muted); font-size:.75rem; }
        .weather-update { margin-left:auto; font-size:.72rem; color:var(--text-muted); }

        /* ===== JADWAL CARD ===== */
        .jadwal-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius-lg); padding:20px; transition:var(--transition); cursor:pointer; }
        .jadwal-card:hover { border-color:var(--primary); box-shadow:0 4px 20px rgba(14,165,233,.12); transform:translateY(-2px); }
        .jadwal-time { font-family:'Poppins',sans-serif; font-size:1.8rem; font-weight:700; color:var(--primary); line-height:1; margin-bottom:4px; }
        .jadwal-meta { display:flex; align-items:center; justify-content:space-between; margin-top:14px; padding-top:14px; border-top:1px solid var(--border-light); }
        .seat-dot    { width:8px; height:8px; border-radius:50%; }

        /* ===== FEATURE CARD ===== */
        .feature-card { padding:28px 24px; border-radius:var(--radius-xl); background:var(--surface); border:1px solid var(--border); transition:var(--transition); }
        .feature-card:hover { border-color:var(--primary); box-shadow:0 8px 30px rgba(14,165,233,.08); }
        .feature-icon { width:52px; height:52px; border-radius:var(--radius); display:flex; align-items:center; justify-content:center; font-size:1.3rem; margin-bottom:18px; }

        /* ===== MISC ===== */
        .tag           { display:inline-flex; align-items:center; gap:4px; padding:2px 10px; background:var(--bg); border:1px solid var(--border); border-radius:999px; font-size:.78rem; color:var(--text-secondary); }
        .empty-state   { text-align:center; padding:64px 24px; color:var(--text-muted); }
        .empty-state .empty-icon { font-size:3rem; margin-bottom:16px; opacity:.4; }
        .section-label { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:1.2px; color:var(--primary); margin-bottom:6px; }
    </style>
    @stack('extra-styles')
</head>
<body>

{{-- NAVBAR — hanya Beranda & Jadwal, tanpa link admin --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('beranda') }}" class="navbar-brand">
            <div class="brand-icon"><i class="bi bi-water"></i></div>
            <span>Sam<span class="brand-dot">pan</span></span>
        </a>

        <ul class="navbar-nav">
            <li>
                <a href="{{ route('beranda') }}"
                class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('jadwal') }}"
                class="nav-link {{ request()->routeIs('jadwal') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Jadwal
                </a>
            </li>
            <li>
                <a href="{{ route('tiket.cari') }}"
                class="nav-link {{ request()->routeIs('tiket.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i> Tiket Saya
                </a>
            </li>
        </ul>

        <button class="hamburger"
                onclick="document.querySelector('.mobile-menu').classList.toggle('open')">
            <i class="bi bi-list"></i>
        </button>
    </div>
</nav>

{{-- MOBILE MENU --}}
<div class="mobile-menu">
    <a href="{{ route('beranda') }}"    class="nav-link"><i class="bi bi-house-door"></i> Beranda</a>
    <a href="{{ route('jadwal') }}"     class="nav-link"><i class="bi bi-calendar3"></i> Jadwal</a>
    <a href="{{ route('tiket.cari') }}" class="nav-link"><i class="bi bi-ticket-perforated"></i> Tiket Saya</a>
</div>

{{-- FLASH MESSAGES --}}
<div class="flash-container">
    @if(session('success'))
    <div class="flash success">
        <i class="bi bi-check-circle-fill flash-icon"></i>
        <div class="flash-msg">{{ session('success') }}</div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="bi bi-x"></i>
        </button>
    </div>
    @endif
    @if(session('error') || $errors->has('error'))
    <div class="flash error">
        <i class="bi bi-exclamation-circle-fill flash-icon"></i>
        <div class="flash-msg">{{ session('error') ?? $errors->first('error') }}</div>
        <button class="flash-close" onclick="this.parentElement.remove()">
            <i class="bi bi-x"></i>
        </button>
    </div>
    @endif
</div>

<div class="page-body">
    @yield('content')
</div>

{{-- FOOTER --}}
<footer class="footer">
    <div class="container">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:24px;">
            <div>
                <div class="footer-brand">
                    <i class="bi bi-water" style="color:var(--primary);margin-right:8px;"></i>Sampan
                </div>
                <p style="font-size:.875rem;max-width:300px;line-height:1.65;">
                    Booking tiket kapal penyeberangan Sleko–Kampung Laut secara online.
                </p>
            </div>
            <div>
                <p style="font-weight:600;color:white;margin-bottom:12px;font-size:.875rem;">Navigasi</p>
                <p style="font-size:.82rem;line-height:2.4;">
                    <a href="{{ route('beranda') }}" style="color:#94A3B8;display:block;">Beranda</a>
                    <a href="{{ route('jadwal') }}"  style="color:#94A3B8;display:block;">Jadwal Kapal</a>
                </p>
            </div>
            <div>
                <p style="font-weight:600;color:white;margin-bottom:12px;font-size:.875rem;">Rute</p>
                <p style="font-size:.82rem;line-height:2.2;color:#94A3B8;">
                    Sleko (Cilacap) → Kampung Laut<br>
                    Kampung Laut → Sleko (Cilacap)
                </p>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom">
            <p style="font-size:.8rem;">© {{ date('Y') }} Sampan. Sistem Booking Tiket Kapal Penyeberangan.</p>
            <p style="font-size:.8rem;">Pelabuhan Sleko, Cilacap, Jawa Tengah</p>
        </div>
    </div>
</footer>

<script>
    // Auto-dismiss flash setelah 4.5 detik
    setTimeout(() => {
        document.querySelectorAll('.flash').forEach(el => {
            el.style.transition = 'all .4s ease';
            el.style.opacity    = '0';
            el.style.transform  = 'translateX(30px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 4500);
</script>
@stack('scripts')
</body>
</html>
