@extends('TemplateUser')

@section('konten')

<div class="page-header-bar">
    <div class="page-header-left">
        <i class="fas fa-question-circle page-header-icon"></i>
        <h2 class="page-header-title">Pertanyaan yang Sering Diajukan (FAQ)</h2>
    </div>
</div>

<div class="faq-container">
    <!-- Live Search Bar -->
    <div class="search-box-wrapper">
        <div class="search-input-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="faqSearchInput" placeholder="Cari pertanyaan atau bantuan di sini..." onkeyup="filterFAQ()">
        </div>
    </div>

    <!-- FAQ Accordion List -->
    <div class="faq-list" id="faqList">
        
        <!-- FAQ Item 1 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Apa itu platform Al-Kutub?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Al-Kutub adalah perpustakaan digital premium yang dirancang khusus untuk menyimpan, membaca, dan mempelajari kitab-kitab klasik (turots) maupun kontemporer secara komprehensif. Platform ini hadir untuk mempermudah santri, pelajar, akademisi, dan pecinta ilmu mengakses khazanah keislaman di mana saja dan kapan saja.</p>
            </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Bagaimana cara menggunakan fitur "Lanjutkan Membaca"?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Fitur "Lanjutkan Membaca" disinkronkan secara otomatis dan real-time di seluruh perangkat Anda (Web & Android). Ketika Anda membaca kitab sampai halaman tertentu dan menutupnya, sistem akan menyimpan posisi terakhir Anda. Saat Anda membuka halaman utama kembali, Anda cukup menekan tombol emas <strong>"Baca Sekarang"</strong> atau <strong>"Lanjutkan Membaca"</strong> untuk langsung melanjutkan ke halaman terakhir secara presisi.</p>
            </div>
        </div>

        <!-- FAQ Item 3 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Bagaimana cara menandai halaman tertentu (Bookmark)?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Saat sedang membaca kitab di PDF Reader, Anda dapat mengklik tombol ikon penanda (Bookmark) di baris navigasi atas atau kanan pembaca. Anda bisa memberikan label kustom pada penanda tersebut untuk memudahkan Anda melompat kembali ke halaman tersebut kapan saja melalui tab "Bookmark Saya".</p>
            </div>
        </div>

        <!-- FAQ Item 4 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Apakah kitab-kitab di Al-Kutub dapat diunduh untuk dibaca offline?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Ya! Anda dapat mengunduh versi PDF dari setiap kitab berlisensi publik langsung dengan menekan tombol unduh (ikon download) di halaman detail kitab. Setelah diunduh, file tersebut dapat disimpan di perangkat lokal Anda.</p>
            </div>
        </div>

        <!-- FAQ Item 5 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Bagaimana cara berpartisipasi dalam Halaqah Diskusi?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Setiap kitab memiliki halaman "Halaqah Diskusi" tersendiri. Di sana, Anda dapat membuat utas (thread) pertanyaan atau pembahasan baru mengenai isi kitab tersebut, serta membalas diskusi yang sedang aktif. Fitur ini dirancang untuk meniru tradisi halaqah ilmiah secara interaktif di era digital.</p>
            </div>
        </div>

        <!-- FAQ Item 6 -->
        <div class="faq-item">
            <button class="faq-question" onclick="toggleAccordion(this)">
                <span>Apakah ada batasan jumlah kitab yang dapat saya baca?</span>
                <i class="fas fa-chevron-down faq-arrow"></i>
            </button>
            <div class="faq-answer">
                <p>Tidak ada batasan sama sekali. Seluruh koleksi kitab yang terbit di Al-Kutub dapat diakses secara gratis dan terbuka 24/7 untuk mendukung penyebaran ilmu pengetahuan dan pendidikan Islam seluas-luasnya.</p>
            </div>
        </div>

    </div>
</div>

<style>
    .page-header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-header-left { display: flex; align-items: center; gap: 12px; }
    .page-header-icon { color: #1B5E3B; font-size: 26px; }
    .page-header-title { font-size: 22px; font-weight: 800; color: #1B5E3B; margin: 0; }

    .faq-container {
        max-width: 900px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .search-box-wrapper {
        margin-bottom: 30px;
    }

    .search-input-container {
        display: flex;
        align-items: center;
        background: white;
        border: 1.5px solid #E2E8F0;
        border-radius: 20px;
        padding: 6px 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: all 0.3s ease;
    }

    .search-input-container:focus-within {
        border-color: #1B5E3B;
        box-shadow: 0 4px 20px rgba(27, 94, 59, 0.1);
    }

    .search-icon {
        color: #A0AEC0;
        font-size: 16px;
        margin-right: 12px;
    }

    #faqSearchInput {
        width: 100%;
        border: none;
        outline: none;
        font-size: 15px;
        font-family: 'Poppins', sans-serif;
        color: #2D3748;
        padding: 10px 0;
    }

    .faq-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .faq-item {
        background: white;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        transition: all 0.3s ease;
    }

    .faq-item:hover {
        border-color: rgba(27, 94, 59, 0.3);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .faq-question {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-align: left;
        background: none;
        border: none;
        padding: 20px 25px;
        font-size: 16px;
        font-weight: 700;
        color: #2D3748;
        cursor: pointer;
        outline: none;
        transition: all 0.2s ease;
        font-family: 'Poppins', sans-serif;
    }

    .faq-question:hover {
        color: #1B5E3B;
    }

    .faq-arrow {
        color: #A0AEC0;
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .faq-item.active {
        border-color: #1B5E3B;
    }

    .faq-item.active .faq-question {
        color: #1B5E3B;
        padding-bottom: 12px;
    }

    .faq-item.active .faq-arrow {
        transform: rotate(180deg);
        color: #1B5E3B;
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
        background: #F8FAF9;
    }

    .faq-answer p {
        padding: 0 25px 20px 25px;
        font-size: 14.5px;
        color: #4A5568;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .faq-question {
            font-size: 15px;
            padding: 16px 20px;
        }
        .faq-answer p {
            padding: 0 20px 16px 20px;
            font-size: 13.5px;
        }
    }
</style>

<script>
    function toggleAccordion(button) {
        const item = button.parentElement;
        const answer = button.nextElementSibling;
        
        // Close other items
        const allItems = document.querySelectorAll('.faq-item');
        allItems.forEach(i => {
            if (i !== item && i.classList.contains('active')) {
                i.classList.remove('active');
                i.querySelector('.faq-answer').style.maxHeight = null;
            }
        });

        // Toggle current item
        item.classList.toggle('active');
        if (item.classList.contains('active')) {
            answer.style.maxHeight = answer.scrollHeight + "px";
        } else {
            answer.style.maxHeight = null;
        }
    }

    function filterFAQ() {
        const input = document.getElementById('faqSearchInput');
        const filter = input.value.toLowerCase();
        const list = document.getElementById('faqList');
        const items = list.getElementsByClassName('faq-item');

        for (let i = 0; i < items.length; i++) {
            const question = items[i].getElementsByClassName('faq-question')[0].innerText;
            const answer = items[i].getElementsByClassName('faq-answer')[0].innerText;
            
            if (question.toLowerCase().indexOf(filter) > -1 || answer.toLowerCase().indexOf(filter) > -1) {
                items[i].style.display = "";
            } else {
                items[i].style.display = "none";
                // collapse if open
                if (items[i].classList.contains('active')) {
                    items[i].classList.remove('active');
                    items[i].getElementsByClassName('faq-answer')[0].style.maxHeight = null;
                }
            }
        }
    }
</script>

@endsection
