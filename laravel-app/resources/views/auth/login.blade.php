<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#24489D">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn1.png') }}">
    <title>Masuk — Sistem Absensi SMKN 1 Trimurjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background-color: #162B5E;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(135deg, #0F204A 0%, #1C3980 52%, #13285B 100%);
            background-size: 24px 24px, auto;
            color: #141B2D;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            overflow-x: hidden;
            position: relative;
            -webkit-font-smoothing: antialiased;
        }
        /* Subtle animated ambient glow orbs */
        .bg-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.55;
        }
        .bg-orb-blue {
            width: 380px;
            height: 380px;
            background: #3B6EE8;
            top: -90px;
            left: -80px;
            animation: driftA 14s ease-in-out infinite alternate;
        }
        .bg-orb-gold {
            width: 320px;
            height: 320px;
            background: #F4C430;
            opacity: 0.2;
            bottom: -90px;
            right: -60px;
            animation: driftB 16s ease-in-out infinite alternate;
        }
        @keyframes driftA {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(45px, 35px) scale(1.08); }
        }
        @keyframes driftB {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(-40px, -30px) scale(1.1); }
        }
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes logoFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
        .login-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
            background: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 28px 70px rgba(7, 16, 38, 0.42);
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            animation: cardEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .login-aside {
            background: linear-gradient(155deg, #193475 0%, #24489D 58%, #2E5BC2 100%);
            color: #FFFFFF;
            padding: 2.6rem 2.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .login-aside::before {
            content: '';
            position: absolute;
            right: -70px;
            bottom: -70px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 196, 48, 0.22) 0%, rgba(244, 196, 48, 0) 70%);
            pointer-events: none;
        }
        .aside-logo {
            width: 60px;
            height: auto;
            display: block;
            flex-shrink: 0;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.2));
            animation: logoFloat 4.5s ease-in-out infinite;
        }
        .gold-rule {
            width: 46px;
            height: 3px;
            border-radius: 99px;
            background-color: #F4C430;
            margin: 1rem 0 1.1rem;
        }
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            margin-top: 1.5rem;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.83rem;
            color: rgba(255, 255, 255, 0.92);
            opacity: 0;
            animation: fadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .feature-item:nth-child(1) { animation-delay: 0.2s; }
        .feature-item:nth-child(2) { animation-delay: 0.32s; }
        .feature-item:nth-child(3) { animation-delay: 0.44s; }
        .anim-form {
            opacity: 0;
            animation: fadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) 0.18s forwards;
        }
        .btn-brand .btn-arrow {
            display: inline-block;
            transition: transform 0.18s ease;
        }
        .btn-brand:hover .btn-arrow {
            transform: translateX(4px);
        }
        .feature-item i {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background: rgba(255, 255, 255, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #F4C430;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .login-form-pane {
            padding: 2.6rem 2.3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-control {
            border-radius: 9px;
            border-color: #CBD3E1;
            padding: 0.62rem 0.85rem;
            font-size: 0.92rem;
            min-height: 45px;
        }
        .form-control:focus {
            border-color: #24489D;
            box-shadow: 0 0 0 3px rgba(36, 72, 157, 0.14);
        }
        .btn-toggle-pw {
            border: 1px solid #CBD3E1;
            border-left: 0;
            background: #F8FAFC;
            color: #58647A;
            border-radius: 0 9px 9px 0;
            padding: 0 0.85rem;
        }
        .btn-brand {
            background: linear-gradient(90deg, #1E3D88 0%, #24489D 100%);
            border: 0;
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 9px;
            min-height: 46px;
            font-size: 0.93rem;
            box-shadow: 0 4px 12px rgba(36, 72, 157, 0.25);
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .btn-brand:hover, .btn-brand:focus {
            background: linear-gradient(90deg, #16306D 0%, #1C3A80 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(36, 72, 157, 0.32);
        }
        .demo-box {
            background-color: #F4F6FA;
            border: 1px solid #E2E7F0;
            border-radius: 10px;
            padding: 0.75rem 0.9rem;
            font-size: 0.78rem;
            color: #58647A;
        }
        code {
            background: #FFFFFF;
            border: 1px solid #E2E7F0;
            color: #141B2D;
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 0.76rem;
        }
        @media (max-width: 767.98px) {
            body {
                padding: 0.85rem;
                align-items: flex-start;
                padding-top: 1.5rem;
            }
            .login-wrap {
                grid-template-columns: 1fr;
                max-width: 440px;
                border-radius: 16px;
            }
            .login-aside {
                padding: 1.6rem 1.4rem;
                border-bottom: 3px solid #F4C430;
            }
            .feature-list, .login-aside-foot {
                display: none;
            }
            .login-form-pane {
                padding: 1.6rem 1.4rem;
            }
            .form-control {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-orb bg-orb-blue" aria-hidden="true"></div>
    <div class="bg-orb bg-orb-gold" aria-hidden="true"></div>
    <div class="login-wrap">
        <div class="login-aside">
            <div style="position: relative; z-index: 1;">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ asset('images/logo-smkn1.png') }}" alt="Logo SMKN 1 Trimurjo" class="aside-logo">
                    <div>
                        <div class="fw-bold" style="font-size: 1rem; letter-spacing: -0.01em;">SMK Negeri 1 Trimurjo</div>
                        <div style="font-size: 0.76rem; color: #F4C430; font-weight: 600;">Pusat Keunggulan &middot; Lampung Tengah</div>
                    </div>
                </div>

                <div class="gold-rule"></div>

                <h2 class="fw-bold mb-2" style="font-size: 1.45rem; line-height: 1.28; color: #FFFFFF;">
                    Sistem Absensi Siswa Berbasis Scan Wajah
                </h2>
                <p class="mb-0" style="font-size: 0.86rem; color: rgba(255,255,255,0.82); line-height: 1.55;">
                    Portal resmi pencatatan kehadiran terintegrasi untuk Operator Tata Usaha dan Wali Kelas.
                </p>

                <div class="feature-list">
                    <div class="feature-item">
                        <i class="bi bi-camera-video"></i>
                        <span>Scan wajah otomatis via webcam (InsightFace)</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-clock-history"></i>
                        <span>Absen masuk, sholat dzuhur, dan jam pulang</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <span>Rekap harian &amp; bulanan siap cetak PDF</span>
                    </div>
                </div>
            </div>
            <div class="login-aside-foot pt-4" style="font-size: 0.75rem; color: rgba(255,255,255,0.68); position: relative; z-index: 1;">
                Jl. Bakti ABRI, Leman Benawi, Kec. Trimurjo, Lampung Tengah 34172
            </div>
        </div>

        <div class="login-form-pane">
            <h4 class="fw-bold mb-1" style="font-size: 1.25rem; letter-spacing: -0.02em;">Selamat Datang</h4>
            <p class="text-muted small mb-4">Masuk menggunakan akun yang terdaftar di sistem sekolah.</p>

            @if(session('success'))
                <div class="alert alert-success small py-2 mb-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-warning small py-2 mb-3">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small py-2 mb-3">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" class="anim-form">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan username">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" style="border-radius: 9px 0 0 9px;" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                        <button type="button" class="btn-toggle-pw" id="togglePw" aria-label="Tampilkan password">
                            <i class="bi bi-eye" id="togglePwIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-brand w-100" id="btnSubmitLogin">
                    Masuk ke Sistem <i class="bi bi-arrow-right ms-1 btn-arrow"></i>
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center" style="font-size: 0.76rem; color: #7E899E;">
                <div>Kendala akses? Hubungi Operator Tata Usaha sekolah.</div>
                <div class="mt-1">&copy; {{ date('Y') }} SMK Negeri 1 Trimurjo</div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePw').addEventListener('click', function () {
            const pw = document.getElementById('password');
            const icon = document.getElementById('togglePwIcon');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                pw.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('btnSubmitLogin');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memproses...';
        });
    </script>
</body>
</html>
