<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Sampan Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* =============================================
           DESIGN TOKENS (same as public)
        ============================================= */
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
            --sidebar-w:     256px;
            --topbar-h:      64px;
            --radius-sm:     8px;
            --radius:        12px;
            --radius-lg:     16px;
            --shadow-sm:     0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow:        0 4px 16px rgba(0,0,0,.07), 0 2px 6px rgba(0,0,0,.04);
            --shadow-lg:     0 12px 40px rgba(0,0,0,.1), 0 4px 12px rgba(0,0,0,.05);
            --transition:    all .2s cubic-bezier(.4,0,.2,1);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-primary); -webkit-font-smoothing: antialiased; display: flex; min-height: 100vh; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; font-weight: 700; line-height: 1.3; }
        a { color: inherit; text-decoration: none; }

        /* =============================================
           SIDEBAR
        ============================================= */
        .sidebar {
            width: var(--sidebar-w); min-height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            position: fixed; top: 0; left: 0;
            z-index: 200; display: flex; flex-direction: column;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
        }
        .sidebar-brand {
            padding: 20px 20px 16px;
            display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo {
            width: 36px; height: 36px; border-radius: 10px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1rem;
            box-shadow: 0 4px 12px rgba(14,165,233,.35);
        }
        .sidebar-brand-text { font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 1.2rem; color: var(--text-primary); }
        .sidebar-brand-text span { color: var(--primary); }
        .sidebar-brand-badge {
            margin-left: auto; font-size: .65rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .5px; color: var(--text-muted);
            background: var(--bg); padding: 2px 8px; border-radius: 999px;
            border: 1px solid var(--border);
        }

        .sidebar-section {
            padding: 20px 12px 6px;
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--text-muted);
        }
        .sidebar-nav { padding: 0 12px; flex: 1; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            font-size: .875rem; font-weight: 500; color: var(--text-secondary);
            transition: var(--transition); cursor: pointer; margin-bottom: 2px;
            white-space: nowrap;
        }
        .nav-item:hover { color: var(--primary); background: var(--primary-light); }
        .nav-item.active {
            color: var(--primary); background: var(--primary-light);
            font-weight: 600;
        }
        .nav-item .nav-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .95rem; flex-shrink: 0;
            background: transparent; transition: var(--transition);
        }
        .nav-item.active .nav-icon { background: white; box-shadow: var(--shadow-sm); color: var(--primary); }
        .nav-item:hover .nav-icon { background: white; }
        .nav-item .nav-badge {
            margin-left: auto; background: var(--danger); color: white;
            font-size: .65rem; font-weight: 700; padding: 2px 7px;
            border-radius: 999px; min-width: 20px; text-align: center;
        }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--border);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: var(--radius-sm);
            transition: var(--transition);
        }
        .sidebar-user:hover { background: var(--bg); }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: .85rem; font-weight: 700;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: .83rem; font-weight: 600; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role { font-size: .72rem; color: var(--text-muted); }

        /* =============================================
           MAIN CONTENT
        ============================================= */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1; display: flex; flex-direction: column; min-height: 100vh;
        }

        /* =============================================
           TOPBAR
        ============================================= */
        .topbar {
            height: var(--topbar-h); background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center; padding: 0 28px;
            gap: 16px;
        }
        .topbar-menu-btn {
            display: none; border: none; background: none; cursor: pointer;
            padding: 8px; border-radius: 8px; color: var(--text-secondary); font-size: 1.2rem;
        }
        .topbar-breadcrumb { display: flex; align-items: center; gap: 8px; flex: 1; }
        .topbar-breadcrumb .page-name { font-family: 'Poppins', sans-serif; font-size: 1rem; font-weight: 700; color: var(--text-primary); }
        .topbar-breadcrumb .sep { color: var(--text-muted); font-size: .85rem; }
        .topbar-breadcrumb .parent { font-size: .82rem; color: var(--text-muted); }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }
        .topbar-icon-btn {
            width: 36px; height: 36px; border: 1.5px solid var(--border);
            border-radius: var(--radius-sm); background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary); font-size: .95rem; cursor: pointer; transition: var(--transition);
        }
        .topbar-icon-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
        .topbar-divider { width: 1px; height: 28px; background: var(--border); }

        /* =============================================
           CONTENT AREA
        ============================================= */
        .content { padding: 28px; flex: 1; }
        .page-header { margin-bottom: 28px; }
        .page-header-inner { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .page-title { font-size: 1.4rem; font-weight: 800; color: var(--text-primary); margin-bottom: 4px; }
        .page-subtitle { font-size: .875rem; color: var(--text-secondary); }

        /* =============================================
           BUTTONS (admin context)
        ============================================= */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-weight: 600;
            font-size: .875rem; cursor: pointer; border: none;
            transition: var(--transition); white-space: nowrap; line-height: 1;
        }
        .btn-primary { background: var(--primary); color: white; box-shadow: 0 2px 8px rgba(14,165,233,.3); }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-ghost { background: var(--bg); color: var(--text-secondary); border: 1.5px solid var(--border); }
        .btn-ghost:hover { background: var(--border-light); color: var(--text-primary); }
        .btn-danger { background: var(--danger); color: white; box-shadow: 0 2px 8px rgba(239,68,68,.3); }
        .btn-danger:hover { background: #DC2626; }
        .btn-warning { background: var(--warning); color: white; box-shadow: 0 2px 8px rgba(245,158,11,.3); }
        .btn-warning:hover { background: #D97706; }
        .btn-success { background: var(--accent); color: white; }
        .btn-success:hover { background: #16A34A; }
        .btn-sm { padding: 7px 14px; font-size: .8rem; border-radius: 8px; }
        .btn-icon { padding: 9px; aspect-ratio: 1; }
        .btn:disabled { opacity: .55; cursor: not-allowed; }

        /* =============================================
           CARD
        ============================================= */
        .card { background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); overflow: hidden; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3, .card-header h4, .card-header h5 { font-size: 1rem; font-weight: 600; margin: 0; }
        .card-body { padding: 24px; }
        .card-footer { padding: 16px 24px; border-top: 1px solid var(--border); background: var(--bg); }

        /* =============================================
           STAT CARD
        ============================================= */
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 22px 24px;
            display: flex; align-items: flex-start; justify-content: space-between;
            box-shadow: var(--shadow-sm); transition: var(--transition);
        }
        .stat-card:hover { box-shadow: var(--shadow); transform: translateY(-2px); }
        .stat-label { font-size: .8rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; }
        .stat-value { font-family: 'Poppins', sans-serif; font-size: 1.9rem; font-weight: 800; color: var(--text-primary); line-height: 1; margin-bottom: 6px; }
        .stat-sub { font-size: .78rem; color: var(--text-secondary); }
        .stat-icon {
            width: 46px; height: 46px; border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }

        /* =============================================
           TABLE
        ============================================= */
        .table-wrapper { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .table thead th {
            padding: 12px 18px; text-align: left;
            font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .7px;
            color: var(--text-muted); background: var(--bg);
            border-bottom: 1px solid var(--border); white-space: nowrap;
        }
        .table tbody td { padding: 14px 18px; border-bottom: 1px solid var(--border-light); vertical-align: middle; }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr { transition: background .12s; }
        .table tbody tr:hover { background: var(--bg); }

        /* =============================================
           BADGE
        ============================================= */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 999px; font-size: .72rem; font-weight: 600; }
        .badge-primary  { background: var(--primary-light); color: var(--primary-dark); }
        .badge-success  { background: var(--accent-light);  color: #15803D; }
        .badge-warning  { background: var(--warning-light); color: #92400E; }
        .badge-danger   { background: var(--danger-light);  color: #991B1B; }
        .badge-neutral  { background: var(--border-light);  color: var(--text-secondary); }

        /* =============================================
           FORM
        ============================================= */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 6px; font-size: .875rem; font-weight: 500; color: var(--text-primary); }
        .form-label .req { color: var(--danger); margin-left: 2px; }
        .form-control, .form-select {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid var(--border); border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif; font-size: .875rem;
            color: var(--text-primary); background: var(--surface);
            transition: var(--transition); outline: none;
            appearance: none; -webkit-appearance: none;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(14,165,233,.12); }
        .form-control.is-invalid, .form-select.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: .78rem; color: var(--danger); margin-top: 5px; }
        .form-select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 12px center; padding-right: 40px;
        }
        .alert { padding: 14px 18px; border-radius: var(--radius); font-size: .875rem; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px; }
        .alert-danger  { background: var(--danger-light);  color: #991B1B; border: 1px solid #FECACA; }
        .alert-success { background: var(--accent-light);  color: #15803D; border: 1px solid #BBF7D0; }
        .alert ul { padding-left: 16px; margin: 0; }

        /* =============================================
           PAGINATION
        ============================================= */
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; }
        .pagination .page-item .page-link {
            display: flex; align-items: center; justify-content: center;
            min-width: 36px; height: 36px; padding: 0 8px;
            border-radius: var(--radius-sm); font-size: .875rem; font-weight: 500;
            color: var(--text-secondary); border: 1.5px solid var(--border);
            background: var(--surface); transition: var(--transition);
        }
        .pagination .page-item .page-link:hover { border-color: var(--primary); color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); color: white; border-color: var(--primary); }
        .pagination .page-item.disabled .page-link { opacity: .4; pointer-events: none; }

        /* =============================================
           FILTER BAR
        ============================================= */
        .filter-bar {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 18px 20px; margin-bottom: 20px;
        }
        .filter-bar form { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; }
        .filter-bar .filter-field { display: flex; flex-direction: column; gap: 5px; min-width: 160px; flex: 1; }
        .filter-bar .filter-field label { font-size: .78rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .5px; }
        .filter-actions { display: flex; gap: 8px; align-items: flex-end; }

        /* =============================================
           MISC
        ============================================= */
        .section-divider { height: 1px; background: var(--border); margin: 0; }
        .grid-4 { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2,1fr); gap: 20px; }
        @media(max-width:1200px) { .grid-4 { grid-template-columns: repeat(2,1fr); } }
        @media(max-width:768px) {
            .grid-4,.grid-3,.grid-2 { grid-template-columns: 1fr; }
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .topbar-menu-btn { display: flex; }
            .content { padding: 16px; }
        }
        .empty-state { text-align: center; padding: 56px 24px; }
        .empty-state .empty-icon { font-size: 3rem; color: var(--text-muted); margin-bottom: 14px; opacity: .4; }
        .empty-state p { color: var(--text-muted); font-size: .9rem; }
        .tag { display: inline-flex; align-items: center; gap: 4px; padding: 2px 10px; background: var(--bg); border: 1px solid var(--border); border-radius: 999px; font-size: .78rem; color: var(--text-secondary); }
        code.booking-code { font-family: 'Courier New', monospace; background: var(--bg); border: 1px solid var(--border); padding: 2px 8px; border-radius: 6px; font-size: .8rem; color: var(--primary-dark); }

        /* Overlay for mobile sidebar */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.35); z-index: 150; }
        .sidebar-overlay.show { display: block; }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo"><i class="bi bi-water"></i></div>
        <div class="sidebar-brand-text">Sam<span>pan</span></div>
        <span class="sidebar-brand-badge">Admin</span>
    </div>

    <div class="sidebar-nav">
        <div class="sidebar-section">Utama</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
            Dashboard
        </a>

        <div class="sidebar-section" style="margin-top:8px;">Manajemen</div>

        <a href="{{ route('admin.kapal.index') }}" class="nav-item {{ request()->routeIs('admin.kapal.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-ship"></i></span>
            Kapal
        </a>

        <a href="{{ route('admin.jadwal.index') }}" class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-calendar3"></i></span>
            Jadwal
        </a>

        <a href="{{ route('admin.tarif.index') }}" class="nav-item {{ request()->routeIs('admin.tarif.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-tags"></i></span>
            Tarif
        </a>

        <div class="sidebar-section" style="margin-top:8px;">Transaksi</div>

        <a href="{{ route('admin.booking.index') }}" class="nav-item {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-ticket-perforated"></i></span>
            Data Booking
        </a>

        <a href="{{ route('admin.laporan.index') }}" class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-file-earmark-bar-graph"></i></span>
            Laporan
        </a>

        <div class="sidebar-section" style="margin-top:8px;">Operasional</div>

        <a href="{{ route('admin.scan-tiket.index') }}" class="nav-item {{ request()->routeIs('admin.scan-tiket.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-qr-code-scan"></i></span>
            Scan Tiket
        </a>

        <div class="sidebar-section" style="margin-top:8px;">Lainnya</div>

        <a href="{{ route('beranda') }}" target="_blank" class="nav-item">
            <span class="nav-icon"><i class="bi bi-globe2"></i></span>
            Lihat Website
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="user-role">Administrator</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin-left:auto;">
                @csrf
                <button type="submit" style="border:none;background:none;cursor:pointer;padding:6px;border-radius:6px;color:var(--text-muted);font-size:1rem;transition:var(--transition);" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- MAIN --}}
<div class="main" id="mainContent">

    {{-- TOPBAR --}}
    <header class="topbar">
        <button class="topbar-menu-btn" onclick="openSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-breadcrumb">
            <span class="parent">Sampan Admin</span>
            <span class="sep"><i class="bi bi-chevron-right" style="font-size:.7rem;"></i></span>
            <span class="page-name">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('beranda') }}" target="_blank" class="topbar-icon-btn" title="Lihat Website">
                <i class="bi bi-globe2"></i>
            </a>
            <div class="topbar-divider"></div>
            <div style="font-size:.8rem;color:var(--text-secondary);font-weight:500;">{{ now()->translatedFormat('d M Y') }}</div>
        </div>
    </header>

    {{-- FLASH --}}
    @if(session('success'))
    <div style="padding: 16px 28px 0;">
        <div class="alert alert-success" style="animation: fadeIn .3s ease;">
            <i class="bi bi-check-circle-fill" style="flex-shrink:0;font-size:1rem;"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" style="margin-left:auto;border:none;background:none;cursor:pointer;color:inherit;opacity:.7;font-size:1.1rem;">&times;</button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div style="padding: 16px 28px 0;">
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill" style="flex-shrink:0;font-size:1rem;"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    {{-- CONTENT --}}
    <main class="content">
        @yield('content')
    </main>
</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
</script>
@stack('scripts')
</body>
</html>
