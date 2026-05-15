<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Al-Kutub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/static/images/logo/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/static/images/logo/favicon.png') }}">
    <meta name="theme-color" content="#1B5E3B">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.design-tokens')
    <style>
        :root {
            --ak-header-start: #1B5E3B;
            --ak-header-mid: #2D7A52;
            --ak-header-end: #1A4A30;
            --ak-gold: #C8A951;
            --ak-bg: #FAFAF5;
            --ak-card-bg: #FFFFFF;
            --ak-input-bg: #F8F5EF;
            --ak-input-border: #E8E3D5;
            --ak-text-primary: #1A2E1A;
            --ak-text-muted: #8B8070;
            --ak-text-label: #3D2C1E;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: var(--ak-bg);
            color: var(--ak-text-primary);
        }

        .header-container {
            width: 100%;
            padding: 40px 20px 100px;
            background: linear-gradient(135deg, var(--ak-header-start), var(--ak-header-mid), var(--ak-header-end));
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            color: white;
            box-shadow: 0 4px 15px rgba(27, 94, 59, 0.3);
        }
        .pattern-bg {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(var(--ak-gold) 1.5px, transparent 1.5px);
            background-size: 40px 40px;
            opacity: 0.1;
            z-index: 0;
        }
        .header-logo-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            z-index: 1;
        }
        .header-icon {
            width: 54px;
            height: 54px;
            background: rgba(200, 169, 81, 0.2);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .header-icon i {
            color: var(--ak-gold);
            font-size: 28px;
        }
        .header-title h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
        }
        .header-title p {
            margin: 0;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.85);
        }
        .header-headline {
            z-index: 1;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .header-subline {
            z-index: 1;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
            max-width: 360px;
            line-height: 1.5;
        }

        .card-wrapper {
            width: 100%;
            max-width: 500px;
            margin: -70px 16px 40px;
            padding: 0 4px;
            z-index: 2;
        }
        .card {
            background: var(--ak-card-bg);
            border-radius: 24px;
            padding: 28px 24px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin: 0 0 8px;
            font-size: 22px;
            font-weight: 700;
            color: var(--ak-text-primary);
        }
        .lead {
            margin: 0 0 22px;
            font-size: 14px;
            color: var(--ak-text-muted);
            line-height: 1.6;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--ak-text-label);
        }
        .field-wrapper { position: relative; margin-bottom: 18px; }
        .field {
            width: 100%;
            height: 48px;
            border: 1.5px solid var(--ak-input-border);
            background: var(--ak-input-bg);
            border-radius: 12px;
            padding: 0 14px;
            font-size: 14px;
            transition: border-color 0.2s, background 0.2s;
        }
        .field:focus {
            outline: none;
            border-color: var(--ak-header-start);
            background: #FFFFFF;
        }
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--ak-text-muted);
            font-size: 14px;
        }
        .password-toggle:hover { color: var(--ak-header-start); }
        .hint {
            font-size: 12px;
            color: var(--ak-text-muted);
            margin: -8px 0 14px;
        }

        .btn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--ak-header-start), var(--ak-header-mid));
            color: white;
            box-shadow: 0 6px 14px rgba(27, 94, 59, 0.25);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(27, 94, 59, 0.3); }
        .btn-link {
            margin-top: 14px;
            background: transparent;
            color: var(--ak-header-start);
            font-weight: 600;
        }
        .btn-link:hover { color: var(--ak-header-end); }

        .alert {
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }
        .alert i { font-size: 14px; margin-top: 2px; }
        .alert-error { background: #FFF3F3; border: 1px solid #FFCDD2; color: #C62828; }
    </style>
</head>
<body>
    <header class="header-container">
        <div class="pattern-bg"></div>
        <div class="header-logo-wrapper">
            <div class="header-icon"><i class="fas fa-shield-halved"></i></div>
            <div class="header-title">
                <h2>Al-Kutub</h2>
                <p>Platform Baca Kitab Digital</p>
            </div>
        </div>
        <div class="header-headline">Buat Password Baru</div>
        <div class="header-subline">Pilih password yang kuat dan mudah Anda ingat.</div>
    </header>

    <div class="card-wrapper">
        <div class="card">
            <h1>Reset Password</h1>
            <p class="lead">Masukkan password baru untuk akun Anda. Setelah ini Anda dapat login dengan password yang baru.</p>

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <label class="field-label" for="email">Email</label>
                <div class="field-wrapper">
                    <input id="email" type="email" name="email" class="field" value="{{ old('email', $email) }}" required>
                </div>

                <label class="field-label" for="password">Password Baru</label>
                <div class="field-wrapper">
                    <input id="password" type="password" name="password" class="field" minlength="8" required>
                    <i class="fas fa-eye password-toggle" data-target="password"></i>
                </div>
                <p class="hint">Minimal 8 karakter. Gunakan kombinasi huruf dan angka.</p>

                <label class="field-label" for="password_confirmation">Konfirmasi Password</label>
                <div class="field-wrapper">
                    <input id="password_confirmation" type="password" name="password_confirmation" class="field" minlength="8" required>
                    <i class="fas fa-eye password-toggle" data-target="password_confirmation"></i>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-circle-check"></i>
                    Simpan Password Baru
                </button>
            </form>

            <a href="{{ route('login') }}" class="btn btn-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Login
            </a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.password-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                var input = document.getElementById(toggle.dataset.target);
                if (!input) return;
                if (input.type === 'password') {
                    input.type = 'text';
                    toggle.classList.remove('fa-eye');
                    toggle.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    toggle.classList.remove('fa-eye-slash');
                    toggle.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>
