<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIM-RT</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon-64.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-simrt.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --blue: #1e56a8;
            --blue-dark: #143f80;
            --navy: #0a1f3f;
            --teal: #0e9f8e;
            --ink: #14213d;
            --muted: #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: #f4f8fd;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) clamp(300px, 24vw, 340px);
        }

        /* ---------- Panel kiri: foto gedung + animasi ---------- */
        .scene {
            position: relative;
            overflow: hidden;
            background: linear-gradient(140deg, var(--navy) 0%, var(--blue) 55%, var(--teal) 120%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.5rem 3rem;
        }

        .scene-photo {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            animation: drift 28s ease-in-out infinite alternate;
        }

        .scene::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(180deg, rgba(10, 31, 63, 0) 0%, rgba(10, 31, 63, 0) 55%, rgba(10, 31, 63, 0.78) 100%);
        }

        .scene > .scene-brand, .scene > .scene-copy { position: relative; z-index: 2; }

        /* lingkaran lembut melayang (dipakai jika tidak ada foto) */
        .orb {
            position: absolute;
            z-index: 1;
            border-radius: 50%;
            filter: blur(2px);
            opacity: 0.35;
            animation: floaty 12s ease-in-out infinite;
        }
        .orb.o1 { width: 340px; height: 340px; top: -90px; right: -60px; background: radial-gradient(circle, #5b9bf0, transparent 70%); }
        .orb.o2 { width: 280px; height: 280px; bottom: 10%; left: -80px; background: radial-gradient(circle, #2dd4bf, transparent 70%); animation-delay: -5s; }

        .scene-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.55rem 1.1rem 0.55rem 0.6rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.94);
            color: var(--ink);
            box-shadow: 0 10px 30px rgba(6, 20, 45, 0.28);
            align-self: flex-start;
            animation: fadeDown 0.8s ease both;
        }
        .scene-brand img { width: 40px; height: 40px; object-fit: contain; }
        .scene-brand strong { display: block; font-size: 1.05rem; line-height: 1.1; color: var(--blue-dark); letter-spacing: -0.01em; }
        .scene-brand small { display: block; font-size: 0.68rem; color: var(--muted); font-weight: 600; }

        .scene-copy { max-width: 520px; }
        .scene-copy h2 {
            font-size: clamp(1.7rem, 2.6vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 0.7rem;
            animation: fadeUp 0.9s 0.15s ease both;
        }
        .scene-copy p {
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.95rem;
            margin-bottom: 1.4rem;
            animation: fadeUp 0.9s 0.3s ease both;
        }

        .chips { display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:1.2rem; animation: fadeUp .9s .4s ease both; }
        .chips span { background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.28); backdrop-filter:blur(6px); padding:.35rem .8rem; border-radius:999px; font-size:.78rem; font-weight:600; }
        .chips i { margin-right:.25rem; color:#7fe3d6; }
        .ecg {
            width: 100%;
            max-width: 460px;
            height: 54px;
            animation: fadeUp 0.9s 0.45s ease both;
        }
        .ecg path {
            fill: none;
            stroke: #7fe3d6;
            stroke-width: 2.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 520;
            stroke-dashoffset: 520;
            animation: trace 3.6s linear infinite;
            filter: drop-shadow(0 0 6px rgba(127, 227, 214, 0.7));
        }
        .ecg .base { stroke: rgba(255, 255, 255, 0.18); stroke-dasharray: none; animation: none; filter: none; stroke-width: 1.5; }

        /* ---------- Panel kanan: form ---------- */
        .form-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1.4rem;
            box-shadow: -10px 0 30px rgba(10, 31, 63, 0.18);
            position: relative;
            z-index: 3;
            background:
                radial-gradient(300px 200px at 90% 8%, rgba(255, 255, 255, 0.75), transparent 70%),
                radial-gradient(260px 180px at 5% 85%, rgba(255, 255, 255, 0.55), transparent 70%),
                linear-gradient(180deg, #8fd0f7 0%, #b5e0fb 55%, #d9effd 100%);
        }

        .form-card { width: 100%; max-width: 280px; text-align: center; }
        .field, .form-check { text-align: left; }

        .form-card > * { animation: fadeUp 0.7s ease both; }
        .form-card > *:nth-child(1) { animation-delay: 0.05s; }
        .form-card > *:nth-child(2) { animation-delay: 0.12s; }
        .form-card > *:nth-child(3) { animation-delay: 0.2s; }
        .form-card > *:nth-child(4) { animation-delay: 0.28s; }

        .form-logo {
            width: 128px;
            height: 128px;
            display: block;
            margin: 0 auto;
            object-fit: contain;
            animation: fadeUp 0.7s both, bob 5s 1s ease-in-out infinite !important;
        }

        .form-card h1 { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.03em; margin: 0.4rem 0 0.25rem; color: var(--navy); }
        .form-card .sub { color: #3c5a7d; font-size: 0.88rem; margin-bottom: 1.5rem; }

        .field { position: relative; margin-bottom: 1rem; }
        .field label { font-size: 0.78rem; font-weight: 700; color: #334155; margin-bottom: 0.35rem; display: block; }
        .field .ico {
            position: absolute; left: 0.95rem; bottom: 0.82rem;
            color: #94a3b8; transition: color 0.2s ease;
        }
        .field .form-control {
            border-radius: 12px;
            padding: 0.72rem 2.7rem 0.72rem 2.6rem;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            background: #ffffff;
            font-size: 0.92rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .field .form-control:focus {
            background: #fff;
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(30, 86, 168, 0.12);
        }
        .field:focus-within .ico { color: var(--blue); }
        .toggle-pass {
            position: absolute; right: 0.4rem; bottom: 0.3rem;
            border: 0; background: transparent; color: #94a3b8;
            width: 38px; height: 38px; border-radius: 10px;
        }
        .toggle-pass:hover { color: var(--blue); background: rgba(30, 86, 168, 0.08); }

        .form-check-input:checked { background-color: var(--blue); border-color: var(--blue); }

        .btn-login {
            position: relative;
            overflow: hidden;
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(100deg, var(--blue-dark), var(--blue) 55%, var(--teal));
            background-size: 180% 100%;
            background-position: 0% 0;
            box-shadow: 0 10px 22px rgba(30, 86, 168, 0.28);
            transition: background-position 0.5s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }
        .btn-login:hover { background-position: 100% 0; transform: translateY(-1px); box-shadow: 0 14px 26px rgba(30, 86, 168, 0.32); }
        .btn-login:active { transform: translateY(0); }
        .btn-login::after {
            content: "";
            position: absolute; top: 0; bottom: 0; width: 60px; left: -80px;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            animation: shine 4.5s ease-in-out infinite;
        }

        .foot { margin-top: 1.4rem; text-align: center; font-size: 0.72rem; color: #4a6788; }

        .demo-box {
            margin-top: 1.15rem;
            padding: 0.7rem 0.75rem;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.58);
            border: 1px dashed rgba(30, 86, 168, 0.28);
            text-align: center;
        }
        .demo-box .demo-title {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #2b4c73;
            margin-bottom: 0.5rem;
        }
        .demo-btns {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.35rem;
        }
        .btn-demo {
            border: 1px solid rgba(30, 86, 168, 0.22);
            background: #ffffff;
            color: #143f80;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.42rem 0.25rem;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .btn-demo:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .alert { border: 0; border-radius: 12px; font-size: 0.82rem; }

        /* ---------- Animasi ---------- */
        @keyframes drift { from { transform: scale(1.04) translate3d(0, 0, 0); } to { transform: scale(1.14) translate3d(-1.8%, -1.2%, 0); } }
        @keyframes floaty { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-26px); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        @keyframes fadeDown { from { opacity: 0; transform: translateY(-14px); } to { opacity: 1; transform: none; } }
        @keyframes bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @keyframes trace { 0% { stroke-dashoffset: 520; } 70% { stroke-dashoffset: 0; } 100% { stroke-dashoffset: -520; } }
        @keyframes shine { 0%, 60% { left: -80px; } 100% { left: 120%; } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
            .ecg path { stroke-dashoffset: 0; }
        }

        @media (max-width: 991.98px) {
            .login-page { display: block; position: relative; min-height: 100vh; }
            .scene { position: fixed; inset: 0; padding: 0; z-index: 0; }
            .scene::before { background: linear-gradient(180deg, rgba(10, 31, 63, 0.05) 0%, rgba(10, 31, 63, 0.35) 100%); }
            .scene-copy { display: none; }
            .form-side {
                position: relative; z-index: 3; min-height: 100vh;
                background: transparent; box-shadow: none;
                padding: 1.25rem; align-items: center; justify-content: center;
            }
            .form-card {
                max-width: 420px; padding: 1.6rem 1.4rem 1.4rem; text-align: center;
                background: linear-gradient(180deg, rgba(143, 208, 247, 0.88), rgba(190, 227, 251, 0.9));
                backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
                border-radius: 24px;
                box-shadow: 0 24px 60px rgba(6, 20, 45, 0.35);
                border: 1px solid rgba(255, 255, 255, 0.6);
            }
            .form-logo { width: 130px; height: 130px; }
            .form-card h1 { margin-top: 0.4rem; font-size: 1.4rem; }
            .form-card .sub { margin-bottom: 1.2rem; }
            .field, .form-check { text-align: left; }
            .field .form-control { padding-top: 0.85rem; padding-bottom: 0.85rem; font-size: 1rem; }
            .field .ico { bottom: 0.98rem; }
            .btn-login { border-radius: 999px; padding: 0.95rem 1rem; font-size: 1.05rem; }
        }
    </style>
</head>
<body>
    <div class="login-page">
        <section class="scene">
            <div class="scene-photo" style="background-image: url('{{ !empty($loginWallpaperUrl) ? $loginWallpaperUrl : asset('images/gedung-rsud.jpg') }}');"></div>

            <div class="scene-copy">
                <h2>Inventaris rumah tangga rumah sakit, tercatat rapi.</h2>
                <p>Foto, catat, dan pantau barang di setiap ruangan langsung dari HP maupun komputer.</p>
                <div class="chips"><span><i class="bi bi-camera-fill"></i> Foto langsung</span><span><i class="bi bi-search"></i> Cari cepat</span><span><i class="bi bi-file-earmark-excel-fill"></i> Laporan Excel &amp; A4</span></div>
                <svg class="ecg" viewBox="0 0 460 54" preserveAspectRatio="none" aria-hidden="true">
                    <path class="base" d="M0 27 H460"/>
                    <path d="M0 27 H120 L138 27 L150 8 L164 46 L178 14 L190 27 H260 L276 27 L288 4 L302 50 L316 18 L328 27 H460"/>
                </svg>
            </div>
        </section>

        <main class="form-side">
            <div class="form-card">
                <div>
                    <img src="{{ asset('images/logo-simrt.png') }}" alt="Logo SIM-RT" class="form-logo">
                    <h1>Masuk ke SIM-RT</h1>
                    <p class="sub">Gunakan email dan kata sandi akun resmi Anda.</p>
                </div>

                <div>
                    @if (session('success'))
                        <div class="alert alert-success py-2 px-3">
                            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif
                </div>

                <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
                    @csrf
                    <div class="field">
                        <label for="email">Email</label>
                        <i class="bi bi-envelope ico"></i>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@rsud.id" required autofocus>
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi</label>
                        <i class="bi bi-lock ico"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <button class="toggle-pass" type="button" id="togglePassword" title="Tampilkan / Sembunyikan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small" style="color:#35516f" for="remember">Ingat sesi saya</label>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Aplikasi
                    </button>
                </form>

                @if (! app()->isProduction() || config('app.debug'))
                    <div class="demo-box">
                        <div class="demo-title"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Akses Cepat Demo (1 Klik)</div>
                        <div class="demo-btns">
                            <button type="button" class="btn-demo js-demo-login" data-email="admin@simrt.rsud.id">Super Admin</button>
                            <button type="button" class="btn-demo js-demo-login" data-email="budi.rt@simrt.rsud.id">Admin RT</button>
                            <button type="button" class="btn-demo js-demo-login" data-email="petugas@simrt.rsud.id">Petugas</button>
                        </div>
                    </div>
                @endif

                <div class="foot">{{ $institutionSubtitle }} • {{ now()->year }}</div>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
        });

        document.querySelectorAll('.js-demo-login').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const emailInput = document.getElementById('email');
                const passInput = document.getElementById('password');
                const form = document.getElementById('loginForm');
                if (emailInput && passInput && form) {
                    emailInput.value = this.dataset.email || '';
                    passInput.value = 'password123';
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>