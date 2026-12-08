<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f3f7ff">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>Masuk — SmartStock UMKM</title>
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/smartstock-logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/smartstock-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; --ink: #17233c; --muted: #73809a; --brand: #4459db; --line: #e4eaf4; }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh; margin: 0; padding: 2rem 1rem; display: grid; place-items: center;
            overflow-x: hidden; color: var(--ink); font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: radial-gradient(ellipse at 12% 12%, rgba(167, 213, 255, .55), transparent 34%),
                radial-gradient(ellipse at 90% 85%, rgba(205, 191, 255, .38), transparent 32%), #f5f8ff;
        }
        .login-shell { width: min(100%, 520px); }
        .login-card { overflow: hidden; background: #fff; border: 1px solid rgba(225, 232, 244, .9); border-radius: 26px; box-shadow: 0 28px 80px rgba(40, 62, 110, .13), 0 3px 12px rgba(40, 62, 110, .04); }
        .login-header { padding: 2.35rem 2.5rem 1.9rem; text-align: center; background: linear-gradient(180deg, #f6f8ff 0%, #fff 100%); border-bottom: 1px solid #eef1f8; }
        .brand-logo { display: block; width: 92px; height: 92px; margin: 0 auto 1rem; filter: drop-shadow(0 9px 14px rgba(68, 89, 219, .19)); }
        .brand-title { margin: 0; color: #1e2b49; font-size: 1.42rem; font-weight: 800; letter-spacing: -.045em; }
        .brand-subtitle { margin: .45rem 0 0; color: var(--muted); font-size: .85rem; line-height: 1.6; }
        .login-body { padding: 2rem 2.5rem 2.25rem; }
        .welcome-title { margin: 0 0 .35rem; color: var(--ink); font-size: 1.2rem; font-weight: 800; }
        .welcome-copy { margin: 0 0 1.55rem; color: var(--muted); font-size: .86rem; }
        .form-label { margin-bottom: .5rem; color: #36435b; font-size: .83rem; font-weight: 700; }
        .input-group-text, .form-control { min-height: 50px; border-color: var(--line); background: #fff; }
        .input-group-text { padding-inline: .95rem; color: #8491aa; background: #f9faff; }
        .input-group > .form-control { min-width: 0; padding: .7rem .9rem; color: var(--ink); font-size: .91rem; }
        .input-group > :first-child { border-radius: 12px 0 0 12px; }
        .input-group > :last-child { border-radius: 0 12px 12px 0; }
        .form-control:focus { z-index: 3; border-color: #7182ef; box-shadow: 0 0 0 .22rem rgba(68, 89, 219, .13); }
        .input-group:focus-within .input-group-text { border-color: #7182ef; }
        .input-group .form-control.is-invalid { z-index: 4; }
        .toggle-password { min-width: 48px; color: #73809a; }
        .toggle-password:hover { color: var(--brand); background: #f6f7ff; }
        .invalid-feedback { font-size: .79rem; }
        .btn-login { min-height: 51px; border: 0; border-radius: 12px; color: #fff; background: linear-gradient(120deg, #4e57dc, #397ed8); box-shadow: 0 8px 18px rgba(68, 89, 219, .23); font-weight: 800; transition: transform .18s, box-shadow .18s; }
        .btn-login:hover { color: #fff; background: linear-gradient(120deg, #414acb, #2c6dc5); box-shadow: 0 11px 24px rgba(68, 89, 219, .3); transform: translateY(-1px); }
        .btn-login:disabled { opacity: .75; transform: none; }
        .form-check-input:checked { border-color: var(--brand); background-color: var(--brand); }
        .secure-note { margin: 1.2rem 0 0; color: #7d899e; font-size: .75rem; text-align: center; }
        .secure-note i { color: #239b75; }
        .login-footer { padding: 1rem; color: #8390a5; font-size: .73rem; text-align: center; }
        :focus-visible { outline: 3px solid rgba(68, 89, 219, .5); outline-offset: 2px; }
        @media (max-width: 480px) {
            body { padding: 1rem .75rem; }
            .login-card { border-radius: 21px; }
            .login-header { padding: 1.8rem 1.25rem 1.4rem; }
            .brand-logo { width: 78px; height: 78px; }
            .login-body { padding: 1.55rem 1.25rem 1.8rem; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="login-card" aria-labelledby="loginTitle">
            <header class="login-header">
                <img class="brand-logo" src="{{ asset('images/smartstock-logo.svg') }}" alt="Logo SmartStock">
                <h1 id="loginTitle" class="brand-title">SMARTSTOCK UMKM</h1>
                <p class="brand-subtitle">Sistem Manajemen Toko · Inventori &amp; Penjualan<br>Universitas Trunojoyo Madura</p>
            </header>
            <div class="login-body">
                <h2 class="welcome-title">Selamat datang kembali</h2>
                <p class="welcome-copy">Masuk untuk melanjutkan ke dashboard SmartStock.</p>

                @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
                    @if(session($key))
                        <div class="alert alert-{{ $type }} alert-dismissible fade show small" role="alert">
                            {{ session($key) }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif
                @endforeach

                <form action="{{ route('login.post') }}" method="POST" autocomplete="on">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Username atau email</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                            <input id="login" type="text" name="login" class="form-control @error('login') is-invalid @enderror"
                                placeholder="Masukkan username atau email" value="{{ old('login') }}" autocomplete="username"
                                maxlength="255" aria-invalid="@error('login') true @else false @enderror"
                                @error('login') aria-describedby="loginError" @enderror required autofocus>
                        </div>
                        @error('login')<div id="loginError" class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="passwordInput" class="form-label">Kata sandi</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input id="passwordInput" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi"
                                autocomplete="current-password" maxlength="255" aria-invalid="@error('password') true @else false @enderror"
                                @error('password') aria-describedby="passwordError" @enderror required>
                            <button type="button" class="input-group-text toggle-password" id="togglePassword"
                                aria-label="Tampilkan kata sandi" aria-pressed="false"><i class="bi bi-eye" id="togglePasswordIcon"></i></button>
                        </div>
                        @error('password')<div id="passwordError" class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">Ingat saya</label>
                        </div>
                        <span class="small text-secondary"><i class="bi bi-shield-check me-1 text-success"></i>Akses aman</span>
                    </div>
                    <button type="submit" class="btn btn-login w-100" id="submitLogin">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
                    </button>
                </form>
                <p class="secure-note"><i class="bi bi-lock-fill me-1"></i>Kredensial Anda dikirim melalui koneksi yang dilindungi.</p>
            </div>
        </section>
        <footer class="login-footer">&copy; {{ date('Y') }} SmartStock UMKM · Enterprise System</footer>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        const passwordInput = document.getElementById('passwordInput');
        const togglePassword = document.getElementById('togglePassword');
        togglePassword.addEventListener('click', () => {
            const visible = passwordInput.type === 'password';
            passwordInput.type = visible ? 'text' : 'password';
            togglePassword.setAttribute('aria-pressed', String(visible));
            togglePassword.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            document.getElementById('togglePasswordIcon').className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
        document.querySelector('form').addEventListener('submit', () => {
            const button = document.getElementById('submitLogin');
            if (!document.querySelector('form').reportValidity()) return;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memeriksa…';
        });
    </script>
</body>
</html>