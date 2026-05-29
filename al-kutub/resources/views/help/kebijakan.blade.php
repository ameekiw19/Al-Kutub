@extends('TemplateUser')

@section('konten')

<div class="page-header-bar">
    <div class="page-header-left">
        <i class="fas fa-shield-alt page-header-icon"></i>
        <h2 class="page-header-title">Kebijakan Privasi</h2>
    </div>
</div>

<div class="privacy-container">
    <div class="privacy-layout">
        
        <!-- Left: Table of Contents -->
        <div class="privacy-toc">
            <h3>Daftar Isi</h3>
            <ul>
                <li><a href="#pendahuluan" class="toc-link active" onclick="scrollToSection(event, 'pendahuluan')">1. Pendahuluan</a></li>
                <li><a href="#pengumpulan-data" class="toc-link" onclick="scrollToSection(event, 'pengumpulan-data')">2. Pengumpulan Data</a></li>
                <li><a href="#penggunaan-data" class="toc-link" onclick="scrollToSection(event, 'penggunaan-data')">3. Penggunaan Data</a></li>
                <li><a href="#perlindungan-data" class="toc-link" onclick="scrollToSection(event, 'perlindungan-data')">4. Keamanan & Perlindungan</a></li>
                <li><a href="#hak-pengguna" class="toc-link" onclick="scrollToSection(event, 'hak-pengguna')">5. Hak Pengguna</a></li>
                <li><a href="#kontak" class="toc-link" onclick="scrollToSection(event, 'kontak')">6. Hubungi Kami</a></li>
            </ul>
        </div>

        <!-- Right: Policy Content -->
        <div class="privacy-content-card">
            
            <section id="pendahuluan" class="policy-section">
                <h3>1. Pendahuluan</h3>
                <p>Selamat datang di Al-Kutub. Kami sangat menghargai kepercayaan Anda dan berkomitmen untuk melindungi informasi pribadi Anda. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi Anda ketika Anda menggunakan situs web dan aplikasi seluler kami.</p>
                <p>Dengan menggunakan platform Al-Kutub, Anda menyetujui pengumpulan dan penggunaan informasi sesuai dengan kebijakan ini.</p>
            </section>

            <hr class="policy-divider">

            <section id="pengumpulan-data" class="policy-section">
                <h3>2. Pengumpulan Data</h3>
                <p>Kami mengumpulkan beberapa jenis informasi untuk menyediakan dan meningkatkan layanan perpustakaan digital kami kepada Anda:</p>
                <ul>
                    <li><strong>Informasi Profil:</strong> Saat Anda mendaftar akun, kami menyimpan nama lengkap Anda, alamat email, serta foto profil jika Anda mengunggahnya.</li>
                    <li><strong>Data Aktivitas Membaca:</strong> Untuk mendukung fitur sinkronisasi progres membaca, kami menyimpan riwayat kitab yang dibuka, bookmark halaman, catatan pembaca, dan persentase penyelesaian kitab.</li>
                    <li><strong>Data Teknis:</strong> Kami mencatat jenis perangkat Anda, versi sistem operasi, token notifikasi FCM, alamat IP, dan waktu akses untuk tujuan optimasi performa serta keamanan platform.</li>
                </ul>
            </section>

            <hr class="policy-divider">

            <section id="penggunaan-data" class="policy-section">
                <h3>3. Penggunaan Data</h3>
                <p>Kami menggunakan data pribadi Anda untuk tujuan-tujuan berikut:</p>
                <ol>
                    <li>Menyediakan layanan perpustakaan digital, termasuk menyinkronkan progres membaca Anda ("Lanjutkan Membaca") secara real-time di seluruh perangkat Anda.</li>
                    <li>Mengirimkan notifikasi pembaruan kitab terbaru, diskusi halaqah baru, atau pengumuman penting melalui push-notification.</li>
                    <li>Menganalisis statistik penggunaan secara anonim untuk meningkatkan fungsionalitas dan menambah koleksi kitab baru yang diminati oleh komunitas.</li>
                    <li>Mencegah penyalahgunaan, spam, atau tindakan ilegal yang dapat merugikan keamanan pengguna lain.</li>
                </ol>
            </section>

            <hr class="policy-divider">

            <section id="perlindungan-data" class="policy-section">
                <h3>4. Keamanan & Perlindungan</h3>
                <p>Keamanan data Anda adalah prioritas utama kami. Kami menerapkan langkah-langkah keamanan teknis dan organisasional yang dirancang untuk melindungi data pribadi Anda dari akses tidak sah, kehilangan, atau penyalahgunaan:</p>
                <p>Semua transmisi data antara perangkat Anda dan server kami dienkripsi menggunakan protokol aman (SSL/TLS). Selain itu, kami melakukan audit berkala terhadap sistem keamanan kami untuk meminimalkan risiko kebocoran data.</p>
            </section>

            <hr class="policy-divider">

            <section id="hak-pengguna" class="policy-section">
                <h3>5. Hak Pengguna</h3>
                <p>Anda memiliki hak penuh atas data pribadi Anda yang tersimpan di platform kami:</p>
                <ul>
                    <li><strong>Hak Akses & Koreksi:</strong> Anda dapat melihat dan memperbarui informasi profil Anda secara mandiri di halaman pengaturan akun.</li>
                    <li><strong>Hak Penghapusan:</strong> Anda berhak meminta penghapusan akun serta seluruh riwayat membaca Anda secara permanen dengan menghubungi tim dukungan kami.</li>
                </ul>
            </section>

            <hr class="policy-divider">

            <section id="kontak" class="policy-section" style="margin-bottom: 0;">
                <h3>6. Hubungi Kami</h3>
                <p>Jika Anda memiliki pertanyaan, kekhawatiran, atau keluhan mengenai Kebijakan Privasi ini, silakan hubungi tim perlindungan data kami melalui:</p>
                <p style="margin-top: 10px;">
                    <i class="far fa-envelope" style="color: #1B5E3B; margin-right: 8px;"></i> <strong>Email:</strong> privacy@al-kutub.id <br>
                    <i class="fab fa-whatsapp" style="color: #1B5E3B; margin-right: 8px; margin-top: 8px;"></i> <strong>WhatsApp Support:</strong> +62 812-3456-7890
                </p>
            </section>

        </div>

    </div>
</div>

<style>
    .page-header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-header-left { display: flex; align-items: center; gap: 12px; }
    .page-header-icon { color: #1B5E3B; font-size: 26px; }
    .page-header-title { font-size: 22px; font-weight: 800; color: #1B5E3B; margin: 0; }

    .privacy-container {
        max-width: 1000px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .privacy-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
        align-items: start;
    }

    .privacy-toc {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 24px;
        position: sticky;
        top: 25px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.01);
    }

    .privacy-toc h3 {
        font-size: 16px;
        font-weight: 800;
        color: #2D3748;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1.5px solid #F1F5F9;
    }

    .privacy-toc ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .toc-link {
        display: block;
        padding: 10px 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: #718096;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .toc-link:hover, .toc-link.active {
        color: #1B5E3B;
        background: #EAF4EE;
    }

    .privacy-content-card {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .policy-section h3 {
        font-size: 18px;
        font-weight: 800;
        color: #2D3748;
        margin-bottom: 15px;
    }

    .policy-section p {
        font-size: 14.5px;
        color: #4A5568;
        line-height: 1.7;
        margin-bottom: 12px;
    }

    .policy-section ul, .policy-section ol {
        padding-left: 20px;
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .policy-section li {
        font-size: 14px;
        color: #4A5568;
        line-height: 1.6;
    }

    .policy-divider {
        border: none;
        border-top: 1.5px solid #F1F5F9;
        margin: 30px 0;
    }

    @media (max-width: 768px) {
        .privacy-layout {
            grid-template-columns: 1fr;
        }
        .privacy-toc {
            position: relative;
            top: 0;
            margin-bottom: 15px;
        }
        .privacy-content-card {
            padding: 24px;
        }
    }
</style>

<script>
    function scrollToSection(event, id) {
        event.preventDefault();
        
        const section = document.getElementById(id);
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Update active toc class
        const links = document.querySelectorAll('.toc-link');
        links.forEach(l => l.classList.remove('active'));
        event.currentTarget.classList.add('active');
    }

    // Scroll listener to update active TOC link dynamically
    document.addEventListener('DOMContentLoaded', function() {
        const sections = document.querySelectorAll('.policy-section');
        const links = document.querySelectorAll('.toc-link');

        window.addEventListener('scroll', function() {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.scrollY >= sectionTop - 100) {
                    current = section.getAttribute('id');
                }
            });

            if (current) {
                links.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('onclick').includes(current)) {
                        link.classList.add('active');
                    }
                });
            }
        });
    });
</script>

@endsection
