@extends('TemplateUser')

@section('konten')

@php
    $totalBooks = \App\Models\Kitab::count();
    try {
        $totalCategories = \App\Models\CategoryKatalog::where('is_active', true)->count();

        if ($totalCategories === 0) {
            $totalCategories = \App\Models\Kitab::query()
                ->whereNotNull('kategori')
                ->where('kategori', '!=', '')
                ->distinct()
                ->count('kategori');
        }
    } catch (\Throwable $e) {
        $totalCategories = \App\Models\Kitab::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->count('kategori');
    }
    $totalReaders = \App\Models\Kitab::sum('views') ?: 0;
    
    function formatCompact($value) {
        if ($value >= 1000000) return round($value / 1000000, 1) . 'M';
        if ($value >= 1000) return round($value / 1000, 1) . 'K';
        return $value;
    }

    $gradients = [
        'linear-gradient(135deg, #1B5E3B, #2E7D32)',
        'linear-gradient(135deg, #C8A951, #B29544)',
        'linear-gradient(135deg, #2C3E50, #34495E)',
        'linear-gradient(135deg, #E67E22, #D35400)',
        'linear-gradient(135deg, #8E44AD, #9B59B6)',
    ];
@endphp

<!-- Android-Style Home Header -->
<div class="home-header">
    <div class="home-header-top">
        <div class="home-header-titles">
            <span class="home-date">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM') }}</span>
            <h1 class="home-greeting">Ahlan, {{ strtok(Auth::user()->username, " ") }}!</h1>
            <p class="home-bismillah">بِسْمِ اللَّهِ — Mari mulai belajar hari ini</p>
        </div>
        <a href="{{ route('account.edit') }}" class="home-avatar" title="Lihat Profil">
            @if(Auth::user()->profile_picture)
                <img src="{{ url('profile_pictures/' . Auth::user()->profile_picture) }}" alt="">
            @else
                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
            @endif
        </a>
    </div>
</div>

<div class="home-content">

    <!-- Premium Mutiara Hikmah sliding carousel Card -->
    <div class="mutiara-hikmah-card" style="
        background: linear-gradient(135deg, #FFFFFF 0%, #FAF9F6 100%);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(27, 94, 59, 0.04);
        position: relative;
        overflow: hidden;
    ">
        <div style="
            position: absolute;
            top: -20px;
            right: -20px;
            font-size: 120px;
            color: rgba(200, 169, 81, 0.05);
            font-family: 'Georgia', serif;
            font-weight: 900;
            line-height: 1;
            pointer-events: none;
            z-index: 1;
        ">“</div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; position: relative; z-index: 2;">
            <i class="fas fa-star" style="color: var(--accent-color); font-size: 14px;"></i>
            <span style="font-size: 12px; font-weight: 700; color: var(--primary-color); letter-spacing: 1px; text-transform: uppercase;">Mutiara Hikmah</span>
        </div>
        
        <!-- Slider Window Container -->
        <div class="wisdom-slider-wrapper" style="position: relative; overflow: hidden; width: 100%; min-height: 90px; z-index: 2;">
            <div class="wisdom-slider-track" style="display: flex; transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); width: 100%;">
                <div class="wisdom-slide-item" style="flex: 0 0 100%; width: 100%;">
                    <p style="font-size: 15px; font-weight: 500; color: var(--text-color); line-height: 1.6; margin-bottom: 12px; font-style: italic; min-height: 54px;">
                        "Memuat mutiara hikmah..."
                    </p>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; position: relative; z-index: 2; margin-top: 10px;">
            <!-- Dots Indicators -->
            <div class="wisdom-dots" style="display: flex; gap: 6px;"></div>

            <button id="btnCopyQuote" style="
                background: rgba(27, 94, 59, 0.06);
                border: none;
                padding: 6px 12px;
                border-radius: 10px;
                color: var(--primary-color);
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: 0.2s;
                display: flex;
                align-items: center;
                gap: 6px;
            ">
                <i class="far fa-copy"></i> Salin
            </button>
        </div>
    </div>
    <!-- Featured Lanjutkan Membaca Hero Card -->
    @if(isset($history) && count($history) > 0)
        @php
            $latestRead = $history->first();
            $percentage = 0;
            if ($latestRead && $latestRead->total_pages > 0) {
                $percentage = round(($latestRead->current_page / $latestRead->total_pages) * 100);
            }
        @endphp

        @if($latestRead && $latestRead->kitab)
        <div class="resume-hero-card" style="
            background: linear-gradient(135deg, #1B5E3B 0%, #2D7A52 50%, #1A4A30 100%);
            border-radius: 24px;
            padding: 28px;
            margin-top: 24px;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(27, 94, 59, 0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        ">
            <!-- Decorative Background Element -->
            <div style="
                position: absolute;
                bottom: -50px;
                right: -50px;
                width: 250px;
                height: 250px;
                background: radial-gradient(circle, rgba(200, 169, 81, 0.15) 0%, rgba(200, 169, 81, 0) 70%);
                pointer-events: none;
                z-index: 1;
            "></div>

            <div style="flex: 1; z-index: 2;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                    <span style="
                        background: rgba(200, 169, 81, 0.2);
                        color: #C8A951;
                        padding: 4px 12px;
                        border-radius: 12px;
                        font-size: 11px;
                        font-weight: 700;
                        letter-spacing: 1px;
                        text-transform: uppercase;
                        border: 1px solid rgba(200, 169, 81, 0.3);
                    ">
                        <i class="fas fa-bookmark" style="margin-right: 4px;"></i> Lanjutkan Membaca
                    </span>
                    <span style="font-size: 12px; color: rgba(255, 255, 255, 0.7); font-weight: 500;">
                        {{ $latestRead->time_ago ?: 'Baru saja' }}
                    </span>
                </div>

                <h2 style="font-size: 22px; font-weight: 800; margin-bottom: 6px; line-height: 1.3; letter-spacing: -0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                    {{ $latestRead->kitab->judul }}
                </h2>
                <p style="font-size: 14px; color: rgba(255, 255, 255, 0.85); font-weight: 500; margin-bottom: 24px; display: flex; align-items: center; gap: 6px;">
                    <i class="fas fa-user-nib" style="font-size: 12px; color: #C8A951;"></i> {{ $latestRead->kitab->penulis }}
                </p>

                <!-- Reading Progress Bar -->
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: rgba(255, 255, 255, 0.9);">
                        <span>Progres Membaca</span>
                        <span style="color: #C8A951; font-weight: 700;">{{ $percentage }}% Selesai</span>
                    </div>
                    <div style="width: 100%; height: 8px; background: rgba(255, 255, 255, 0.15); border-radius: 10px; overflow: hidden; position: relative;">
                        <div style="
                            width: {{ $percentage }}%;
                            height: 100%;
                            background: linear-gradient(90deg, #C8A951 0%, #E6C875 100%);
                            border-radius: 10px;
                            transition: width 0.6s ease;
                        "></div>
                    </div>
                    <div style="margin-top: 6px; font-size: 12px; color: rgba(255, 255, 255, 0.7); font-weight: 500;">
                        Terakhir di Halaman <strong>{{ $latestRead->current_page }}</strong> dari {{ $latestRead->total_pages ?: '?' }} Halaman
                    </div>
                </div>

                <!-- Action Button -->
                <a href="{{ route('kitab.read', ['id_kitab' => $latestRead->kitab->id_kitab, 'resume' => 1]) }}" class="resume-action-btn" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    background: #C8A951;
                    color: #1A2E1A;
                    padding: 12px 24px;
                    border-radius: 14px;
                    font-size: 14px;
                    font-weight: 700;
                    text-decoration: none;
                    box-shadow: 0 5px 15px rgba(200, 169, 81, 0.3);
                    transition: all 0.2s ease;
                ">
                    <i class="fas fa-play" style="font-size: 11px;"></i> Baca Sekarang
                </a>
            </div>

            <!-- Floating 3D Book Cover Cover Wrapper -->
            <div class="resume-hero-cover-wrapper" style="
                position: relative;
                width: 110px;
                height: 160px;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 2;
                perspective: 1000px;
            ">
                <div class="resume-hero-cover-inner" style="
                    width: 100%;
                    height: 100%;
                    transform: rotateY(-15deg) rotateX(10deg);
                    transform-style: preserve-3d;
                    transition: all 0.5s ease;
                    box-shadow: 10px 10px 25px rgba(0, 0, 0, 0.4);
                    border-radius: 12px;
                    overflow: hidden;
                ">
                    @if($latestRead->kitab->cover)
                        <img src="{{ asset('cover/'.$latestRead->kitab->cover) }}" alt="{{ $latestRead->kitab->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(135deg, #C8A951 0%, #B09240 100%);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">
                            <i class="fas fa-book" style="font-size: 32px; color: #FFFFFF;"></i>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <style>
            .resume-hero-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px rgba(27, 94, 59, 0.35);
            }
            .resume-hero-card:hover .resume-hero-cover-inner {
                transform: rotateY(-5deg) rotateX(5deg) scale(1.05);
                box-shadow: 15px 15px 30px rgba(0, 0, 0, 0.5);
            }
            .resume-action-btn:hover {
                background: #D8B961;
                transform: scale(1.03);
                box-shadow: 0 8px 20px rgba(200, 169, 81, 0.4);
            }
            
            /* Responsive adjustments */
            @media (max-width: 576px) {
                .resume-hero-card {
                    flex-direction: column-reverse;
                    align-items: flex-start;
                    padding: 20px;
                    gap: 20px;
                }
                .resume-hero-cover-wrapper {
                    width: 90px;
                    height: 130px;
                    align-self: center;
                }
            }
        </style>
        @endif
    @endif

    <!-- Continue Reading Section (History) -->
    @if(isset($history) && count($history) > 0)
    <section class="home-section">
        <div class="section-header">
            <div class="section-title-wrap">
                <i class="fas fa-history section-icon"></i>
                <h2 class="section-title">Terakhir Dibaca</h2>
            </div>
            <a href="{{ route('history.index') }}" class="section-action">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="horizontal-scroll-container pb-2">
            @foreach ($history as $h)
                @if($h->kitab)
                <a href="{{ route('kitab.read', ['id_kitab' => $h->kitab->id_kitab, 'resume' => 1]) }}" class="history-item-card">
                    <div class="history-item-img">
                        @if($h->kitab->cover)
                            <img src="{{ asset('cover/'.$h->kitab->cover) }}" alt="{{ $h->kitab->judul }}">
                        @else
                            <div class="placeholder"><i class="fas fa-book"></i></div>
                        @endif
                    </div>
                    <div class="history-item-info">
                        <h3>{{ \Illuminate\Support\Str::limit($h->kitab->judul, 25) }}</h3>
                        <p>Lanjut membaca →</p>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
    </section>
    @endif

    <!-- Featured Book Section (Unggulan Hari Ini) -->
    @if(isset($featuredKitab))
    <section class="home-section">
        <style>
            .featured-hero-card {
                background: linear-gradient(135deg, #C8A951 0%, #A67C20 100%);
                border-radius: 24px;
                padding: 30px;
                color: white;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 30px;
                position: relative;
                overflow: hidden;
                box-shadow: 0 15px 35px rgba(200, 169, 81, 0.25);
                margin-bottom: 25px;
            }
            .featured-hero-card::after {
                content: '';
                position: absolute;
                width: 250px;
                height: 250px;
                background: rgba(255, 255, 255, 0.08);
                border-radius: 50%;
                bottom: -80px;
                right: -80px;
                pointer-events: none;
            }
            .featured-hero-content {
                flex: 1;
                z-index: 1;
            }
            .featured-badge {
                background: rgba(255, 255, 255, 0.2);
                border: 1px solid rgba(255, 255, 255, 0.4);
                padding: 6px 12px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1px;
                display: inline-block;
                text-transform: uppercase;
                margin-bottom: 15px;
            }
            .featured-badge i {
                margin-right: 4px;
            }
            .featured-title {
                font-size: 26px;
                font-weight: 800;
                line-height: 1.3;
                margin-bottom: 8px;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
            }
            .featured-author {
                font-size: 14px;
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 6px;
            }
            .featured-author i {
                font-size: 12px;
            }
            .featured-action-btn {
                background: white;
                color: #A67C20;
                border: none;
                padding: 12px 28px;
                font-size: 14px;
                font-weight: 700;
                border-radius: 14px;
                cursor: pointer;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                text-decoration: none;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            }
            .featured-action-btn:hover {
                background: #fdfdfd;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            }
            .featured-cover-wrapper {
                width: 100px;
                height: 145px;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
                z-index: 1;
                flex-shrink: 0;
                transform: rotateY(-3deg) rotateX(3deg);
                transition: all 0.5s ease;
            }
            .featured-hero-card:hover .featured-cover-wrapper {
                transform: rotateY(-5deg) rotateX(5deg) scale(1.05);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            }
            @media (max-width: 576px) {
                .featured-hero-card {
                    flex-direction: column-reverse;
                    align-items: flex-start;
                    padding: 20px;
                    gap: 20px;
                }
                .featured-cover-wrapper {
                    width: 90px;
                    height: 130px;
                    align-self: center;
                }
            }
        </style>
        <div class="featured-hero-card">
            <div class="featured-hero-content">
                <span class="featured-badge"><i class="fas fa-star"></i> Unggulan Hari Ini</span>
                <h1 class="featured-title">{{ $featuredKitab->judul }}</h1>
                <div class="featured-author">
                    <i class="fas fa-feather-alt"></i> {{ $featuredKitab->penulis }}
                </div>
                <a href="{{ route('kitab.view', $featuredKitab->id_kitab) }}" class="featured-action-btn">
                    Baca Sekarang <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="featured-cover-wrapper">
                @if($featuredKitab->cover && file_exists(public_path('cover/'.$featuredKitab->cover)))
                    <img src="{{ asset('cover/'.$featuredKitab->cover) }}" alt="{{ $featuredKitab->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1B5E3B 0%, #1A4A30 100%); display: flex; align-items: center; justify-content: center; font-size: 24px; color: white;">
                        <i class="fas fa-book"></i>
                    </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- Popular Books Section (Grid View) -->
    <section class="home-section">
        <div class="section-header">
            <div class="section-title-wrap">
                <i class="fas fa-chart-line section-icon"></i>
                <h2 class="section-title">Kitab Populer</h2>
            </div>
        </div>
        
        <div class="horizontal-scroll-container pb-2 px-1">
            @forelse ($populer as $k)
                <div class="home-grid-card">
                    <a href="{{ route('kitab.view', $k->id_kitab) }}" class="card-link">
                        <div class="card-cover">
                            @if($k->cover && file_exists(public_path('cover/'.$k->cover)))
                                <img src="{{ asset('cover/'.$k->cover) }}" alt="{{ $k->judul }}" loading="lazy">
                            @else
                                <div class="premium-placeholder" style="background: {{ $gradients[$k->id_kitab % count($gradients)] }}">
                                    <span class="p-initials">{{ substr($k->judul, 0, 1) }}</span>
                                    <i class="fas fa-book-open p-icon"></i>
                                </div>
                            @endif
                        </div>
                    </a>
                    
                    <a href="{{ route('kitab.view', $k->id_kitab) }}" class="card-title-link">
                        <h3 class="card-title">{{ $k->judul }}</h3>
                    </a>
                    <p class="card-author">{{ $k->penulis }}</p>
                    
                    <div class="card-actions">
                        <span class="card-views">{{ formatCompact($k->views ?? 0) }} pembaca</span>
                        <button class="btn-bookmark bookmark-btn {{ in_array($k->id_kitab, $bookmarkedIds ?? []) ? 'active' : '' }}" data-id="{{ $k->id_kitab }}">
                            @if(in_array($k->id_kitab, $bookmarkedIds ?? []))
                                <i class="fas fa-bookmark"></i>
                            @else
                                <i class="far fa-bookmark"></i>
                            @endif
                        </button>
                    </div>
                </div>
            @empty
                <div class="empty-state">Belum ada kitab populer</div>
            @endforelse
        </div>
    </section>

    <!-- Rekomendasi 
    @if(isset($rekomendasi) && $rekomendasi->count() > 0)
    <section class="home-section">
        ... matching style above...
    </section>
    @endif
    -->

    <!-- All Books Section (List View) -->
    <section class="home-section">
        <div class="section-header">
            <div class="section-title-wrap">
                <i class="fas fa-book-open section-icon"></i>
                <h2 class="section-title">Semua Kitab</h2>
            </div>
        </div>

        <div id="kitabListContainer" class="books-list-container">
            @include('partials.kitab_list', ['kitab' => $kitab, 'bookmarkedIds' => $bookmarkedIds])
        </div>

        <div id="paginationContainer" class="pagination-wrap">
            {{ $kitab->links() }}
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Daily Islamic Wisdom Quotes array
    const mutiaraQuotes = [
        { text: "Barangsiapa yang menuntut ilmu untuk mendebat orang-orang bodoh, atau untuk menyombongkan diri di hadapan para ulama, atau untuk menarik perhatian manusia, maka Allah akan memasukkannya ke dalam neraka.", author: "Hadits Riwayat Tirmidzi" },
        { text: "Ilmu itu bukanlah dengan banyaknya meriwayatkan (hafalan), melainkan ilmu itu adalah cahaya yang Allah letakkan di dalam hati.", author: "Imam Malik bin Anas" },
        { text: "Bila engkau ingin tahu tingkat keimananmu, perhatikanlah caramu memperlakukan orang lain ketika engkau sedang marah.", author: "Imam Al-Ghazali" },
        { text: "Barangsiapa yang tidak tahan menanggung lelahnya belajar, maka ia harus menahan perihnya kebodohan.", author: "Imam Asy-Syafii" },
        { text: "Janganlah engkau menuntut ilmu melainkan karena tiga hal: untuk mendekatkan diri kepada Allah, menghilangkan kebodohan dari dirimu, dan mengamalkannya.", author: "Imam Sufyan Ats-Tsauri" },
        { text: "Obat hati itu ada lima perkara: membaca Al-Qur'an dengan tadabur, mengosongkan perut (berpuasa), mendirikan shalat malam (tahajjud), merendahkan diri di hadapan Allah di sepertiga malam, dan bermajelis dengan orang-orang shalih.", author: "Imam Ibrahim Al-Khawwas" },
        { text: "Bila hati dipenuhi dengan kecintaan kepada dunia, maka nasehat tidak akan mempan baginya, laksana air yang mengalir di atas batu licin.", author: "Syaikh Fudhail bin Iyadh" }
    ];

    let currentSlide = 0;
    let quotesList = [];
    const copyBtn = document.getElementById('btnCopyQuote');

    async function loadWisdomQuotes() {
        try {
            const response = await fetch('/api/v1/mutiara-hikmah');
            if (response.ok) {
                const res = await response.json();
                if (res && res.success && Array.isArray(res.data) && res.data.length > 0) {
                    quotesList = res.data;
                }
            }
        } catch (e) {
            console.warn('API quotes fetch failed, using fallback array', e);
        }
        
        if (quotesList.length === 0) {
            quotesList = mutiaraQuotes;
        }
        
        renderSlider();
    }
    
    function renderSlider() {
        const track = document.querySelector('.wisdom-slider-track');
        const dotsContainer = document.querySelector('.wisdom-dots');
        
        if (!track || !dotsContainer) return;
        
        track.innerHTML = '';
        dotsContainer.innerHTML = '';
        
        quotesList.forEach((q, index) => {
            const slide = document.createElement('div');
            slide.className = 'wisdom-slide-item';
            slide.style.flex = '0 0 100%';
            slide.style.width = '100%';
            slide.style.boxSizing = 'border-box';
            
            const textContent = q.quote || q.text;
            const authorContent = q.author || 'Anonim';
            
            slide.innerHTML = `
                <p style="font-size: 15px; font-weight: 500; color: var(--text-color); line-height: 1.6; margin-bottom: 12px; font-style: italic; min-height: 54px;">
                    “${textContent}”
                </p>
                <div style="font-size: 13px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px;">
                    — ${authorContent}
                </div>
            `;
            track.appendChild(slide);
            
            const dot = document.createElement('div');
            dot.className = `wisdom-dot ${index === 0 ? 'active' : ''}`;
            dot.style.width = index === 0 ? '16px' : '6px';
            dot.style.height = '6px';
            dot.style.borderRadius = '3px';
            dot.style.background = index === 0 ? 'var(--primary-color)' : 'rgba(27, 94, 59, 0.2)';
            dot.style.cursor = 'pointer';
            dot.style.transition = 'all 0.3s cubic-bezier(0.16, 1, 0.3, 1)';
            dot.addEventListener('click', () => goToSlide(index));
            dotsContainer.appendChild(dot);
        });
        
        startAutoplay();
    }
    
    let autoplayTimer;
    
    function startAutoplay() {
        clearInterval(autoplayTimer);
        autoplayTimer = setInterval(() => {
            if (quotesList.length <= 1) return;
            const next = (currentSlide + 1) % quotesList.length;
            goToSlide(next);
        }, 5000);
    }
    
    function goToSlide(index) {
        currentSlide = index;
        const track = document.querySelector('.wisdom-slider-track');
        if (track) {
            track.style.transform = `translateX(-${index * 100}%)`;
        }
        
        const dots = document.querySelectorAll('.wisdom-dot');
        dots.forEach((dot, idx) => {
            if (idx === index) {
                dot.style.width = '16px';
                dot.style.background = 'var(--primary-color)';
            } else {
                dot.style.width = '6px';
                dot.style.background = 'rgba(27, 94, 59, 0.2)';
            }
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            if (quotesList.length === 0) return;
            const activeQuote = quotesList[currentSlide];
            const textToCopy = activeQuote.quote || activeQuote.text;
            const authorToCopy = activeQuote.author || 'Anonim';
            const fullText = `“${textToCopy}” — ${authorToCopy}`;
            
            navigator.clipboard.writeText(fullText).then(() => {
                const origHtml = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="fas fa-check"></i> Disalin!';
                copyBtn.style.background = 'rgba(46, 125, 50, 0.1)';
                copyBtn.style.color = '#2E7D32';
                setTimeout(() => {
                    copyBtn.innerHTML = origHtml;
                    copyBtn.style.background = '';
                    copyBtn.style.color = '';
                }, 2000);
            }).catch(err => {
                console.error('Gagal menyalin text: ', err);
            });
        });
    }

    loadWisdomQuotes();

    function initBookmarks() {
        const buttons = document.querySelectorAll('.bookmark-btn');
        buttons.forEach(btn => {
            btn.addEventListener('click', async function (e) {
                e.preventDefault();
                e.stopPropagation();
                
                const kitabId = this.dataset.id;
                const isBookmarked = this.classList.contains('active');
                const url = isBookmarked 
                    ? `/kitab/bookmark/delete/${kitabId}`
                    : `/kitab/bookmark/${kitabId}`;
                const method = isBookmarked ? 'DELETE' : 'POST';
                
                const icon = this.querySelector('i');
                const originalClass = icon.className;
                
                this.disabled = true;
                this.classList.toggle('active');
                
                if (isBookmarked) {
                     icon.className = 'far fa-bookmark';
                } else {
                     icon.className = 'fas fa-bookmark';
                     icon.style.transform = 'scale(1.3)';
                     icon.style.transition = 'transform 0.2s';
                     setTimeout(() => icon.style.transform = 'scale(1)', 200);
                }

                try {
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        }
                    });
                    if (!response.ok) throw new Error('Server Error');
                } catch (error) {
                    console.error('Error:', error);
                    this.classList.toggle('active');
                    icon.className = originalClass;
                     Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Gagal memperbarui bookmark!',
                        confirmButtonColor: '#1B5E3B'
                    });
                } finally {
                    this.disabled = false;
                }
            });
        });
    }
    
    initBookmarks();
});
</script>

<style>
/* PREMIUM PLACEHOLDER & ANIMATIONS */
.premium-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.premium-placeholder.mini {
    border-radius: 8px;
}

.p-initials {
    font-size: 42px;
    font-weight: 900;
    opacity: 0.3;
    position: absolute;
    bottom: -10px;
    right: -5px;
}

.p-icon {
    font-size: 32px;
    filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
}

@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(76, 175, 80, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
}

/* PREMIUM SMOOTH TRANSITIONS & ENTRANCES */
@keyframes slideUpFade {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleUpFade {
    from {
        opacity: 0;
        transform: scale(0.92) translateY(12px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.mutiara-hikmah-card {
    animation: slideUpFade 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.mutiara-hikmah-card:hover {
    transform: translateY(-5px) scale(1.003);
    box-shadow: 0 20px 45px rgba(27, 94, 59, 0.08) !important;
}

.home-stat-card {
    opacity: 0;
    animation: scaleUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

.home-stats-row .home-stat-card:nth-child(1) {
    animation-delay: 0.12s;
}
.home-stats-row .home-stat-card:nth-child(2) {
    animation-delay: 0.22s;
}
.home-stats-row .home-stat-card:nth-child(3) {
    animation-delay: 0.32s;
}

/* ============================================
   ANDROID UX/UI: HomeScreen.kt Matchings
   ============================================ */

.home-header {
    position: relative;
    background: linear-gradient(145deg, var(--primary-color) 0%, var(--primary-light) 42%, var(--primary-dark) 100%);
    margin: -24px -20px 24px -20px;
    padding: 24px 20px 32px 20px;
    border-bottom-left-radius: 24px;
    border-bottom-right-radius: 24px;
    box-shadow: var(--shadow-lg), inset 0 1px 0 rgba(255, 255, 255, 0.1);
    overflow: hidden;
}

.home-header::after {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        radial-gradient(circle at 85% 15%, rgba(255, 255, 255, 0.12) 0%, transparent 42%),
        radial-gradient(circle at 0% 100%, rgba(0, 0, 0, 0.12) 0%, transparent 55%);
}

.home-header-top {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.home-stats-row {
    position: relative;
    z-index: 1;
}

.home-date {
    color: rgba(255, 255, 255, 0.72);
    font-size: 13px;
    font-weight: 500;
}

.home-greeting {
    color: #FFFFFF;
    font-size: 26px;
    font-weight: 800;
    margin: 4px 0 2px 0;
    letter-spacing: -0.5px;
}

.home-bismillah {
    color: rgba(255, 255, 255, 0.65);
    font-size: 13px;
}

.home-avatar {
    width: 48px;
    height: 48px;
    background: rgba(200, 169, 81, 0.24);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--accent-color);
    font-size: 20px;
    font-weight: 800;
    text-decoration: none;
    transition: 0.3s;
}

.home-avatar:hover {
    background: rgba(200, 169, 81, 0.4);
    transform: scale(1.05);
}

.home-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px;
}

.home-stats-row {
    display: flex;
    gap: 12px;
}

.home-stat-card {
    flex: 1;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 16px;
    padding: 12px 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
    transition: transform 0.25s var(--ease-smooth, cubic-bezier(0.4, 0, 0.2, 1)), background 0.25s var(--ease-smooth, cubic-bezier(0.4, 0, 0.2, 1));
}

.home-stat-card:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.16);
}

.stat-emoji {
    font-size: 20px;
    margin-bottom: 4px;
}

.stat-value {
    color: var(--accent-color);
    font-size: 15px;
    font-weight: 800;
}

.stat-label {
    color: rgba(255, 255, 255, 0.65);
    font-size: 11px;
    margin-top: 2px;
}

/* ============================================
   SECTIONS
   ============================================ */
.home-content {
    display: flex;
    flex-direction: column;
    gap: 32px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.section-title-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
    padding-left: 14px;
}

.section-title-wrap::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 22px;
    border-radius: 2px;
    background: linear-gradient(180deg, var(--primary-color), var(--accent-color));
}

.section-icon {
    color: var(--accent-color);
    font-size: 20px;
}

.section-title {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
}

.section-action {
    color: var(--primary-color);
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 4px;
}

.section-action:hover {
    text-decoration: underline;
}

/* SCROLL CONTAINERS */
.horizontal-scroll-container {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scrollbar-width: none;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 15px;
    margin: 0 -10px;
    padding-left: 10px;
    padding-right: 10px;
}

.horizontal-scroll-container::-webkit-scrollbar {
    display: none;
}

/* ============================================
   GRID BOOK CARD (Matches HomeGridBookCard.kt)
   ============================================ */
.home-grid-card {
    width: 156px;
    min-width: 156px;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 12px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}

.card-cover {
    width: 100%;
    height: 172px;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 10px;
    background: #eef2f5;
    display: flex;
    align-items: center;
    justify-content: center;
}

.card-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card-cover i {
    font-size: 40px;
    color: #ccc;
}

.card-title-link {
    text-decoration: none;
}

.card-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-color);
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 4px;
}

.card-author {
    font-size: 12px;
    color: var(--light-text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 8px;
    flex-grow: 1;
}

.card-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.card-views {
    font-size: 11px;
    font-weight: 600;
    color: var(--primary-color);
}

.btn-bookmark {
    background: none;
    border: none;
    color: var(--light-text);
    font-size: 16px;
    cursor: pointer;
    padding: 0;
    transition: 0.2s;
}

.btn-bookmark.active {
    color: var(--primary-color);
}

/* ============================================
   HISTORY CARD
   ============================================ */
.history-item-card {
    min-width: 240px;
    width: 240px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: var(--primary-color);
    padding: 12px;
    border-radius: 16px;
    text-decoration: none;
    transition: 0.3s;
}

.history-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(27, 94, 59, 0.2);
}

.history-item-img {
    width: 48px;
    height: 64px;
    border-radius: 8px;
    overflow: hidden;
    background: rgba(255,255,255,0.2);
}

.history-item-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.history-item-info h3 {
    color: white;
    font-size: 13px;
    font-weight: 700;
    margin: 0 0 4px 0;
}

.history-item-info p {
    color: var(--accent-color);
    font-size: 12px;
    font-weight: 600;
    margin: 0;
}

/* ============================================
   LIST BOOK CARD (Matches HomeListBookCard.kt)
   ============================================ */
.books-list-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.home-list-card {
    display: flex;
    align-items: center;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 12px;
    cursor: pointer;
    transition: 0.2s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.home-list-card:hover {
    border-color: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.list-cover {
    width: 68px;
    height: 94px;
    border-radius: 10px;
    background: #eef2f5;
    overflow: hidden;
    margin-right: 14px;
    flex-shrink: 0;
}

.list-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.list-info {
    flex-grow: 1;
    overflow: hidden;
}

.list-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text-color);
    margin-bottom: 4px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.list-author {
    font-size: 13px;
    color: var(--light-text);
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.list-meta {
    font-size: 12px;
    color: var(--primary-color);
    font-weight: 500;
}

.list-bookmark {
    padding: 12px;
    margin: 0 4px;
}

.list-arrow {
    color: var(--light-text);
    font-size: 16px;
    padding-right: 4px;
}

/* ============================================
   EMPTY STATE & PAGINATION
   ============================================ */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    background: var(--card-bg);
    border-radius: 16px;
    border: 1px dashed var(--border-color);
    color: var(--light-text);
}

.empty-state h3 {
    color: var(--text-color);
    margin-bottom: 4px;
}

.pagination-wrap {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

@media (max-width: 768px) {
    .home-header {
        border-radius: 0;
        margin-left: -14px;
        margin-right: -14px;
    }
    .filter-row {
        flex-direction: column;
    }
    .filter-reset-btn {
        width: 100%;
        margin-top: 8px;
    }
}
</style>

@endsection
