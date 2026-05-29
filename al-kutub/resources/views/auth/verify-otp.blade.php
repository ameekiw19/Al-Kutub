<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Al-Kutub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: rgb(27, 94, 59);
            --primary-light: rgb(45, 122, 82);
            --accent: rgb(200, 169, 81);
            --bg: rgb(250, 250, 245);
            --card: rgb(255, 255, 255);
            --text: rgb(26, 46, 26);
            --text-light: rgb(139, 128, 112);
            --border: rgb(232, 227, 213);
            --error: rgb(220, 38, 38);
            --success: rgb(34, 197, 94);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        .container { max-width: 480px; width: 100%; }
        .card { background: var(--card); border-radius: 24px; padding: 40px; box-shadow: 0 8px 32px rgba(27,94,59,0.08); border: 1px solid var(--border); }
        
        .logo { text-align: center; margin-bottom: 32px; }
        .logo-icon { width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--primary-light)); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .logo-icon i { color: var(--accent); font-size: 28px; }
        .logo h1 { color: var(--primary); font-size: 24px; font-weight: 700; }
        .logo p { color: var(--text-light); font-size: 14px; }
        
        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: var(--text); }
        .form-group input { width: 100%; padding: 14px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 15px; transition: 0.3s; outline: none; }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(27,94,59,0.1); }
        
        .otp-input { letter-spacing: 8px; text-align: center; font-size: 24px; font-weight: 700; color: var(--primary); }
        
        .btn { width: 100%; padding: 16px; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(27,94,59,0.3); }
        .btn-secondary { background: transparent; color: var(--primary); border: 2px solid var(--primary); margin-top: 12px; }
        .btn-secondary:hover { background: var(--primary); color: white; }
        
        .alert { padding: 14px 16px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; }
        .alert-success { background: rgba(34, 197, 94, 0.1); color: var(--success); border: 1px solid rgba(34, 197, 94, 0.2); }
        .alert-error { background: rgba(220, 38, 38, 0.1); color: var(--error); border: 1px solid rgba(220, 38, 38, 0.2); }
        
        .info { text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border); }
        .info p { color: var(--text-light); font-size: 13px; margin-bottom: 8px; }
        .info a { color: var(--primary); text-decoration: none; font-weight: 600; }
        .info a:hover { text-decoration: underline; }
        
        @media (max-width: 576px) {
            .card { padding: 28px; }
            .logo-icon { width: 50px; height: 50px; }
            .logo-icon i { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h1>Verifikasi Email</h1>
                <p>Masukkan kode verifikasi yang dikirim ke email Anda</p>
            </div>

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('verification.verify') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required value="{{ old('email') ?? session('email') }}">
                </div>

                <div class="form-group">
                    <label for="code">Kode Verifikasi (6 digit)</label>
                    <input type="text" id="code" name="code" class="otp-input" placeholder="000000" maxlength="6" required pattern="[0-9]{6}" inputmode="numeric">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Verifikasi Email
                </button>
            </form>

            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" placeholder="nama@email.com" required value="{{ old('email') ?? session('email') }}">
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-paper-plane"></i> Kirim Ulang Kode
                </button>
            </form>

            <div class="info">
                <p>Kode verifikasi berlaku selama 15 menit.</p>
                <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>

    <script>
        // Auto-format OTP input
        const otpInput = document.getElementById('code');
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    </script>
</body>
</html>
