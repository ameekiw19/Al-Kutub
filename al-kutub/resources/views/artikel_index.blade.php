@extends('TemplateUser')

@section('konten')

@php
    function formatViews($value) {
        if ($value >= 1000000) return round($value / 1000000, 1) . 'M';
        if ($value >= 1000) return round($value / 1000, 1) . 'K';
        return $value;
    }

    $gradients = [
        'linear-gradient(135deg, #1B5E3B, #2D7A52)',
        'linear-gradient(135deg, #C8A951, #B29544)',
        'linear-gradient(135deg, #2C3E50, #34495E)',
        'linear-gradient(135deg, #E67E22, #D35400)',
        'linear-gradient(135deg, #8E44AD, #9B59B6)',
    ];
@endphp

<!-- Articles Portal Header -->
<div class="articles-header">
    <div class="articles-header-inner">
        <div class="articles-header-titles">
            <span class="articles-badge"><i class="fas fa-feather-alt me-2"></i>Kajian Dakwah & Literasi</span>
            <h1 class="articles-title">Artikel & Kajian Ilmiah</h1>
            <p class="articles-tagline">Menjelajahi pembahasan ilmu syar'i dan faedah ilmiah berbasis rujukan kitab para ulama.</p>
        </div>
        <div class="articles-header-icon">
            <i class="fas fa-newspaper"></i>
        </div>
    </div>
</div>

<div class="articles-content mt-4">
    
    <!-- DYNAMIC WRITER PORTAL CTA / STATUS ALERTS -->
    @auth
        @if(!$user->is_penulis)
            @if($user->status_pengajuan === 'pending')
                <!-- Pending State Alert -->
                <div class="cta-alert-card pending-state mb-4">
                    <div class="alert-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="alert-body">
                        <h3>Permohonan Kontributor Penulis Sedang Ditinjau</h3>
                        <p>Ahlan, {{ strtok($user->username, " ") }}! Pengajuan Anda sebagai penulis Al-Kutub saat ini sedang ditinjau oleh Administrator kami. Kami sedang menelaah riwayat pendidikan <strong>({{ $user->pendidikan_terakhir }})</strong> dan biografi Anda untuk menjamin validitas dan kredibilitas kajian ilmiah.</p>
                    </div>
                    <div class="alert-action">
                        <a href="{{ route('penulis.apply') }}" class="btn-alert-link"><i class="fas fa-info-circle me-1"></i> Detail</a>
                    </div>
                </div>
            @elseif($user->status_pengajuan === 'rejected')
                <!-- Rejected State Alert -->
                <div class="cta-alert-card rejected-state mb-4">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-body">
                        <h3>Permohonan Penulis Belum Disetujui Admin</h3>
                        <p>Pengajuan penulis Anda sebelumnya belum dapat disetujui oleh tim peninjau Al-Kutub. Anda diperbolehkan untuk melakukan pembaruan data biografi atau kualifikasi pendidikan Anda demi verifikasi ilmiah.</p>
                    </div>
                    <div class="alert-action">
                        <a href="{{ route('penulis.apply') }}" class="btn btn-alert-danger"><i class="fas fa-redo me-1"></i> Ajukan Ulang</a>
                    </div>
                </div>
            @else
                <!-- Normal CTA for non-writers -->
                <div class="writer-cta-banner mb-4">
                    <div class="cta-banner-content">
                        <div class="cta-banner-texts">
                            <span class="cta-tag">Kontributor Literasi</span>
                            <h2>Tertarik Membagikan Kajian Ilmiah?</h2>
                            <p>Daftar sebagai Kontributor Penulis Al-Kutub sekarang! Bagikan faedah tulisan dakwah yang bersumber dari kitab ulama terpercaya bermanhaj salafus shalih kepada ribuan pembaca aktif digital.</p>
                        </div>
                        <div class="cta-banner-action">
                            <a href="{{ route('penulis.apply') }}" class="btn btn-cta-primary">
                                <i class="fas fa-pen-fancy me-2"></i> Mulai Menjadi Penulis
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- Approved Writer welcome block -->
            <div class="writer-welcome-banner mb-4">
                <div class="welcome-content">
                    <div class="welcome-texts">
                        <span class="welcome-tag"><i class="fas fa-check-circle text-success me-1"></i>Penulis Terverifikasi</span>
                        <h2>Bagikan Faedah Kitab Hari Ini</h2>
                        <p>Kajian ilmiah Anda sangat dinantikan oleh para pembaca. Tulis artikel baru Anda yang bersumber dari kitab referensi syar'i untuk menebarkan ilmu yang bermanfaat.</p>
                    </div>
                    <div class="welcome-actions">
                        <a href="{{ route('penulis.artikel.create') }}" class="btn btn-cta-secondary me-2">
                            <i class="fas fa-plus me-1"></i> Tulis Artikel
                        </a>
                        <a href="{{ route('penulis.dashboard') }}" class="btn btn-cta-outline">
                            <i class="fas fa-chart-line me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- FILTER & SEARCH BAR -->
    <div class="filter-search-container mb-4">
        <form action="{{ route('artikel.index') }}" method="GET" class="filter-form w-100">
            <div class="row align-items-center g-3">
                <!-- Search Input -->
                <div class="col-md-5">
                    <div class="search-input-wrap">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" placeholder="Cari artikel dakwah atau tema..." value="{{ request('search') }}" autocomplete="off">
                        @if(request('search'))
                            <a href="{{ route('artikel.index', ['kategori' => request('kategori')]) }}" class="clear-search"><i class="fas fa-times"></i></a>
                        @endif
                    </div>
                </div>
                <!-- Category Badges Scrollable -->
                <div class="col-md-7">
                    <div class="categories-scroll-wrapper">
                        <a href="{{ route('artikel.index', ['search' => request('search')]) }}" class="filter-chip {{ !request('kategori') ? 'active' : '' }}">
                            Semua
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('artikel.index', ['kategori' => $cat, 'search' => request('search')]) }}" class="filter-chip {{ request('kategori') === $cat ? 'active' : '' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @if(request('kategori') || request('search'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
        </form>
    </div>

    <!-- MAIN ARTICLES GRID -->
    @if($articles->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($articles as $index => $article)
                <div class="col">
                    <div class="article-card shadow-sm">
                        <!-- Cover Thumbnail -->
                        <div class="article-cover">
                            <span class="article-category">{{ $article->kategori }}</span>
                            @if($article->thumbnail && file_exists(public_path($article->thumbnail)))
                                <img src="{{ asset($article->thumbnail) }}" alt="{{ $article->title }}" loading="lazy">
                            @else
                                <div class="premium-placeholder-gradient" style="background: {{ $gradients[$article->id % count($gradients)] }}">
                                    <div class="initial-box">📖</div>
                                    <i class="fas fa-feather-alt placeholder-icon"></i>
                                </div>
                            @endif
                            <a href="{{ route('artikel.show', $article->slug) }}" class="card-cover-overlay" aria-label="Baca {{ $article->title }}">
                                <span class="read-btn-overlay"><i class="fas fa-book-reader me-2"></i>Baca Artikel</span>
                            </a>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="article-card-body">
                            <a href="{{ route('artikel.show', $article->slug) }}" class="article-title-link">
                                <h3 class="article-title" style="margin-bottom: 12px;" title="{{ $article->title }}">{{ $article->title }}</h3>
                            </a>
                            
                            <!-- Referenced Kitab Subcard (If any) -->
                            @if($article->kitab)
                                <div class="referenced-kitab-pill">
                                    <i class="fas fa-book-open text-accent me-1.5"></i>
                                    <span>Rujukan: <strong>{{ Str::limit($article->kitab->judul, 22) }}</strong></span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Card Footer (Author info) -->
                        <div class="article-card-footer">
                            <div class="author-info">
                                <div class="author-avatar" title="{{ $article->custom_author ?? $article->author->username }}">
                                    @if(!$article->custom_author && $article->author->profile_picture)
                                        <img src="{{ url('profile_pictures/' . $article->author->profile_picture) }}" alt="{{ $article->author->username }}">
                                    @else
                                        {{ strtoupper(substr($article->custom_author ?? $article->author->username, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="author-texts">
                                    <h4 class="author-name">{{ $article->custom_author ?? $article->author->username }}</h4>
                                    <span class="author-education" title="{{ $article->custom_author ? 'Kontributor Dakwah' : $article->author->pendidikan_terakhir }}">{{ Str::limit($article->custom_author ? 'Kontributor Dakwah' : ($article->author->pendidikan_terakhir ?: 'Kontributor'), 20) }}</span>
                                </div>
                            </div>
                            <div class="article-meta">
                                <span class="views-count"><i class="far fa-eye me-1"></i>{{ formatViews($article->views ?? 0) }}</span>
                                <span class="pub-date">{{ $article->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $articles->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="empty-state-card py-5">
            <div class="empty-icon-wrap mb-3">
                <i class="fas fa-book-open fa-3x"></i>
            </div>
            <h3>Belum Ada Artikel Kajian</h3>
            <p class="text-muted">Tidak ditemukan artikel dakwah untuk kriteria pencarian atau kategori saat ini.</p>
            @if(request('kategori') || request('search'))
                <a href="{{ route('artikel.index') }}" class="btn btn-outline-primary mt-3">
                    <i class="fas fa-sync me-2"></i> Reset Filter & Pencarian
                </a>
            @endif
        </div>
    @endif
</div>

<style>
/* CUSTOM PORTAL STYLES (Al-Kutub Design System) */

.articles-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 60%, var(--primary-dark) 100%);
    margin: -24px -20px 24px -20px;
    padding: 32px 24px;
    border-bottom-left-radius: 24px;
    border-bottom-right-radius: 24px;
    box-shadow: var(--shadow-lg), inset 0 1px 0 rgba(255, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
}

.articles-header::after {
    content: '';
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: 
        radial-gradient(circle at 90% 10%, rgba(255, 255, 255, 0.12) 0%, transparent 40%),
        radial-gradient(circle at 10% 90%, rgba(0, 0, 0, 0.08) 0%, transparent 50%);
}

.articles-header-inner {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.articles-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: var(--accent-color);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.articles-title {
    color: white;
    font-size: 26px;
    font-weight: 800;
    margin-bottom: 6px;
    letter-spacing: -0.5px;
}

.articles-tagline {
    color: rgba(255, 255, 255, 0.8);
    font-size: 13px;
    max-width: 600px;
    margin-bottom: 0;
}

.articles-header-icon {
    font-size: 54px;
    color: rgba(255, 255, 255, 0.12);
    margin-right: 15px;
}

/* --- PREMIUM CTA BANNER --- */
.writer-cta-banner {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 65%, var(--accent-color) 120%);
    border-radius: 18px;
    padding: 24px 28px;
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.12);
}

.writer-cta-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 100% 50%, rgba(200, 169, 81, 0.25) 0%, transparent 60%);
    pointer-events: none;
}

.cta-banner-content {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.cta-tag {
    font-size: 11px;
    color: var(--accent-color);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-block;
    margin-bottom: 4px;
}

.cta-banner-texts h2 {
    color: white;
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 6px;
    letter-spacing: -0.3px;
}

.cta-banner-texts p {
    color: rgba(255, 255, 255, 0.85);
    font-size: 13px;
    max-width: 700px;
    margin-bottom: 0;
    line-height: 1.5;
}

.btn-cta-primary {
    background: white;
    color: var(--primary-color) !important;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
    transition: all 0.3s var(--ease-smooth);
    border: 1.5px solid transparent;
}

.btn-cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    background: var(--accent-color);
    color: white !important;
}

/* --- APPROVED WRITER BANNER --- */
.writer-welcome-banner {
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 18px;
    padding: 22px 26px;
    box-shadow: var(--shadow-sm);
    position: relative;
    overflow: hidden;
}

.writer-welcome-banner::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 6px;
    background: linear-gradient(180deg, var(--primary-color), var(--accent-color));
}

.welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.welcome-tag {
    font-size: 11px;
    color: var(--primary-color);
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 4px;
    display: inline-flex;
    align-items: center;
}

.welcome-texts h2 {
    color: var(--text-color);
    font-size: 18px;
    font-weight: 800;
    margin-bottom: 4px;
}

.welcome-texts p {
    color: var(--light-text);
    font-size: 12.5px;
    margin-bottom: 0;
    max-width: 650px;
}

.btn-cta-secondary {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white !important;
    font-weight: 700;
    padding: 10px 20px;
    border-radius: 11px;
    font-size: 13.5px;
    box-shadow: 0 4px 12px rgba(27, 94, 59, 0.15);
    transition: 0.25s;
    border: none;
}

.btn-cta-secondary:hover {
    transform: translateY(-1.5px);
    box-shadow: 0 6px 16px rgba(27, 94, 59, 0.25);
}

.btn-cta-outline {
    background: transparent;
    color: var(--primary-color) !important;
    font-weight: 600;
    border: 1.5px solid var(--primary-color);
    padding: 9px 18px;
    border-radius: 11px;
    font-size: 13.5px;
    transition: 0.25s;
}

.btn-cta-outline:hover {
    background: var(--primary-color);
    color: white !important;
}

/* --- STATE ALERTS (PENDING / REJECTED) --- */
.cta-alert-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 24px;
    border-radius: 18px;
    border: 1px solid transparent;
    box-shadow: var(--shadow-sm);
    flex-wrap: wrap;
}

.cta-alert-card.pending-state {
    background: rgba(200, 169, 81, 0.08);
    border-color: rgba(200, 169, 81, 0.24);
}

.cta-alert-card.rejected-state {
    background: rgba(198, 40, 40, 0.06);
    border-color: rgba(198, 40, 40, 0.18);
}

.alert-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

.pending-state .alert-icon {
    background: rgba(200, 169, 81, 0.15);
    color: var(--accent-color);
}

.rejected-state .alert-icon {
    background: rgba(198, 40, 40, 0.12);
    color: var(--error-color);
}

.alert-body {
    flex-grow: 1;
}

.alert-body h3 {
    font-size: 16px;
    font-weight: 800;
    margin-bottom: 4px;
    color: var(--text-color);
}

.alert-body p {
    font-size: 12.5px;
    color: var(--light-text);
    margin-bottom: 0;
    line-height: 1.5;
}

.btn-alert-link {
    background: rgba(200, 169, 81, 0.12);
    color: var(--text-color) !important;
    font-weight: 700;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    text-decoration: none;
    transition: 0.2s;
    border: 1px solid rgba(200, 169, 81, 0.25);
}

.btn-alert-link:hover {
    background: var(--accent-color);
    color: white !important;
}

.btn-alert-danger {
    background: var(--error-color);
    color: white !important;
    font-weight: 700;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    border: none;
    box-shadow: 0 4px 10px rgba(198, 40, 40, 0.15);
    transition: 0.2s;
}

.btn-alert-danger:hover {
    background: #a82525;
    transform: translateY(-1px);
}

/* --- FILTER BAR --- */
.filter-search-container {
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 16px;
    padding: 16px 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.01);
}

.search-input-wrap {
    position: relative;
    width: 100%;
}

.search-input-wrap .search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--light-text);
    font-size: 14px;
}

.search-input-wrap input {
    width: 100%;
    padding: 10px 16px 10px 38px;
    border-radius: 11px;
    border: 1.5px solid var(--border-color);
    background: var(--input-bg);
    font-size: 13px;
    color: var(--text-color);
    outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
}

.search-input-wrap input:focus {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(45, 122, 82, 0.15);
}

.search-input-wrap .clear-search {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--light-text);
    font-size: 13px;
    cursor: pointer;
    text-decoration: none;
}

.search-input-wrap .clear-search:hover {
    color: var(--error-color);
}

.categories-scroll-wrapper {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    scrollbar-width: none;
    padding: 2px 0;
}

.categories-scroll-wrapper::-webkit-scrollbar {
    display: none;
}

.filter-chip {
    display: inline-flex;
    align-items: center;
    background: transparent;
    border: 1.5px solid var(--border-color);
    color: var(--light-text);
    padding: 8px 16px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.2s var(--ease-smooth);
}

.filter-chip:hover {
    border-color: var(--primary-light);
    color: var(--primary-color);
    background: rgba(27, 94, 59, 0.04);
}

.filter-chip.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white !important;
    box-shadow: 0 4px 10px rgba(27, 94, 59, 0.15);
}

/* --- ARTICLE CARD DESIGN --- */
.article-card {
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 18px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    box-shadow: 0 4px 16px rgba(0,0,0,0.015);
}

.article-card:hover {
    transform: translateY(-4px);
    border-color: var(--primary-light);
    box-shadow: var(--shadow-md), 0 8px 24px rgba(27, 94, 59, 0.08);
}

.article-cover {
    height: 190px;
    width: 100%;
    overflow: hidden;
    position: relative;
    background: #eef2f5;
}

.article-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.article-card:hover .article-cover img {
    transform: scale(1.05);
}

.article-category {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    background: rgba(27, 94, 59, 0.9);
    backdrop-filter: blur(4px);
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
}

.premium-placeholder-gradient {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.premium-placeholder-gradient .initial-box {
    font-size: 40px;
    opacity: 0.15;
    position: absolute;
    bottom: -10px;
    right: -5px;
}

.premium-placeholder-gradient .placeholder-icon {
    font-size: 38px;
    color: white;
    opacity: 0.9;
    filter: drop-shadow(0 4px 6px rgba(0,0,0,0.12));
}

.card-cover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 60, 35, 0.72);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    text-decoration: none;
    z-index: 3;
}

.article-card:hover .card-cover-overlay {
    opacity: 1;
}

.read-btn-overlay {
    color: white;
    font-weight: 700;
    font-size: 13.5px;
    padding: 8px 18px;
    border: 1.5px solid white;
    border-radius: 10px;
    transform: translateY(10px);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.article-card:hover .read-btn-overlay {
    transform: translateY(0);
}

.article-card-body {
    padding: 16px 18px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.article-title-link {
    text-decoration: none;
}

.article-title {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-color);
    line-height: 1.4;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.2s;
}

.article-title:hover {
    color: var(--primary-color);
}

.article-excerpt {
    font-size: 12.5px;
    color: var(--light-text);
    line-height: 1.5;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.referenced-kitab-pill {
    margin-top: auto;
    display: inline-flex;
    align-items: center;
    background: var(--secondary-color);
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 11.5px;
    color: var(--text-secondary);
    border: 1px solid var(--card-border);
}

.referenced-kitab-pill strong {
    color: var(--primary-color);
}

/* --- CARD FOOTER AUTHOR --- */
.article-card-footer {
    padding: 12px 18px;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(248, 245, 239, 0.3);
}

.author-info {
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 60%;
}

.author-avatar {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: rgba(200, 169, 81, 0.2);
    color: var(--accent-color);
    font-weight: 800;
    font-size: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
}

.author-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.author-texts {
    overflow: hidden;
}

.author-name {
    font-size: 12px;
    font-weight: 700;
    color: var(--text-color);
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.author-education {
    font-size: 10px;
    color: var(--light-text);
    display: block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.article-meta {
    text-align: right;
    font-size: 11px;
    color: var(--light-text);
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.views-count {
    color: var(--primary-color);
    font-weight: 600;
}

.pub-date {
    font-size: 9.5px;
    opacity: 0.8;
}

/* --- EMPTY STATE & UTILS --- */
.empty-state-card {
    text-align: center;
    padding: 60px 20px;
    background: var(--card-bg);
    border: 1px dashed var(--border-color);
    border-radius: 18px;
}

.empty-icon-wrap {
    width: 80px;
    height: 80px;
    background: rgba(27, 94, 59, 0.06);
    color: var(--primary-color);
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.empty-state-card h3 {
    font-size: 18px;
    font-weight: 800;
    color: var(--text-color);
}

.empty-state-card p {
    font-size: 13px;
    margin-bottom: 0;
}

@media(max-width: 768px) {
    .articles-header {
        border-radius: 0;
        margin-left: -14px;
        margin-right: -14px;
        padding: 24px 18px;
    }
    
    .articles-header-icon {
        display: none;
    }
    
    .writer-cta-banner {
        padding: 20px 22px;
    }
    
    .cta-banner-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .btn-cta-primary {
        width: 100%;
        text-align: center;
    }
    
    .welcome-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    
    .welcome-actions {
        width: 100%;
        display: flex;
    }
    
    .welcome-actions .btn {
        flex: 1;
        text-align: center;
    }
}

/* Custom Pagination Styling */
.pagination {
    gap: 5px;
}

.pagination .page-item .page-link {
    border: none;
    border-radius: 10px !important;
    padding: 0.6rem 1rem;
    color: var(--text-color);
    background-color: #f8f9fa;
    font-weight: 500;
    transition: all 0.2s;
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color) !important;
    color: white !important;
    box-shadow: 0 4px 10px rgba(27, 94, 59, 0.2);
}

.pagination .page-item .page-link:hover:not(.active) {
    background-color: #e9ecef;
    color: var(--primary-color);
}

.pagination .page-item.disabled .page-link {
    background-color: transparent;
    opacity: 0.5;
}
</style>

@endsection
