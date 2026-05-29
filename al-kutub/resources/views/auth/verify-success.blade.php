<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Berhasil - Al-Kutub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('./assets/compiled/css/al-kutub-design-system.css') }}">
    @include('partials.design-tokens')
    <style>
        * { box-sizing: border-box; font-family: var(--ak-font-family-primary); }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: var(--ak-color-background);
            color: var(--ak-color-on-surface);
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 480px;
            background: var(--ak-color-surface);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            padding: 32px;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #dcfce7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .success-icon svg {
            width: 40px;
            height: 40px;
            color: #166534;
        }
        h1 { margin: 0 0 12px; font-size: 26px; color: var(--ak-color-on-surface); }
        p { margin: 0 0 24px; color: var(--ak-color-on-surface-variant); line-height: 1.6; }
        .btn {
            border: 0;
            border-radius: 10px;
            padding: 12px 24px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-primary {
            background: var(--ak-color-primary);
            color: var(--ak-color-on-primary);
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        .additional-info {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--ak-color-outline);
            font-size: 14px;
            color: var(--ak-color-on-surface-variant);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="success-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        
        <h1>Email Berhasil Diverifikasi!</h1>
        <p>
            Alhamdulillah, email Anda telah berhasil diverifikasi. 
            Akun Anda sekarang sudah aktif dan siap digunakan.
        </p>
        
        <a href="{{ route('login') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
            </svg>
            Masuk ke Akun
        </a>
        
        <div class="additional-info">
            <p style="margin: 0;">
                Jika tidak diarahkan secara otomatis dalam 5 detik, 
                <a href="{{ route('login') }}" style="color: var(--ak-color-primary); text-decoration: none; font-weight: 600;">klik di sini</a>
            </p>
        </div>
    </div>
    
    <script>
        setTimeout(function() {
            window.location.href = "{{ route('login') }}";
        }, 5000);
    </script>
</body>
</html>
