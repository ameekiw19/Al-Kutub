<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi 2FA - Al-Kutub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/static/images/logo/favicon.svg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1B5E3B;
            --primary-light: #2D7A52;
            --primary-dark: #1A4A30;
            --gold: #C8A951;
            --bg: #FAFAF5;
            --card: #FFFFFF;
            --input-bg: #F8F5EF;
            --border: #E8E3D5;
            --text: #1A2E1A;
            --text-muted: #8B8070;
            --error-bg: #FEF2F2;
            --error-border: #FECACA;
            --error-text: #991B1B;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            pointer-events: none; z-index: -1;
            background-image:
                radial-gradient(ellipse 120% 80% at 10% -10%, rgba(27, 94, 59, 0.07) 0%, transparent 55%),
                radial-gradient(ellipse 100% 60% at 100% 0%, rgba(200, 169, 81, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 100%, rgba(45, 122, 82, 0.05) 0%, transparent 45%);
        }

        /* Header */
        .verify-header {
            width: 100%;
            padding: 48px 20px 110px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light), var(--primary-dark));
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            color: white;
            box-shadow: 0 8px 32px rgba(15, 60, 35, 0.22),
                         inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }

        .verify-header-pattern {
            position: absolute; inset: 0;
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.1) 1px, transparent 0);
            background-size: 20px 20px;
            z-index: 0;
        }
        .verify-header-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.15));
            z-index: 0;
        }

        .verify-brand {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 28px; z-index: 1;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .verify-brand-icon {
            width: 48px; height: 48px;
            background: rgba(200, 169, 81, 0.2);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
        }
        .verify-brand-icon i {
            color: var(--gold); font-size: 22px;
        }
        .verify-brand-text h2 {
            font-size: 20px; font-weight: 800; text-align: left; margin: 0;
        }
        .verify-brand-text p {
            font-size: 11px; opacity: 0.72; margin: 0; text-align: left;
        }

        .verify-header h1 {
            font-size: 26px; font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 10px; z-index: 1;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }
        .verify-header .verify-subtitle {
            font-size: 14px; opacity: 0.85;
            max-width: 340px; line-height: 1.6; z-index: 1;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating Card */
        .verify-card {
            background: var(--card);
            width: 90%; max-width: 420px;
            border-radius: 28px;
            padding: 32px 28px;
            margin-top: -70px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06),
                         0 2px 8px rgba(0,0,0,0.04);
            z-index: 2;
            border: 1px solid var(--border);
            animation: cardUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
        }
        @keyframes cardUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Shield Icon in Card */
        .verify-shield {
            width: 64px; height: 64px; border-radius: 22px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(27, 94, 59, 0.25);
        }
        .verify-shield i { color: white; font-size: 26px; }

        /* Alert */
        .verify-alert {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 13px; font-weight: 500;
            margin-bottom: 24px;
            border: 1px solid var(--error-border);
            background: var(--error-bg);
            color: var(--error-text);
            animation: slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .verify-alert i {
            font-size: 16px; flex-shrink: 0;
        }

        /* Form */
        .verify-form-group { margin-bottom: 24px; }
        .verify-label {
            display: block;
            font-size: 13px; font-weight: 700;
            color: var(--text); margin-bottom: 10px;
        }

        .verify-input-wrap {
            position: relative;
        }
        .verify-input-icon {
            position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
            color: var(--text-muted); font-size: 16px;
            transition: color 0.3s ease;
        }
        .verify-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 18px;
            font-size: 24px;
            letter-spacing: 8px;
            font-weight: 700;
            color: var(--text);
            transition: all 0.3s ease;
            text-align: center;
            font-family: 'Poppins', sans-serif;
        }
        .verify-input:focus {
            outline: none;
            border-color: var(--primary-light);
            background: var(--card);
            box-shadow: 0 0 0 4px rgba(45, 122, 82, 0.1);
        }
        .verify-input:focus ~ .verify-input-icon { color: var(--primary); }
        .verify-input::placeholder {
            color: var(--text-muted); opacity: 0.4;
            font-weight: 400; letter-spacing: 4px; font-size: 16px;
        }
        .verify-input-hint {
            display: block; text-align: center;
            font-size: 12px; color: var(--text-muted); margin-top: 10px;
        }

        /* Submit Button */
        .verify-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none; border-radius: 18px;
            font-size: 15px; font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(27, 94, 59, 0.25);
            margin-top: 8px;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            font-family: 'Poppins', sans-serif;
        }
        .verify-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(27, 94, 59, 0.35);
        }
        .verify-submit:active { transform: translateY(0); }

        /* Back Link */
        .verify-back {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 24px;
            color: var(--text-muted);
            font-size: 14px; font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 10px;
            border-radius: 12px;
        }
        .verify-back:hover {
            color: var(--primary);
            background: rgba(27, 94, 59, 0.05);
        }

        /* Bismillah */
        .verify-bismillah {
            margin-top: 40px; margin-bottom: 24px;
            text-align: center;
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.5s both;
        }
        .verify-bismillah h3 {
            font-family: 'Amiri', serif;
            color: var(--gold);
            font-size: 18px;
            font-weight: normal; opacity: 0.7;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .verify-header { padding: 36px 16px 90px; }
            .verify-header h1 { font-size: 22px; }
            .verify-card { padding: 24px 20px; margin-top: -60px; }
            .verify-input { font-size: 20px; letter-spacing: 6px; }
        }
    </style>
</head>
<body>

    <div class="verify-header">
        <div class="verify-header-pattern"></div>
        <div class="verify-header-overlay"></div>
        <div class="verify-brand">
            <div class="verify-brand-icon">
                <i class="fas fa-book-quran"></i>
            </div>
            <div class="verify-brand-text">
                <h2>Al-Kutub</h2>
                <p>Perpustakaan Digital</p>
            </div>
        </div>
        <h1>Verifikasi Keamanan</h1>
        <p class="verify-subtitle">Masukkan kode 6-digit dari aplikasi authenticator Anda untuk melanjutkan ke akun.</p>
    </div>

    <div class="verify-card">
        <div class="verify-shield">
            <i class="fas fa-shield-alt"></i>
        </div>

        @if (session('error'))
            <div class="verify-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('2fa.verify.post') }}" method="POST" id="2fa-form">
            @csrf

            <div class="verify-form-group">
                <label class="verify-label">Kode Verifikasi</label>
                <div class="verify-input-wrap">
                    <input type="text"
                           class="verify-input"
                           id="code"
                           name="code"
                           placeholder="000000"
                           maxlength="8"
                           autocomplete="one-time-code"
                           autofocus>
                    <i class="fas fa-key verify-input-icon"></i>
                </div>
                <small class="verify-input-hint">
                    <i class="fas fa-info-circle"></i> Masukkan 6-digit kode atau 8-digit backup code
                </small>
            </div>

            <button type="submit" class="verify-submit" id="btnSubmit">
                <i class="fas fa-check-circle"></i>
                <span>Konfirmasi Kode</span>
            </button>
        </form>

        <a href="{{ url('/login') }}" class="verify-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>
    </div>

    <div class="verify-bismillah">
        <h3>بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</h3>
    </div>

    <script>
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9A-Z]/ig, '').toUpperCase();

            if (this.value.length === 6 || this.value.length === 8) {
                const btn = document.getElementById('btnSubmit');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Memverifikasi...</span>';
                btn.style.pointerEvents = 'none';
                document.getElementById('2fa-form').submit();
            }
        });

        document.getElementById('code').focus();

        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.go(1);
        };
    </script>
</body>
</html>
