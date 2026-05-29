<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Al-Kutub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/static/images/logo/favicon.svg') }}">
    <meta name="theme-color" content="#1B5E3B">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1B5E3B;
            --primary-mid: #2D7A52;
            --primary-dark: #1A4A30;
            --gold: #C8A951;
            --bg: #FAFAF5;
            --white: #FFFFFF;
            --input-bg: #F8F5EF;
            --input-border: #E8E3D5;
            --card-border: #F0EBE0;
            --text: #1A2E1A;
            --muted: #8B8070;
            --label: #3D2C1E;
            --error-bg: #FFF3F3;
            --error-border: #FFCDD2;
            --error-text: #C62828;
            --success-bg: #F4FBF7;
            --success-border: #C8E6C9;
            --success-text: #2E7D32;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--bg); min-height: 100vh; display: flex; flex-direction: column; align-items: center; }

        .header-container {
            width: 100%;
            padding: 40px 20px 100px;
            background: linear-gradient(135deg, var(--primary), var(--primary-mid), var(--primary-dark));
            position: relative; overflow: hidden;
            display: flex; flex-direction: column; align-items: center;
            text-align: center; color: white;
        }
        .pattern-bg {
            position: absolute; inset: 0;
            background-image: radial-gradient(var(--gold) 1.5px, transparent 1.5px);
            background-size: 40px 40px; opacity: 0.1; z-index: 0;
        }
        .header-logo-wrapper {
            display: flex; align-items: center; gap: 15px;
            margin-bottom: 20px; z-index: 1;
        }
        .header-icon {
            width: 54px; height: 54px;
            background: rgba(200,169,81,0.2); border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
        }
        .header-title { text-align: left; }
        .header-title h2 { margin: 0; font-size: 22px; font-weight: 800; }
        .header-title p { margin: 0; font-size: 12px; opacity: 0.72; }
        .header-container h1 { margin: 0; font-size: 24px; font-weight: 700; z-index: 1; }
        .header-container > p { margin: 4px 0 0; font-size: 14px; opacity: 0.78; z-index: 1; }

        .card-container {
            width: 100%; max-width: 440px;
            background: var(--white); border-radius: 28px;
            padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            margin-top: -60px; z-index: 2;
            border: 1px solid var(--card-border);
            margin-left: 20px; margin-right: 20px;
        }

        .alert {
            width: 100%; padding: 12px; border-radius: 12px;
            margin-bottom: 20px; display: flex; align-items: flex-start;
            gap: 10px; font-size: 14px;
        }
        .alert-error { background: var(--error-bg); border: 1px solid var(--error-border); color: var(--error-text); }
        .alert-success { background: var(--success-bg); border: 1px solid var(--success-border); color: var(--success-text); }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: var(--label); font-weight: 600; font-size: 14px; }
        .input-wrapper { position: relative; }
        .input-wrapper i.left-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; }
        .form-input {
            width: 100%; padding: 14px 16px 14px 45px;
            border: 1px solid var(--input-border); border-radius: 12px;
            font-size: 15px; transition: 0.3s; color: var(--text);
            background: var(--input-bg); font-family: 'Poppins', sans-serif;
        }
        .form-input:focus { outline: none; border-color: var(--primary); background: var(--input-bg); }

        .btn-submit {
            width: 100%; padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-mid));
            color: white; border: none; border-radius: 18px;
            font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            box-shadow: 0 4px 10px rgba(27,94,59,0.2);
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(27,94,59,0.3); }

        .back-link {
            display: block; text-align: center; margin-top: 18px;
            color: var(--primary); text-decoration: none;
            font-weight: 600; font-size: 14px;
        }
        .back-link:hover { text-decoration: underline; }

        .bismillah-text { margin-top: 30px; text-align: center; margin-bottom: 30px; padding: 0 20px; }
        .bismillah-text h3 { font-family: serif; color: var(--gold); font-size: 22px; margin: 0; font-weight: normal; }
        .bismillah-text p { color: var(--muted); font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-container">
        <div class="pattern-bg"></div>
        <div class="header-logo-wrapper">
            <div class="header-icon">
                <img src="{{ asset('assets/static/images/logo/al-kutub-symbol.svg') }}" alt="Al-Kutub" style="width: 32px; height: 32px;">
            </div>
            <div class="header-title">
                <h2>Al-Kutub</h2>
                <p>Perpustakaan Kitab Ulama Digital</p>
            </div>
        </div>
        <h1>Lupa Password?</h1>
        <p>Masukkan email Anda untuk menerima link reset password</p>
    </div>

    <!-- Card -->
    <div class="card-container">
        @if(session('status'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0;"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @if(!session('status'))
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope left-icon"></i>
                    <input type="email" id="email" name="email" class="form-input"
                           placeholder="contoh@email.com" required value="{{ old('email') }}">
                </div>
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Kirim Link Reset
            </button>
        </form>
        @endif

        <a href="{{ route('login') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Login
        </a>
    </div>

    <div class="bismillah-text">
        <h3>بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</h3>
        <p>Mulailah belajar dengan nama Allah</p>
    </div>
</body>
</html>
