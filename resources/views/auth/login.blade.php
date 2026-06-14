<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Sampan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0EA5E9; --primary-dark: #0369A1; --primary-light: #E0F2FE;
            --bg: #F8FAFC; --surface: #fff; --border: #E2E8F0;
            --text-primary: #0F172A; --text-secondary: #64748B; --text-muted: #94A3B8;
            --danger: #EF4444; --danger-light: #FEE2E2;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            min-height: 100vh; display: flex; -webkit-font-smoothing: antialiased;
        }
        h1,h2,h3,h4 { font-family: 'Poppins', sans-serif; font-weight: 700; }

        /* LEFT PANEL */
        .left-panel {
            flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 60px;
            background: linear-gradient(160deg, #0F172A 0%, #0C4A6E 55%, #075985 100%);
            position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230EA5E9' fill-opacity='0.05'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .left-brand { position: relative; z-index: 1; margin-bottom: 52px; }
        .left-logo {
            width: 48px; height: 48px; border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.4rem; margin-bottom: 14px;
            box-shadow: 0 8px 24px rgba(14,165,233,.4);
        }
        .left-brand h1 { font-size: 2.2rem; color: white; font-weight: 800; line-height: 1.1; }
        .left-brand h1 span { color: var(--primary); }
        .left-brand p { color: rgba(255,255,255,.6); margin-top: 10px; font-size: .95rem; line-height: 1.65; }
        .left-features { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 18px; }
        .left-feat {
            display: flex; align-items: center; gap: 14px;
            color: rgba(255,255,255,.8); font-size: .9rem;
        }
        .left-feat-icon {
            width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
            background: rgba(14,165,233,.15); border: 1px solid rgba(14,165,233,.25);
            display: flex; align-items: center; justify-content: center;
            color: var(--primary); font-size: .95rem;
        }
        .left-ship {
            position: absolute; bottom: -20px; right: -20px;
            font-size: 16rem; color: rgba(255,255,255,.03);
            pointer-events: none;
        }

        /* RIGHT PANEL */
        .right-panel {
            width: 480px; min-height: 100vh; display: flex; flex-direction: column;
            justify-content: center; padding: 60px 52px;
            background: var(--surface);
        }
        .login-header { margin-bottom: 36px; }
        .login-header h2 { font-size: 1.6rem; font-weight: 800; margin-bottom: 6px; color: var(--text-primary); }
        .login-header p { color: var(--text-secondary); font-size: .9rem; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; margin-bottom: 6px; font-size: .875rem; font-weight: 600; color: var(--text-primary); }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--border); border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: .9rem;
            color: var(--text-primary); background: var(--surface);
            transition: all .2s; outline: none;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(14,165,233,.12); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: .78rem; color: var(--danger); margin-top: 4px; }

        .input-wrapper { position: relative; }
        .input-icon {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: .95rem;
        }
        .input-wrapper .form-control { padding-left: 38px; }
        .input-toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            border: none; background: none; cursor: pointer; color: var(--text-muted);
            padding: 4px; font-size: .95rem; transition: color .2s;
        }
        .input-toggle:hover { color: var(--primary); }

        .btn-login {
            width: 100%; padding: 13px; border-radius: 10px;
            background: var(--primary); color: white; border: none;
            font-family: 'Inter', sans-serif; font-size: .95rem; font-weight: 700;
            cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 14px rgba(14,165,233,.35);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(14,165,233,.4); }
        .btn-login:active { transform: translateY(0); }

        .alert-error {
            padding: 12px 16px; background: var(--danger-light); border: 1px solid #FECACA;
            border-radius: 10px; color: #991B1B; font-size: .875rem; font-weight: 500;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }
        .login-footer {
            margin-top: 32px; text-align: center;
            font-size: .8rem; color: var(--text-muted);
        }
        .login-footer a { color: var(--primary); font-weight: 600; }

        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 28px; }
        }
    </style>
</head>
<body>

{{-- LEFT PANEL --}}
<div class="left-panel">
    <div class="left-brand">
        <div class="left-logo"><i class="bi bi-water"></i></div>
        <h1>Sam<span>pan</span><br>Admin Panel</h1>
        <p>Kelola tiket kapal penyeberangan Sleko–Kampung Laut dengan mudah dan efisien.</p>
    </div>
    <div class="left-features">
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-speedometer2"></i></div>
            <div>Dashboard real-time & statistik booking</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-ticket-perforated"></i></div>
            <div>Manajemen booking & status pembayaran</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-file-earmark-pdf"></i></div>
            <div>Export laporan PDF otomatis</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-shield-check"></i></div>
            <div>Anti double booking berbasis transaksi</div>
        </div>
    </div>
    <i class="bi bi-ship left-ship"></i>
</div>

{{-- RIGHT PANEL --}}
<div class="right-panel">
    <div class="login-header">
        <h2>Selamat Datang 👋</h2>
        <p>Masuk ke panel admin untuk mengelola sistem Sampan.</p>
    </div>

    @if($errors->any())
    <div class="alert-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ $errors->first() }}
    </div>
    @endif

    @if(session('status'))
    <div style="padding:12px 16px;background:var(--primary-light);border-radius:10px;color:var(--primary-dark);font-size:.875rem;margin-bottom:20px;">
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <div class="input-wrapper">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" id="email"
                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       placeholder="admin@sampan.id"
                       value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">
                Password
            </label>
            <div class="input-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" id="password"
                       class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="Masukkan password" required autocomplete="current-password">
                <button type="button" class="input-toggle" onclick="togglePass()" id="toggleBtn">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:.875rem;color:var(--text-secondary);">
                <input type="checkbox" name="remember" style="width:16px;height:16px;accent-color:var(--primary);cursor:pointer;">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-login" id="loginBtn">
            <i class="bi bi-arrow-right-circle"></i>
            Masuk ke Dashboard
        </button>
    </form>

    <div class="login-footer">
        <p>Kembali ke website? <a href="{{ route('beranda') }}">Halaman Publik</a></p>
        <p style="margin-top:16px;">© {{ date('Y') }} Sampan — Sistem Tiket Kapal Penyeberangan</p>
    </div>
</div>

<script>
function togglePass() {
    const pass = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pass.type === 'password') {
        pass.type = 'text'; icon.className = 'bi bi-eye-slash';
    } else {
        pass.type = 'password'; icon.className = 'bi bi-eye';
    }
}
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:16px;height:16px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Masuk...';
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>

</body>
</html>
