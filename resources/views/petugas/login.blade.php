<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas — Sampan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #0EA5E9; --primary-dark: #0369A1; --primary-light: #E0F2FE;
            --accent: #22C55E; --accent-dark: #16A34A; --accent-light: #DCFCE7;
            --bg: #F8FAFC; --surface: #fff; --border: #E2E8F0;
            --text-primary: #0F172A; --text-secondary: #64748B; --text-muted: #94A3B8;
            --danger: #EF4444; --danger-light: #FEE2E2;
            --radius-sm: 8px; --radius: 12px; --radius-lg: 16px; --radius-xl: 20px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
            --shadow: 0 4px 16px rgba(0,0,0,.07);
            --shadow-lg: 0 12px 40px rgba(0,0,0,.1);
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
            background: linear-gradient(160deg, #064E3B 0%, #065F46 50%, #047857 100%);
            position: relative; overflow: hidden;
        }
        .left-panel::before {
            content: ''; position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2322C55E' fill-opacity='0.05'%3E%3Cpath d='M50 50c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10s-10-4.477-10-10 4.477-10 10-10zM10 10c0-5.523 4.477-10 10-10s10 4.477 10 10-4.477 10-10 10c0 5.523-4.477 10-10 10S0 25.523 0 20s4.477-10 10-10z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .left-brand { position: relative; z-index: 1; margin-bottom: 52px; }
        .left-logo {
            width: 48px; height: 48px; border-radius: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.4rem; margin-bottom: 14px;
            box-shadow: 0 8px 24px rgba(34,197,94,.4);
        }
        .left-brand h1 { font-size: 2.2rem; color: white; font-weight: 800; line-height: 1.1; }
        .left-brand h1 span { color: var(--accent); }
        .left-brand p { color: rgba(255,255,255,.6); margin-top: 10px; font-size: .95rem; line-height: 1.65; }
        .left-features { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 18px; }
        .left-feat { display: flex; align-items: center; gap: 14px; color: rgba(255,255,255,.8); font-size: .9rem; }
        .left-feat-icon {
            width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
            background: rgba(34,197,94,.15); border: 1px solid rgba(34,197,94,.25);
            display: flex; align-items: center; justify-content: center;
            color: var(--accent); font-size: .95rem;
        }
        .left-deco {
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
        .login-header .role-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; background: var(--accent-light); color: #15803D;
            border-radius: 999px; font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px; margin-bottom: 14px;
        }
        .login-header h2 { font-size: 1.6rem; font-weight: 800; margin-bottom: 6px; }
        .login-header p { color: var(--text-secondary); font-size: .9rem; }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; margin-bottom: 6px; font-size: .875rem; font-weight: 600; }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--border); border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: .9rem;
            color: var(--text-primary); background: var(--surface);
            transition: all .2s; outline: none;
        }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(34,197,94,.15); }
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
            padding: 4px; font-size: .95rem;
        }
        .input-toggle:hover { color: var(--accent); }

        .btn-login {
            width: 100%; padding: 13px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: white; border: none;
            font-family: 'Inter', sans-serif; font-size: .95rem; font-weight: 700;
            cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 14px rgba(34,197,94,.35);
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(34,197,94,.4); }
        .btn-login:active { transform: translateY(0); }
        .btn-login:disabled { opacity: .6; cursor: not-allowed; }

        .alert-error {
            padding: 12px 16px; background: var(--danger-light); border: 1px solid #FECACA;
            border-radius: 10px; color: #991B1B; font-size: .875rem; font-weight: 500;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }

        .demo-box {
            margin-top: 22px; padding: 14px 16px;
            background: var(--bg); border: 1.5px dashed var(--border);
            border-radius: var(--radius-sm); font-size: .8rem;
        }
        .demo-box .demo-label {
            font-size: .68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .8px; color: var(--text-muted); margin-bottom: 5px;
        }
        .demo-box code {
            font-family: 'Courier New', monospace; font-weight: 700;
            color: var(--accent-dark);
        }

        .login-footer {
            margin-top: 28px; text-align: center;
            font-size: .8rem; color: var(--text-muted);
        }
        .login-footer a { color: var(--accent); font-weight: 600; }

        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 28px; }
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

{{-- LEFT PANEL --}}
<div class="left-panel">
    <div class="left-brand">
        <div class="left-logo"><i class="bi bi-person-badge"></i></div>
        <h1>Sam<span>pan</span><br>Petugas</h1>
        <p>Sistem verifikasi boarding dan scan QR tiket di pelabuhan.</p>
    </div>
    <div class="left-features">
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-people-fill"></i></div>
            <div>Manifest penumpang real-time per jadwal</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-qr-code-scan"></i></div>
            <div>Scan QR tiket dengan kamera atau input manual</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-cash-stack"></i></div>
            <div>Info total harga tiket otomatis dihitung</div>
        </div>
        <div class="left-feat">
            <div class="left-feat-icon"><i class="bi bi-shield-check"></i></div>
            <div>Validasi tiket anti-duplikat saat boarding</div>
        </div>
    </div>
    <i class="bi bi-ticket-perforated left-deco"></i>
</div>

{{-- RIGHT PANEL --}}
<div class="right-panel">
    <div class="login-header">
        <span class="role-badge">
            <i class="bi bi-person-badge-fill"></i> Login Petugas
        </span>
        <h2>Login Petugas</h2>
        <p>Verifikasi boarding & scan tiket penyeberangan.</p>
    </div>

    @if($errors->any())
    <div class="alert-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <div class="form-group">
            <label class="form-label" for="login">Nama Pengguna</label>
            <div class="input-wrapper">
                <i class="bi bi-person input-icon"></i>
                <input type="text" name="login" id="login"
                       class="form-control {{ $errors->has('login') ? 'is-invalid' : '' }}"
                       placeholder="username"
                       value="{{ old('login') }}" required autofocus autocomplete="username">
            </div>
            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Kata Sandi</label>
            <div class="input-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" id="password"
                       class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="••••••••" required autocomplete="current-password">
                <button type="button" class="input-toggle" onclick="togglePass()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-login" id="loginBtn">
            <i class="bi bi-arrow-right-circle"></i> Masuk
        </button>
    </form>

    {{-- <div class="demo-box">
        <div class="demo-label">
            <i class="bi bi-key" style="margin-right:4px;"></i> Kredensial Demo
        </div>
        <div>Pengguna: <code>petugas</code> · Sandi: <code>petugas123</code></div>
    </div> --}}

    <div class="login-footer">
        <p>Bukan petugas? <a href="{{ route('login') }}">Login Admin</a> · <a href="{{ route('beranda') }}">Halaman Publik</a></p>
        <p style="margin-top:14px;">© {{ date('Y') }} Sampan — Sistem Tiket Kapal</p>
    </div>
</div>

<script>
function togglePass() {
    const pass = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pass.type === 'password') { pass.type = 'text'; icon.className = 'bi bi-eye-slash'; }
    else { pass.type = 'password'; icon.className = 'bi bi-eye'; }
}
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = '<span style="width:16px;height:16px;border:2px solid white;border-top-color:transparent;border-radius:50%;animation:spin .7s linear infinite;display:inline-block;"></span> Masuk...';
});
</script>

</body>
</html>
