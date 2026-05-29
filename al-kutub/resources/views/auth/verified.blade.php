<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Terverifikasi - Al-Kutub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAFAF5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: #FFFFFF;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            text-align: center;
            max-width: 400px;
            width: 90%;
        }
        .icon {
            font-size: 60px;
            color: #2E7D32;
            margin-bottom: 20px;
        }
        h1 {
            color: #1A2E1A;
            margin-bottom: 10px;
            font-size: 24px;
        }
        p {
            color: #8B8070;
            margin-bottom: 30px;
            font-size: 14px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: #1B5E3B;
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn:hover {
            background: #15452b;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Email Berhasil Diverifikasi</h1>
        <p>Terima kasih! Email Anda telah berhasil diverifikasi. Sekarang Anda dapat masuk ke akun Al-Kutub Anda dan menikmati semua fitur yang tersedia.</p>
        <a href="{{ route('login') }}" class="btn">Lanjutkan ke Halaman Login</a>
    </div>
</body>
</html>
