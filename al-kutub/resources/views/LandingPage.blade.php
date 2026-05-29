<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Al-Kutub - Platform Baca Kitab Digital</title>
    <meta name="description" content="Akses ribuan kitab klasik dan kontemporer dari berbagai bidang ilmu Islam dengan mudah dan gratis">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/static/images/logo/favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets/static/images/logo/favicon.png') }}">
    <meta name="theme-color" content="#1B5E3B">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1B5E3B;
            --primary-light: #2D7A52;
            --primary-dark: #103d25;
            --accent: #C8A951;
            --accent-light: #e6cd81;
            --bg: #FAFAF5;
            --card: #FFFFFF;
            --text: #1A2E1A;
            --text-light: #6a736a;
            --border: #E8E3D5;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg); color: var(--text); line-height: 1.6; overflow-x: hidden; }

        /* SCROLL ANIMATIONS */
        .reveal { opacity: 0; transform: translateY(40px); transition: all 0.8s cubic-bezier(0.5, 0, 0, 1); }
        .reveal.active { opacity: 1; transform: translateY(0); }
        .delay-1 { transition-delay: 0.1s; }
        .delay-2 { transition-delay: 0.2s; }
        .delay-3 { transition-delay: 0.3s; }
        .delay-4 { transition-delay: 0.4s; }

        /* PRELOADER */
        .landing-preloader {
            position: fixed; inset: 0; background: #efefef; z-index: 9999;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 20px;
            transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .landing-preloader.hide { opacity: 0; visibility: hidden; pointer-events: none; }
        .landing-preloader-logo { width: min(460px, 82vw); height: auto; opacity: 0; transform: scale(0.85); animation: splashLogoIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards; }
        .landing-preloader-spinner { width: 38px; height: 38px; border-radius: 999px; border: 3px solid rgba(116,200,77,0.25); border-top-color: #74c84d; opacity: 0; animation: spin 0.9s linear infinite, splashFadeIn 0.4s ease 0.6s forwards; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes splashLogoIn { to { opacity: 1; transform: scale(1); } }
        @keyframes splashFadeIn { to { opacity: 1; } }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* HEADER */
        .lp-header {
            background: rgba(27, 94, 59, 0.85);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            padding: 0; position: sticky; top: 0; z-index: 100;
            box-shadow: 0 4px 25px rgba(0,0,0,0.08);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .lp-header-inner { display: flex; justify-content: space-between; align-items: center; height: 72px; }
        .lp-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .lp-logo-icon { width: 44px; height: 44px; background: rgba(200,169,81,0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px); border: 1px solid rgba(200,169,81,0.3); }
        .lp-logo-icon i { color: var(--accent); font-size: 20px; }
        .lp-logo-text h2 { color: white; font-size: 20px; font-weight: 800; margin: 0; line-height: 1.1; letter-spacing: 0.5px; }
        .lp-logo-text p { color: rgba(255,255,255,0.7); font-size: 11px; margin: 0; letter-spacing: 1px; text-transform: uppercase; }
        .lp-nav { display: flex; list-style: none; gap: 8px; }
        .lp-nav a { text-decoration: none; color: rgba(255,255,255,0.8); font-weight: 500; font-size: 14px; padding: 8px 16px; border-radius: 12px; transition: 0.3s; position: relative; }
        .lp-nav a::after { content: ''; position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%); width: 0; height: 2px; background: var(--accent); transition: 0.3s; border-radius: 2px; }
        .lp-nav a:hover { color: white; background: rgba(255,255,255,0.1); }
        .lp-nav a:hover::after { width: 20px; }
        .lp-auth { display: flex; gap: 12px; }
        .lp-btn-login { background: rgba(255,255,255,0.05); color: white; border: 1.5px solid rgba(255,255,255,0.2); padding: 10px 22px; border-radius: 14px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.3s; text-decoration: none; }
        .lp-btn-login:hover { background: white; color: var(--primary); border-color: white; transform: translateY(-2px); }
        .lp-btn-register { background: var(--accent); color: white; border: none; padding: 10px 22px; border-radius: 14px; font-weight: 600; font-size: 14px; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(200,169,81,0.3); text-decoration: none; position: relative; overflow: hidden; }
        .lp-btn-register::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s; }
        .lp-btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(200,169,81,0.4); background: var(--accent-light); }
        .lp-btn-register:hover::before { left: 100%; }

        /* HERO */
        .lp-hero {
            padding: 120px 0 140px;
            background: linear-gradient(135deg, rgba(27,94,59,0.98), rgba(16,61,37,0.95)), url('data:image/svg+xml;utf8,<svg width="20" height="20" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="1" fill="rgba(255,255,255,0.05)"/></svg>');
            color: white; text-align: center; position: relative; overflow: hidden;
        }
        .lp-hero::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(200,169,81,0.15) 0%, transparent 50%);
            animation: rotateBg 40s linear infinite; z-index: 0; pointer-events: none;
        }
        @keyframes rotateBg { 100% { transform: rotate(360deg); } }
        .lp-hero .container { position: relative; z-index: 1; }
        .lp-hero::after {
            content: 'بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم';
            position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%);
            font-family: serif; font-size: 24px; color: rgba(200,169,81,0.4); z-index: 1;
        }
        .lp-hero h1 { font-size: clamp(32px, 6vw, 56px); font-weight: 800; margin-bottom: 20px; line-height: 1.15; letter-spacing: -1px; text-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .lp-hero h1 span { color: var(--accent); }
        .lp-hero p { font-size: clamp(15px, 2vw, 18px); color: rgba(255,255,255,0.85); max-width: 650px; margin: 0 auto 40px; line-height: 1.8; }
        .lp-hero-btns { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .lp-hero-btn-primary { background: var(--accent); color: white; border: none; padding: 16px 36px; border-radius: 16px; font-weight: 700; font-size: 16px; cursor: pointer; transition: 0.4s; box-shadow: 0 8px 25px rgba(200,169,81,0.35); text-decoration: none; display: inline-flex; align-items: center; gap: 10px; position: relative; overflow: hidden; }
        .lp-hero-btn-primary::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent); transition: left 0.5s ease; }
        .lp-hero-btn-primary:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(200,169,81,0.5); background: var(--accent-light); }
        .lp-hero-btn-primary:hover::before { left: 100%; }
        .lp-hero-btn-secondary { background: rgba(255,255,255,0.05); color: white; border: 1.5px solid rgba(255,255,255,0.2); padding: 16px 36px; border-radius: 16px; font-weight: 600; font-size: 16px; cursor: pointer; transition: 0.4s; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; backdrop-filter: blur(5px); }
        .lp-hero-btn-secondary:hover { background: white; color: var(--primary); transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-color: white; }

        /* FEATURES */
        .lp-features { padding: 100px 0; background: var(--card); position: relative; }
        .lp-features::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at right top, rgba(200,169,81,0.03), transparent 40%); pointer-events: none; }
        .lp-section-head { text-align: center; margin-bottom: 60px; }
        .lp-section-head h2 { font-size: clamp(28px, 4vw, 40px); font-weight: 800; color: var(--text); margin-bottom: 12px; letter-spacing: -0.5px; }
        .lp-section-head h2 span { color: var(--primary); }
        .lp-section-head p { font-size: 16px; color: var(--text-light); max-width: 550px; margin: 0 auto; line-height: 1.8; }
        .lp-features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .lp-feat-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 24px;
            padding: 40px 30px; text-align: center; transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 20px rgba(0,0,0,0.02); position: relative; overflow: hidden;
        }
        .lp-feat-card::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 4px; background: var(--accent); transform: scaleX(0); transition: 0.4s; transform-origin: left; }
        .lp-feat-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(27,94,59,0.06); border-color: transparent; }
        .lp-feat-card:hover::after { transform: scaleX(1); }
        .lp-feat-icon {
            width: 72px; height: 72px; background: linear-gradient(135deg, rgba(27,94,59,0.1), rgba(45,122,82,0.05));
            border-radius: 20px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; color: var(--primary); font-size: 28px; transition: 0.5s;
        }
        .lp-feat-card:hover .lp-feat-icon { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: white; transform: rotateY(180deg) scale(1.1); box-shadow: 0 10px 20px rgba(27,94,59,0.2); }
        .lp-feat-card h3 { font-size: 19px; font-weight: 700; color: var(--text); margin-bottom: 12px; transition: 0.3s; }
        .lp-feat-card:hover h3 { color: var(--primary); }
        .lp-feat-card p { font-size: 14px; color: var(--text-light); line-height: 1.7; }

        /* POPULAR BOOKS */
        .lp-popular { padding: 100px 0; background: var(--bg); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .lp-books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 24px; margin-bottom: 50px; }
        .lp-book-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 20px;
            padding: 16px; transition: 0.4s; cursor: pointer; display: flex; flex-direction: column;
        }
        .lp-book-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.08); border-color: rgba(200,169,81,0.3); }
        .lp-book-cover { width: 100%; aspect-ratio: 2/3; border-radius: 14px; overflow: hidden; margin-bottom: 16px; background: #eef2f5; position: relative; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .lp-book-cover img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .lp-book-card:hover .lp-book-cover img { transform: scale(1.08); }
        .lp-book-cover::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 40%); opacity: 0; transition: 0.3s; }
        .lp-book-card:hover .lp-book-cover::after { opacity: 1; }
        .lp-book-cat { position: absolute; top: 12px; left: 12px; background: rgba(200,169,81,0.9); backdrop-filter: blur(4px); color: white; font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 8px; z-index: 1; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .lp-book-title { font-size: 15px; font-weight: 700; color: var(--text); line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 6px; transition: 0.3s; }
        .lp-book-card:hover .lp-book-title { color: var(--primary); }
        .lp-book-author { font-size: 13px; color: var(--text-light); display: flex; align-items: center; gap: 6px; }
        .lp-book-author i { font-size: 11px; color: var(--accent); }
        .lp-view-all { text-align: center; }

        /* STATS */
        .lp-stats {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; position: relative;
        }
        .lp-stats::before { content: ''; position: absolute; inset: 0; background: url('data:image/svg+xml;utf8,<svg width="40" height="40" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h40v40H0z" fill="none"/><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.05)"/></svg>'); opacity: 0.5; }
        .lp-stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; text-align: center; position: relative; z-index: 1; }
        .lp-stat { padding: 30px; background: rgba(255,255,255,0.05); border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); transition: 0.4s; }
        .lp-stat:hover { transform: translateY(-5px); background: rgba(255,255,255,0.08); border-color: rgba(200,169,81,0.4); }
        .lp-stat h3 { font-size: 48px; font-weight: 800; margin-bottom: 8px; color: var(--accent); text-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .lp-stat p { font-size: 15px; opacity: 0.9; font-weight: 500; letter-spacing: 0.5px; }

        /* CTA */
        .lp-cta { padding: 100px 0; background: var(--card); text-align: center; position: relative; overflow: hidden; }
        .lp-cta::before { content: ''; position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(200,169,81,0.1) 0%, transparent 70%); border-radius: 50%; }
        .lp-cta h2 { font-size: clamp(28px, 4vw, 42px); font-weight: 800; color: var(--text); margin-bottom: 16px; letter-spacing: -0.5px; }
        .lp-cta p { font-size: 16px; color: var(--text-light); max-width: 550px; margin: 0 auto 36px; line-height: 1.8; }

        /* FOOTER */
        .lp-footer {
            background: var(--text);
            color: rgba(255,255,255,0.8); padding: 80px 0 24px; border-top: 5px solid var(--accent);
        }
        .lp-footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 40px; margin-bottom: 50px; }
        .lp-footer-section h3 { margin-bottom: 24px; font-size: 18px; color: white; font-weight: 700; position: relative; padding-bottom: 10px; }
        .lp-footer-section h3::after { content: ''; position: absolute; left: 0; bottom: 0; width: 40px; height: 3px; background: var(--accent); border-radius: 2px; }
        .lp-footer-section p { font-size: 14px; line-height: 1.8; margin-bottom: 20px; }
        .lp-footer-section a { color: rgba(255,255,255,0.7); margin-bottom: 12px; display: inline-block; text-decoration: none; font-size: 14px; transition: 0.3s; }
        .lp-footer-section a:hover { color: var(--accent); transform: translateX(6px); }
        .lp-footer-section a i { margin-right: 8px; color: var(--accent); width: 16px; text-align: center; }
        .lp-social { display: flex; gap: 12px; }
        .lp-social a { width: 42px; height: 42px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; transition: 0.4s; color: white; }
        .lp-social a:hover { background: var(--accent); border-color: var(--accent); transform: translateY(-4px); box-shadow: 0 6px 15px rgba(200,169,81,0.3); }
        .lp-copyright { text-align: center; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.5); font-size: 13px; }
        .lp-bismillah { text-align: center; padding: 0 0 30px; }
        .lp-bismillah h3 { font-family: serif; color: var(--accent); font-size: 22px; font-weight: normal; opacity: 0.8; margin: 0; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .lp-nav { display: none; }
            .lp-hero h1 { font-size: 36px; }
        }
        @media (max-width: 576px) {
            .lp-header-inner { height: 64px; }
            .lp-hero { padding: 90px 0 100px; }
            .lp-hero h1 { font-size: 28px; }
            .lp-features-grid { grid-template-columns: 1fr; }
            .lp-stats-grid { grid-template-columns: 1fr 1fr; gap: 16px; }
            .lp-stat { padding: 20px; }
            .lp-stat h3 { font-size: 32px; }
            .lp-auth { gap: 8px; }
            .lp-btn-login, .lp-btn-register { padding: 8px 16px; font-size: 13px; }
            .lp-books-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <div class="landing-preloader" id="landingPreloader">
        <img src="{{ asset('assets/static/images/logo/splash-logo.png') }}" alt="Al-Kutub Splash" class="landing-preloader-logo">
        <div class="landing-preloader-spinner"></div>
    </div>

    <!-- Header -->
    <header class="lp-header">
        <div class="container">
            <div class="lp-header-inner">
                <a href="/" class="lp-logo">
                    <div class="lp-logo-icon"><img src="{{ asset('assets/static/images/logo/al-kutub-symbol.svg') }}" alt="Al-Kutub" style="width: 26px; height: 26px;"></div>
                    <div class="lp-logo-text"><h2>Al-Kutub</h2><p>Perpustakaan Digital</p></div>
                </a>
                <ul class="lp-nav">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#koleksi">Koleksi</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                </ul>
                <div class="lp-auth">
                    <a href="{{ route('login') }}" class="lp-btn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="lp-btn-register">Daftar</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="lp-hero" id="beranda">
        <div class="container reveal">
            <h1>Jelajahi Khazanah Ilmu Islam dalam <span>Genggaman Anda</span></h1>
            <p>Akses ribuan kitab klasik dan kontemporer dari berbagai bidang ilmu Islam dengan mudah dan antarmuka yang elegan.</p>
            <div class="lp-hero-btns">
                <a href="{{ route('register') }}" class="lp-hero-btn-primary"><i class="fas fa-rocket"></i> Mulai Gratis</a>
                <a href="#features" class="lp-hero-btn-secondary"><i class="fas fa-info-circle"></i> Pelajari Lebih</a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="lp-features" id="features">
        <div class="container">
            <div class="lp-section-head reveal">
                <h2>Mengapa Memilih <span>Al-Kutub?</span></h2>
                <p>Platform terbaik untuk membaca dan mempelajari kitab-kitab Islam dengan pengalaman pengguna yang modern</p>
            </div>
            <div class="lp-features-grid">
                <div class="lp-feat-card reveal delay-1"><div class="lp-feat-icon"><i class="fas fa-book-open"></i></div><h3>Akses Lengkap</h3><p>Nikmati akses ke ribuan kitab Islam klasik dan kontemporer kapan saja</p></div>
                <div class="lp-feat-card reveal delay-2"><div class="lp-feat-icon"><i class="fas fa-mobile-alt"></i></div><h3>Multi Platform</h3><p>Baca kitab di web maupun aplikasi Android dengan desain yang responsif</p></div>
                <div class="lp-feat-card reveal delay-3"><div class="lp-feat-icon"><i class="fas fa-search"></i></div><h3>Pencarian Canggih</h3><p>Temukan kitab, bab, atau kata kunci dengan mesin pencari yang sangat cepat</p></div>
                <div class="lp-feat-card reveal delay-1"><div class="lp-feat-icon"><i class="fas fa-bookmark"></i></div><h3>Bookmark & Riwayat</h3><p>Simpan bacaan terakhir dan tandai bagian penting untuk referensi nanti</p></div>
                <div class="lp-feat-card reveal delay-2"><div class="lp-feat-icon"><i class="fas fa-users"></i></div><h3>Ruang Diskusi</h3><p>Diskusikan isi kitab bersama komunitas pelajar dan asatidz di fitur Halaqah</p></div>
                <div class="lp-feat-card reveal delay-3"><div class="lp-feat-icon"><i class="fas fa-layer-group"></i></div><h3>Kategori Terstruktur</h3><p>Jelajahi mudah berdasarkan Fiqih, Hadits, Tafsir, Aqidah, dan disiplin ilmu lainnya</p></div>
            </div>
        </div>
    </section>

    <!-- Popular Books -->
    <section class="lp-popular" id="koleksi">
        <div class="container">
            <div class="lp-section-head reveal">
                <h2>Kitab <span>Populer</span></h2>
                <p>Jelajahi koleksi kitab-kitab terpopuler yang paling banyak dibaca oleh komunitas kami</p>
            </div>
            <div class="lp-books-grid reveal delay-1">
                @forelse($popularBooks as $book)
                    <div class="lp-book-card">
                        <div class="lp-book-cover">
                            <img src="{{ $book->cover_url ?? asset('assets/static/images/default-book-cover.png') }}" alt="{{ $book->judul }}" loading="lazy">
                            <span class="lp-book-cat">{{ $book->kategori }}</span>
                        </div>
                        <h3 class="lp-book-title">{{ $book->judul }}</h3>
                        <p class="lp-book-author"><i class="fas fa-pen-nib"></i> {{ $book->penulis }}</p>
                    </div>
                @empty
                    <p style="grid-column: 1/-1; text-align: center; color: var(--text-light);">Belum ada kitab tersedia.</p>
                @endforelse
            </div>
            <div class="lp-view-all reveal delay-2">
                <a href="{{ route('login') }}" class="lp-hero-btn-primary"><i class="fas fa-layer-group"></i> Lihat Semua Koleksi</a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="lp-stats" id="tentang">
        <div class="container">
            <div class="lp-stats-grid reveal">
                <div class="lp-stat"><h3 data-target="{{ $stats['total_books'] }}">0</h3><p>Kitab Tersedia</p></div>
                <div class="lp-stat"><h3 data-target="{{ $stats['total_users'] }}">0</h3><p>Pengguna Aktif</p></div>
                <div class="lp-stat"><h3 data-target="{{ $stats['total_categories'] }}">0</h3><p>Kategori Kitab</p></div>
                <div class="lp-stat"><h3 data-target="{{ $stats['total_languages'] }}">0</h3><p>Bahasa Tersedia</p></div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="lp-cta">
        <div class="container reveal">
            <h2>Siap Memulai Perjalanan Ilmu Anda?</h2>
            <p>Bergabunglah dengan ribuan pembaca lainnya dan rasakan pengalaman membaca kitab digital terbaik.</p>
            <a href="{{ route('register') }}" class="lp-hero-btn-primary"><i class="fas fa-user-plus"></i> Daftar Sekarang — Gratis!</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="lp-footer">
        <div class="container reveal">
            <div class="lp-footer-grid">
                <div class="lp-footer-section">
                    <h3>Tentang Al-Kutub</h3>
                    <p>Platform digital untuk membaca dan mempelajari kitab-kitab Islam klasik dan kontemporer.</p>
                    <div class="lp-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="lp-footer-section"><h3>Kategori</h3><a href="#">Tafsir</a><a href="#">Hadits</a><a href="#">Fiqih</a><a href="#">Aqidah</a><a href="#">Bahasa Arab</a></div>
                <div class="lp-footer-section"><h3>Tautan</h3><a href="#beranda">Beranda</a><a href="#koleksi">Koleksi</a><a href="#tentang">Tentang</a><a href="#">Kebijakan Privasi</a></div>
                <div class="lp-footer-section"><h3>Kontak</h3><a href="#"><i class="fas fa-envelope"></i> info@al-kutub.com</a><a href="#"><i class="fas fa-phone"></i> +62 812 3456 7890</a><a href="#"><i class="fas fa-map-marker-alt"></i> Indonesia</a></div>
            </div>
            <div class="lp-bismillah"><h3>بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</h3></div>
            <div class="lp-copyright">&copy; {{ date('Y') }} Al-Kutub. Dibuat dengan dedikasi untuk pelajar & pencari ilmu.</div>
        </div>
    </footer>

    <script>
        window.addEventListener('load', function () {
            const preloader = document.getElementById('landingPreloader');
            if (!preloader) return;
            setTimeout(function () {
                preloader.classList.add('hide');
                setTimeout(function () { preloader.remove(); }, 500);
            }, 2500);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const statItems = document.querySelectorAll('.lp-stat h3');
            const animateValue = (element, start, end, duration) => {
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const value = Math.floor(progress * (end - start) + start);
                    element.textContent = value.toLocaleString() + '+';
                    if (progress < 1) window.requestAnimationFrame(step);
                };
                window.requestAnimationFrame(step);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        statItems.forEach((item, index) => {
                            const target = parseInt(item.getAttribute('data-target')) || 0;
                            const duration = index < 2 ? 2000 : 1500;
                            animateValue(item, 0, target, duration);
                        });
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            const statsSection = document.querySelector('.lp-stats');
            if (statsSection) observer.observe(statsSection);

            // Scroll reveal animation
            const revealElements = document.querySelectorAll('.reveal');
            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
            
            revealElements.forEach(el => revealObserver.observe(el));
        });
    </script>
</body>
</html>
