<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Informasi Akademik SMPN 66</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #f0f4fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            display: flex;
            min-height: 520px;
            animation: fadeUp 0.5s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-left {
            flex: 0 0 50%;
            padding: 44px 40px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .school-logo {
            width: 88px;
            height: 88px;
            margin-bottom: 16px;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.12));
        }

        .school-name {
            text-align: center;
            margin-bottom: 28px;
        }

        .school-name .title {
            font-size: 0.9rem;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: 0.5px;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .school-name .subtitle {
            font-size: 0.82rem;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .login-form { width: 100%; }

        .form-label-custom {
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .form-group-custom { margin-bottom: 18px; }

        .input-wrap { position: relative; }

        .input-custom {
            width: 100%;
            padding: 11px 16px;
            border: 1.5px solid #d1d5db;
            border-radius: 10px;
            font-size: 0.875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background: white;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .input-custom::placeholder {
            color: #9ca3af;
            font-size: 0.85rem;
        }

        .input-custom:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .input-custom.is-invalid { border-color: #ef4444; }

        .input-custom.has-toggle { padding-right: 44px; }

        .toggle-pw {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .toggle-pw:hover { color: #4b5563; }

        .err-text {
            font-size: 0.75rem;
            color: #ef4444;
            margin-top: 5px;
        }

        .alert-login {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.82rem;
            color: #991b1b;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            width: 100%;
        }

        .alert-login i { margin-top: 2px; flex-shrink: 0; }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
            letter-spacing: 0.3px;
            margin-top: 4px;
        }

        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .login-right {
            flex: 0 0 50%;
            position: relative;
            overflow: hidden;
            background: #1e40af;
        }

        .login-right .school-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            position: absolute;
            inset: 0;
        }

        .photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(30, 64, 175, 0.18) 0%,
                rgba(0, 0, 0, 0.08) 100%
            );
            z-index: 1;
            pointer-events: none;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            min-height: 520px;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 55%, #0ea5e9 100%);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .photo-placeholder.show { display: flex; }

        .photo-placeholder::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
        }

        .photo-placeholder::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -60px;
            width: 280px; height: 280px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .photo-placeholder .ph-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .photo-placeholder h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .photo-placeholder p {
            font-size: 0.82rem;
            opacity: 0.85;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .photo-placeholder code {
            background: rgba(255,255,255,0.15);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.72rem;
        }

        @media (max-width: 680px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 420px;
            }
            .login-right { display: none; }
            .login-left {
                flex: 1;
                padding: 36px 28px 32px;
            }
        }

        .spinner-sm {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: inline-block;
            margin-right: 6px;
            vertical-align: middle;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .d-none { display: none !important; }
    </style>
</head>
<body>

<div class="login-wrapper">

    <div class="login-left">
        <img
            src="{{ asset('images/Logo_of_Ministry_of_Education_and_Culture_of_Republic_of_Indonesia.svg.png') }}"
            alt="Logo SMPN 66"
            class="school-logo"
            onerror="this.style.display='none';
                     document.getElementById('logo-fallback').style.display='flex';"
        >
        <div id="logo-fallback"
             style="display:none; width:88px; height:88px; background:#1e40af; border-radius:50%;
                    align-items:center; justify-content:center; margin-bottom:16px; flex-shrink:0;">
            <i class="fas fa-school" style="color:white; font-size:2rem;"></i>
        </div>

        <div class="school-name">
            <div class="title">Sistem Informasi Akademik</div>
            <div class="subtitle">SMP Negeri 66 Maluku Tengah</div>
        </div>

        @if ($errors->any())
        <div class="alert-login">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        @if (session('error'))
        <div class="alert-login">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form" id="loginForm">
            @csrf

            <div class="form-group-custom">
                <label class="form-label-custom" for="email">Email</label>
                <div class="input-wrap">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input-custom {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="err-text">
                        <i class="fas fa-circle-exclamation me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group-custom">
                <label class="form-label-custom" for="password">Password</label>
                <div class="input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input-custom has-toggle {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-pw" onclick="togglePassword()"
                            title="Tampilkan/sembunyikan password">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="err-text">
                        <i class="fas fa-circle-exclamation me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-login" id="submitBtn">
                <span id="btnText">Login</span>
                <span id="btnSpinner" class="d-none">
                    <span class="spinner-sm"></span>Memproses...
                </span>
            </button>
        </form>

        <div class="login-footer">
            &copy; {{ date('Y') }} SMP Negeri 66 Maluku Tengah
        </div>

    </div>

    <div class="login-right">
        <img
            src="{{ asset('images/Suasana halaman utama SMPN 66 Maluku Tengah.jpeg') }}"
            alt="Suasana Halaman Utama SMPN 66 Maluku Tengah"
            class="school-photo"
            id="schoolPhoto"
            onerror="this.style.display='none';
                     document.getElementById('photoPlaceholder').classList.add('show');"
        >
        <div class="photo-overlay"></div>
        <div class="photo-placeholder" id="photoPlaceholder">
            <div class="ph-icon">🏫</div>
            <h3>SMP Negeri 66</h3>
            <p>Maluku Tengah</p>
        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn     = document.getElementById('submitBtn');
        const text    = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled = true;
        text.classList.add('d-none');
        spinner.classList.remove('d-none');
    });

    window.addEventListener('pageshow', function () {
        const btn     = document.getElementById('submitBtn');
        const text    = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled = false;
        text.classList.remove('d-none');
        spinner.classList.add('d-none');
    });
    
    // Auto focus ke field email jika ada error
    @if($errors->has('email') || $errors->has('password'))
        document.getElementById('email').focus();
    @endif
</script>

</body>
</html>