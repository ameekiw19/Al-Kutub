@extends('TemplateUser')

@section('konten')

<div class="page-header-bar">
    <div class="page-header-left">
        <i class="fas fa-paper-plane page-header-icon"></i>
        <h2 class="page-header-title">Hubungi Kami</h2>
    </div>
</div>

<div class="contact-container">
    <div class="contact-grid">
        
        <!-- Left: Contact Form -->
        <div class="contact-form-card">
            <h3>Kirim Masukan atau Laporan</h3>
            <p>Ada saran, pertanyaan, atau menemukan masalah? Sampaikan pesan Anda di bawah ini.</p>
            
            <form id="contactForm" onsubmit="handleContactSubmit(event)">
                <div class="input-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" value="{{ Auth::user()->name ?? '' }}" required placeholder="Masukkan nama lengkap Anda">
                </div>
                
                <div class="input-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" value="{{ Auth::user()->email ?? '' }}" required placeholder="Masukkan email aktif Anda">
                </div>

                <div class="input-group">
                    <label for="subject">Topik Bantuan</label>
                    <select id="subject" required>
                        <option value="" disabled selected>Pilih topik bantuan...</option>
                        <option value="Saran Kitab Baru">Saran Kitab Baru</option>
                        <option value="Laporan Eror/Koreksi">Laporan Eror/Koreksi Sistem</option>
                        <option value="Masalah Akun/Akses">Masalah Akun/Akses</option>
                        <option value="Pertanyaan Umum">Pertanyaan Umum</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="message">Pesan Anda</label>
                    <textarea id="message" rows="5" required placeholder="Tuliskan detail pertanyaan atau masukan Anda di sini..."></textarea>
                </div>

                <button type="submit" class="btn-submit-contact">
                    Kirim Pesan <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <!-- Right: Support Channels -->
        <div class="support-channels-column">
            
            <!-- Channel 1: WhatsApp Support -->
            <a href="https://wa.me/6281234567890" target="_blank" class="channel-card whatsapp-channel">
                <div class="channel-icon-wrapper">
                    <i class="fab fa-whatsapp channel-icon"></i>
                </div>
                <div class="channel-details">
                    <h4>WhatsApp Support</h4>
                    <p>Respon instan dari tim admin</p>
                    <span class="channel-link-text">Mulai Obrolan <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Channel 2: Email Support -->
            <a href="mailto:support@al-kutub.id" class="channel-card email-channel">
                <div class="channel-icon-wrapper">
                    <i class="far fa-envelope channel-icon"></i>
                </div>
                <div class="channel-details">
                    <h4>Email Layanan</h4>
                    <p>support@al-kutub.id</p>
                    <span class="channel-link-text">Kirim Email <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>

            <!-- Channel 3: Operational Info -->
            <div class="channel-card info-channel">
                <div class="channel-icon-wrapper">
                    <i class="far fa-clock channel-icon"></i>
                </div>
                <div class="channel-details">
                    <h4>Jam Operasional Layanan</h4>
                    <p>Senin - Jum'at: 08:00 - 17:00 WIB</p>
                    <p class="sub-detail">Sabtu - Minggu & Hari Libur: Slow Response</p>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
    .page-header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-header-left { display: flex; align-items: center; gap: 12px; }
    .page-header-icon { color: #1B5E3B; font-size: 26px; }
    .page-header-title { font-size: 22px; font-weight: 800; color: #1B5E3B; margin: 0; }

    .contact-container {
        max-width: 1000px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 30px;
    }

    .contact-form-card {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 35px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .contact-form-card h3 {
        font-size: 20px;
        font-weight: 800;
        color: #2D3748;
        margin-bottom: 8px;
    }

    .contact-form-card p {
        font-size: 14px;
        color: #718096;
        margin-bottom: 25px;
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .input-group label {
        font-size: 13.5px;
        font-weight: 600;
        color: #4A5568;
    }

    .input-group input, 
    .input-group select, 
    .input-group textarea {
        width: 100%;
        border: 1.5px solid #E2E8F0;
        border-radius: 14px;
        padding: 12px 16px;
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        color: #2D3748;
        outline: none;
        transition: all 0.3s ease;
    }

    .input-group input:focus, 
    .input-group select:focus, 
    .input-group textarea:focus {
        border-color: #1B5E3B;
        box-shadow: 0 4px 15px rgba(27, 94, 59, 0.08);
    }

    .btn-submit-contact {
        width: 100%;
        background: linear-gradient(135deg, #1B5E3B 0%, #1A4A30 100%);
        color: white;
        border: none;
        border-radius: 14px;
        padding: 14px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(27, 94, 59, 0.2);
    }

    .btn-submit-contact:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(27, 94, 59, 0.3);
    }

    .support-channels-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .channel-card {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 18px;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.01);
        transition: all 0.3s ease;
    }

    .channel-card:hover {
        border-color: rgba(27, 94, 59, 0.3);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .channel-icon-wrapper {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .whatsapp-channel .channel-icon-wrapper {
        background: #E6F7ED;
        color: #25D366;
    }

    .email-channel .channel-icon-wrapper {
        background: #EEF2F6;
        color: #3182CE;
    }

    .info-channel .channel-icon-wrapper {
        background: #FFF9E6;
        color: #DD6B20;
    }

    .channel-details h4 {
        font-size: 15.5px;
        font-weight: 700;
        color: #2D3748;
        margin-bottom: 4px;
    }

    .channel-details p {
        font-size: 13px;
        color: #718096;
        margin: 0;
    }

    .channel-details .sub-detail {
        font-size: 11px;
        margin-top: 3px;
    }

    .channel-link-text {
        font-size: 12px;
        font-weight: 700;
        color: #1B5E3B;
        margin-top: 8px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: gap 0.2s ease;
    }

    .channel-card:hover .channel-link-text {
        gap: 8px;
    }

    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
        .contact-form-card {
            padding: 24px;
        }
    }
</style>

<script>
    function handleContactSubmit(event) {
        event.preventDefault();
        
        const btn = document.querySelector('.btn-submit-contact');
        const origContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

        setTimeout(() => {
            Swal.fire({
                title: 'Pesan Terkirim!',
                text: 'Terima kasih atas masukan Anda. Tim dukungan Al-Kutub akan segera membalas email Anda.',
                icon: 'success',
                confirmButtonColor: '#1B5E3B',
                confirmButtonText: 'Baik'
            }).then(() => {
                document.getElementById('contactForm').reset();
                btn.disabled = false;
                btn.innerHTML = origContent;
            });
        }, 1500);
    }
</script>

@endsection
