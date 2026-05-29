@extends('TemplateUser')

@section('meta_tags')
    <meta name="description" content="{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 150) }}">
    <meta property="og:title" content="{{ $article->title }} - Al-Kutub">
    <meta property="og:description" content="{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 150) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    @if($article->thumbnail)
        <meta property="og:image" content="{{ asset($article->thumbnail) }}">
    @endif
@endsection

@section('konten')

@php
    // Reading time calculation: ~200 words per minute
    $wordCount = str_word_count(strip_tags($article->content));
    $readingTime = max(1, ceil($wordCount / 180));

    $gradients = [
        'linear-gradient(135deg, #1B5E3B, #2D7A52)',
        'linear-gradient(135deg, #C8A951, #B29544)',
        'linear-gradient(135deg, #2C3E50, #34495E)',
        'linear-gradient(135deg, #E67E22, #D35400)',
        'linear-gradient(135deg, #8E44AD, #9B59B6)',
    ];
@endphp

<div class="container py-4">
    <!-- Breadcrumbs & Back Navigation -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background: transparent; padding: 0;">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="breadcrumb-link"><i class="fas fa-home me-1"></i>Beranda</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('artikel.index') }}" class="breadcrumb-link">Artikel</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--light-text); font-weight: 500;">Baca</li>
            </ol>
        </nav>
        <a href="{{ route('artikel.index') }}" class="btn btn-back-articles">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Artikel
        </a>
    </div>

    <!-- Floating Share Buttons -->
    <div class="share-floating-bar">
        <span class="share-label"><i class="fas fa-share-alt me-1"></i> Bagikan</span>
        <a href="https://wa.me/?text={{ urlencode($article->title . ' - Baca selengkapnya di Al-Kutub: ' . url()->current()) }}" 
           target="_blank" class="share-btn share-wa" title="Bagikan ke WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
           target="_blank" class="share-btn share-fb" title="Bagikan ke Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" 
           target="_blank" class="share-btn share-tw" title="Bagikan ke Twitter/X">
            <i class="fab fa-twitter"></i>
        </a>
        <button type="button" class="share-btn share-copy" onclick="copyArticleLink()" title="Salin Tautan">
            <i class="fas fa-link"></i>
        </button>
    </div>

    <div class="row g-4">
        <!-- Left Side: Main Article Reader -->
        <div class="col-lg-8">
            <article class="article-reader-container shadow-sm">
                <!-- Immersive Banner Cover -->
                <div class="article-reader-cover">
                    @if($article->thumbnail && file_exists(public_path($article->thumbnail)))
                        <img src="{{ asset($article->thumbnail) }}" alt="{{ $article->title }}">
                    @else
                        <div class="article-reader-gradient-placeholder" style="background: {{ $gradients[$article->id % count($gradients)] }}">
                            <div class="arabic-pattern">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</div>
                            <i class="fas fa-feather-alt placeholder-large-icon"></i>
                        </div>
                    @endif
                    <span class="reader-category-tag">{{ $article->kategori }}</span>
                </div>

                <!-- Reader Content Header -->
                <div class="article-reader-header p-4 pb-0">
                    <h1 class="reader-title">{{ $article->title }}</h1>
                    
                    <!-- Article Metadata Row -->
                    <div class="reader-meta-row mt-3">
                        <div class="reader-meta-item">
                            <i class="far fa-user me-1.5 text-accent"></i>
                            <span>Ditulis oleh: <strong>{{ $article->custom_author ?? $article->author->username }}</strong></span>
                        </div>
                        <div class="reader-meta-item">
                            <i class="far fa-clock me-1.5"></i>
                            <span>{{ $article->created_at->locale('id')->isoFormat('D MMMM Y') }}</span>
                        </div>
                        <div class="reader-meta-item">
                            <i class="fas fa-hourglass-half me-1.5 text-success"></i>
                            <span>Estimasi baca: {{ $readingTime }} menit</span>
                        </div>
                        <div class="reader-meta-item">
                            <i class="far fa-eye me-1.5 text-primary"></i>
                            <span>Dibaca {{ $article->views ?? 0 }} kali</span>
                        </div>
                    </div>
                </div>

                <!-- INTEGRATED REFERENCE KITAB CARD -->
                @if($article->kitab)
                    <div class="px-4 pt-4">
                        <div class="referenced-kitab-card">
                            <div class="ref-kitab-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div class="ref-kitab-details">
                                <span class="ref-label">Kitab Rujukan Utama</span>
                                <h3 class="ref-title">{{ $article->kitab->judul }}</h3>
                                <p class="ref-author">Karya: {{ $article->kitab->penulis }} 
                                    @if($article->referensi_halaman)
                                        <span class="badge ms-2" style="background: rgba(200, 169, 81, 0.15); color: rgb(150, 120, 40);">Halaman {{ $article->referensi_halaman }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="ref-kitab-action">
                                <a href="{{ route('kitab.read', ['id_kitab' => $article->kitab_id]) }}#page={{ $article->referensi_halaman ?? 1 }}" class="btn btn-read-ref">
                                    <i class="fas fa-book-reader me-2"></i> Buka Kitab
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="article-reader-body p-4">
                    @php
                        $articlePages = explode('<!-- pagebreak -->', $article->content);
                        $totalArticlePages = count($articlePages);
                    @endphp

                    <div class="article-text-content">
                        @foreach($articlePages as $index => $pageContent)
                            <div class="article-page-sheet" id="article-page-{{ $index + 1 }}" style="display: {{ $index === 0 ? 'block' : 'none' }}; min-height: 300px;">
                                {!! $pageContent !!}
                            </div>
                        @endforeach
                    </div>

                    @if($totalArticlePages > 1)
                        <!-- Premium Article Pagination Bar -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top flex-wrap gap-3">
                            <span class="small text-muted fw-bold" id="pageReaderIndicator">Halaman 1 dari {{ $totalArticlePages }}</span>
                            <nav aria-label="Article Page Navigation">
                                <ul class="pagination pagination-sm mb-0" style="gap: 5px;">
                                    <li class="page-item disabled" id="prevPageLi">
                                        <a class="page-link" href="javascript:void(0)" onclick="changeArticlePage(-1)" style="border: none; border-radius: 8px; padding: 6px 12px; background-color: #f8f9fa; color: var(--primary-color); font-weight: 600;">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                    @for($p = 1; $p <= $totalArticlePages; $p++)
                                        <li class="page-item {{ $p === 1 ? 'active' : '' }}" id="pageLi-{{ $p }}">
                                            <a class="page-link" href="javascript:void(0)" onclick="gotoArticlePage({{ $p }})" style="border: none; border-radius: 8px; padding: 6px 12px; font-weight: 600; {{ $p === 1 ? 'background-color: var(--primary-color) !important; color: white !important;' : 'background-color: #f8f9fa; color: var(--text-color);' }}">
                                                {{ $p }}
                                            </a>
                                        </li>
                                    @endfor
                                    <li class="page-item" id="nextPageLi">
                                        <a class="page-link" href="javascript:void(0)" onclick="changeArticlePage(1)" style="border: none; border-radius: 8px; padding: 6px 12px; background-color: #f8f9fa; color: var(--primary-color); font-weight: 600;">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                        <!-- Interactive Page Navigator Script -->
                        <script>
                            let currentArticlePage = 1;
                            const totalArticlePages = {{ $totalArticlePages }};

                            function gotoArticlePage(pageNum) {
                                if (pageNum < 1 || pageNum > totalArticlePages) return;

                                // Hide current page
                                document.getElementById(`article-page-${currentArticlePage}`).style.display = 'none';
                                document.getElementById(`pageLi-${currentArticlePage}`).classList.remove('active');
                                
                                const oldLink = document.getElementById(`pageLi-${currentArticlePage}`).querySelector('.page-link');
                                oldLink.style.setProperty('background-color', '#f8f9fa', 'important');
                                oldLink.style.setProperty('color', 'var(--text-color)', 'important');

                                // Show new page
                                currentArticlePage = pageNum;
                                document.getElementById(`article-page-${currentArticlePage}`).style.display = 'block';
                                document.getElementById(`pageLi-${currentArticlePage}`).classList.add('active');
                                
                                const newLink = document.getElementById(`pageLi-${currentArticlePage}`).querySelector('.page-link');
                                newLink.style.setProperty('background-color', 'var(--primary-color)', 'important');
                                newLink.style.setProperty('color', 'white', 'important');

                                // Update indicators
                                document.getElementById('pageReaderIndicator').innerText = `Halaman ${currentArticlePage} dari ${totalArticlePages}`;

                                // Update boundaries
                                if (currentArticlePage === 1) {
                                    document.getElementById('prevPageLi').classList.add('disabled');
                                } else {
                                    document.getElementById('prevPageLi').classList.remove('disabled');
                                }

                                if (currentArticlePage === totalArticlePages) {
                                    document.getElementById('nextPageLi').classList.add('disabled');
                                } else {
                                    document.getElementById('nextPageLi').classList.remove('disabled');
                                }

                                // Smooth scroll reader box back to start
                                document.querySelector('.article-reader-body').scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }

                            function changeArticlePage(offset) {
                                gotoArticlePage(currentArticlePage + offset);
                            }
                        </script>
                    @endif
                </div>

                <!-- Author Biography Card at the Bottom -->
                <div class="article-reader-footer p-4">
                    <div class="author-bio-card">
                        <div class="author-bio-avatar">
                            @if(!$article->custom_author && $article->author->profile_picture)
                                <img src="{{ url('profile_pictures/' . $article->author->profile_picture) }}" alt="{{ $article->author->username }}">
                            @else
                                {{ strtoupper(substr($article->custom_author ?? $article->author->username, 0, 1)) }}
                            @endif
                        </div>
                        <div class="author-bio-details">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <h3 class="author-bio-name">{{ $article->custom_author ?? $article->author->username }}</h3>
                                @if(!$article->custom_author && $article->author->pendidikan_terakhir)
                                    <span class="author-bio-edu"><i class="fas fa-graduation-cap me-1"></i>{{ $article->author->pendidikan_terakhir }}</span>
                                @elseif($article->custom_author)
                                    <span class="author-bio-edu"><i class="fas fa-feather-alt me-1"></i>Kontributor Dakwah</span>
                                @endif
                            </div>
                            <p class="author-bio-text">{{ $article->custom_author ? 'Risalah kajian ilmiah dakwah bersumber dari kitab ulama terpercaya.' : ($article->author->biografi_singkat ?: 'Kontributor kajian ilmiah dan tulisan dakwah aktif di perpustakaan digital Al-Kutub.') }}</p>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Right Side: Sidebar (Related Articles & Actions) -->
        <div class="col-lg-4">
            <!-- Sidebar Widget: Dakwah Invitation (If normal user) -->
            @auth
                @if(!$user = auth()->user()->is_penulis)
                    <div class="sidebar-widget p-4 mb-4 invitation-widget">
                        <div class="widget-icon mb-3">
                            <i class="fas fa-pen-fancy"></i>
                        </div>
                        <h3>Mulai Berbagi Manfaat</h3>
                        <p class="small text-muted">Miliki ilmu agama yang ingin dibagikan secara ilmiah bersumber dari kitab ulama? Daftarkan diri Anda sebagai Penulis Kajian Al-Kutub sekarang.</p>
                        <a href="{{ route('penulis.apply') }}" class="btn btn-widget-cta w-100 mt-2">
                            <i class="fas fa-user-plus me-2"></i> Daftar Kontributor
                        </a>
                    </div>
                @else
                    <div class="sidebar-widget p-4 mb-4 writer-widget">
                        <div class="widget-icon mb-3">
                            <i class="fas fa-feather-alt text-success"></i>
                        </div>
                        <h3>Ruang Kerja Penulis</h3>
                        <p class="small text-muted">Lanjutkan menulis risalah kajian ilmiah terbaru Anda hari ini dan sebarkan ilmu yang syar'i.</p>
                        <a href="{{ route('penulis.artikel.create') }}" class="btn btn-widget-success w-100 mt-2">
                            <i class="fas fa-plus me-2"></i> Tulis Kajian Baru
                        </a>
                    </div>
                @endif
            @endauth

            <!-- Sidebar Widget: Related Articles -->
            <div class="sidebar-widget p-4 mb-4">
                <h3 class="widget-title mb-4"><i class="fas fa-newspaper text-accent me-2"></i>Kajian Sejenis</h3>
                <div class="related-list">
                    @forelse($relatedArticles as $related)
                        <a href="{{ route('artikel.show', $related->slug) }}" class="related-item">
                            <div class="related-img">
                                @if($related->thumbnail && file_exists(public_path($related->thumbnail)))
                                    <img src="{{ asset($related->thumbnail) }}" alt="{{ $related->title }}">
                                @else
                                    <div class="related-placeholder" style="background: {{ $gradients[$related->id % count($gradients)] }}">
                                        <i class="fas fa-feather-alt"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="related-info">
                                <span class="related-cat">{{ $related->kategori }}</span>
                                <h4 class="related-title">{{ Str::limit($related->title, 48) }}</h4>
                                <span class="related-author"><i class="far fa-user me-1 text-accent"></i>{{ $related->custom_author ?? $related->author->username }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <p class="mb-0">📖 Belum ada kajian terkait lainnya dalam kategori ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar Widget: Article Comments -->
            <div class="sidebar-widget p-4">
                <h3 class="widget-title mb-3"><i class="far fa-comments text-accent me-2"></i>Komentar Faedah ({{ count($article->comments) }})</h3>
                
                @if(session('success'))
                    <div class="alert alert-success py-2 px-3 small border-0 mb-3 text-success" style="background: rgba(40, 167, 69, 0.1); border-radius: 8px;">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger py-2 px-3 small border-0 mb-3 text-danger" style="background: rgba(220, 53, 69, 0.1); border-radius: 8px;">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    </div>
                @endif

                <!-- Comment Input Form -->
                @auth
                    <form action="{{ route('artikel.comment.store', $article->id) }}" method="POST" class="mb-4" id="articleCommentForm">
                        @csrf
                        <div class="mb-2">
                            <textarea name="content" class="form-control" rows="3" required
                                      placeholder="Tulis faedah syar'i atau komentar bermanfaat Anda..."
                                      style="border-radius: 10px; border: 1.5px solid var(--border-color); font-size: 13px; padding: 10px; resize: none;"></textarea>
                        </div>
                        <button type="submit" class="btn btn-widget-cta w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                            <i class="fas fa-paper-plane" style="font-size: 11px;"></i> Kirim Komentar
                        </button>
                    </form>
                @else
                    <div class="p-3 mb-4 rounded text-center" style="background: rgba(248, 245, 239, 0.6); border: 1px solid var(--border-color);">
                        <p class="small text-muted mb-2">Masuk log untuk berpartisipasi menulis faedah.</p>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm px-3 py-1.5 fw-bold" style="border-radius: 8px; font-size: 11px;">
                            <i class="fas fa-sign-in-alt me-1"></i> Masuk
                        </a>
                    </div>
                @endauth

                <!-- Comments List -->
                <div class="comments-scroll-list" style="max-height: 400px; overflow-y: auto; padding-right: 5px; gap: 14px; display: flex; flex-direction: column;">
                    @forelse($article->comments as $comment)
                        <div class="comment-item-card p-3 rounded" style="background: #f8f9fb; border: 1px solid var(--border-color); position: relative; border-radius: 12px !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="comment-avatar" style="width: 28px; height: 28px; border-radius: 50%; background: var(--primary-light); color: white; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; overflow: hidden; border: 1px solid rgba(27, 94, 59, 0.1);">
                                        @if($comment->user->profile_picture)
                                            <img src="{{ url('profile_pictures/' . $comment->user->profile_picture) }}" alt="{{ $comment->user->username }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            {{ strtoupper(substr($comment->user->username, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <h5 class="mb-0 text-dark" style="font-size: 12px; font-weight: 800;">{{ $comment->user->username }}</h5>
                                        <span class="text-muted" style="font-size: 9px;">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                
                                @if(auth()->check() && (auth()->id() === $comment->user_id || strtolower((string) auth()->user()->role) === 'admin'))
                                    <form action="{{ route('artikel.comment.destroy', $comment->id) }}" method="POST" class="comment-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger border-0" title="Hapus Komentar" style="box-shadow: none;">
                                            <i class="far fa-trash-alt" style="font-size: 11px;"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <p class="mb-0 text-secondary" style="font-size: 12px; line-height: 1.5; white-space: pre-wrap; font-weight: 400;">{{ $comment->content }}</p>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" 
                                 style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, rgba(200, 169, 81, 0.15), rgba(27, 94, 59, 0.08));">
                                <i class="far fa-comment-dots fa-lg" style="color: var(--accent-color); opacity: 0.7;"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Belum Ada Tanggapan</h6>
                            <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.5; max-width: 220px; margin: 0 auto;">Jadilah yang pertama berbagi faedah atau tanggapan ilmiah terhadap kajian ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* CUSTOM READER THEME & STYLES (Al-Kutub Premium Visuals) */

.breadcrumb-link {
    color: var(--primary-color) !important;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
}

.breadcrumb-link:hover {
    text-decoration: underline;
}

.btn-back-articles {
    background: transparent;
    color: var(--primary-color) !important;
    font-weight: 600;
    font-size: 13px;
    border: 1.5px solid var(--border-color);
    padding: 8px 16px;
    border-radius: 11px;
    transition: 0.2s;
    background: var(--card-bg);
}

.btn-back-articles:hover {
    background: var(--primary-color);
    color: white !important;
    border-color: var(--primary-color);
    transform: translateX(-2px);
}

/* --- MAIN READER CONTAINER --- */
.article-reader-container {
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 20px;
    overflow: hidden;
}

.article-reader-cover {
    height: 320px;
    width: 100%;
    position: relative;
    overflow: hidden;
    background: #eef2f5;
}

.article-reader-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-reader-gradient-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    position: relative;
}

.arabic-pattern {
    font-family: serif;
    font-size: 24px;
    color: var(--accent-color);
    opacity: 0.95;
    margin-bottom: 12px;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.placeholder-large-icon {
    font-size: 54px;
    opacity: 0.9;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
}

.reader-category-tag {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 2;
    background: var(--primary-color);
    color: white;
    font-size: 12px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 9px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

/* --- HEADER INFO --- */
.reader-title {
    font-size: 26px;
    font-weight: 800;
    color: var(--text-color);
    line-height: 1.4;
    letter-spacing: -0.5px;
}

.reader-meta-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 1.5px solid var(--border-color);
    padding-bottom: 18px;
}

.reader-meta-item {
    font-size: 12px;
    color: var(--light-text);
    display: flex;
    align-items: center;
}

.reader-meta-item strong {
    color: var(--text-color);
}

/* --- REFERENCED KITAB CARD --- */
.referenced-kitab-card {
    background: var(--secondary-color);
    border: 1.5px solid var(--border-color);
    border-radius: 16px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
}

.ref-kitab-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: rgba(27, 94, 59, 0.1);
    color: var(--primary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.ref-kitab-details {
    flex-grow: 1;
}

.ref-label {
    font-size: 10px;
    color: var(--light-text);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: block;
    margin-bottom: 2px;
}

.ref-title {
    font-size: 14px;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 2px 0;
}

.ref-author {
    font-size: 12px;
    color: var(--light-text);
    margin: 0;
}

.btn-read-ref {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white !important;
    font-weight: 700;
    font-size: 13px;
    padding: 10px 18px;
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(27, 94, 59, 0.15);
    transition: 0.2s;
}

.btn-read-ref:hover {
    transform: translateY(-1.5px);
    box-shadow: 0 6px 16px rgba(27, 94, 59, 0.25);
}

/* --- TYPOGRAPHY BODY --- */
.article-reader-body {
    border-bottom: 1.5px solid var(--border-color);
}

.article-text-content {
    font-size: 15px;
    line-height: 1.85;
    color: var(--text-color);
    font-weight: 400;
    word-wrap: break-word;
    word-break: break-word;
    overflow-wrap: break-word;
}

.article-text-content p {
    margin-bottom: 18px;
}

.article-text-content blockquote {
    background: var(--secondary-color);
    border-left: 4px solid var(--primary-color);
    padding: 16px 20px;
    margin: 24px 0;
    border-radius: 0 12px 12px 0;
    font-size: 14.5px;
    line-height: 1.7;
    color: var(--text-secondary);
    font-style: italic;
}

.article-text-content blockquote::before {
    content: "\201C";
    font-size: 40px;
    color: var(--accent-color);
    font-family: serif;
    line-height: 0;
    display: inline-block;
    vertical-align: -15px;
    margin-right: 5px;
}

.article-text-content h2 {
    font-size: 18px;
    font-weight: 800;
    color: var(--primary-dark);
    margin: 32px 0 14px 0;
    position: relative;
    padding-left: 12px;
}

.article-text-content h2::before {
    content: '';
    position: absolute;
    left: 0;
    top: 6px;
    bottom: 6px;
    width: 3.5px;
    background: var(--accent-color);
    border-radius: 2px;
}

.article-text-content h3 {
    font-size: 16px;
    font-weight: 800;
    color: var(--text-color);
    margin: 24px 0 12px 0;
}

/* --- BOTTOM AUTHOR BIO --- */
.author-bio-card {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    background: var(--secondary-color);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 18px 20px;
}

.author-bio-avatar {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(200, 169, 81, 0.2);
    color: var(--accent-color);
    font-weight: 800;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.author-bio-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.author-bio-details {
    flex-grow: 1;
}

.author-bio-name {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
}

.author-bio-edu {
    font-size: 11px;
    color: var(--primary-color);
    background: rgba(27, 94, 59, 0.08);
    padding: 4px 8px;
    border-radius: 6px;
    font-weight: 600;
}

.author-bio-text {
    font-size: 12.5px;
    color: var(--light-text);
    margin: 6px 0 0 0;
    line-height: 1.5;
}

/* --- SIDEBAR WIDGETS --- */
.sidebar-widget {
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.01);
}

.sidebar-widget.invitation-widget {
    background: linear-gradient(135deg, rgba(27, 94, 59, 0.03), rgba(200, 169, 81, 0.05));
    border-color: rgba(200, 169, 81, 0.2);
}

.sidebar-widget.writer-widget {
    background: linear-gradient(135deg, rgba(27, 94, 59, 0.05), rgba(45, 122, 82, 0.01));
    border-color: rgba(27, 94, 59, 0.2);
}

.widget-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.invitation-widget .widget-icon {
    background: rgba(200, 169, 81, 0.15);
    color: rgb(150, 120, 40);
}

.writer-widget .widget-icon {
    background: rgba(27, 94, 59, 0.12);
    color: var(--primary-color);
}

.sidebar-widget h3 {
    font-size: 15px;
    font-weight: 800;
    color: var(--text-color);
    margin-bottom: 6px;
}

.sidebar-widget p {
    font-size: 12px;
    line-height: 1.5;
    margin-bottom: 12px;
}

.btn-widget-cta {
    background: var(--primary-color);
    color: white !important;
    font-weight: 700;
    padding: 10px;
    border-radius: 10px;
    font-size: 12.5px;
    border: none;
    box-shadow: 0 4px 10px rgba(27, 94, 59, 0.15);
    transition: 0.2s;
}

.btn-widget-cta:hover {
    background: var(--primary-light);
    transform: translateY(-1px);
}

.btn-widget-success {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white !important;
    font-weight: 700;
    padding: 10px;
    border-radius: 10px;
    font-size: 12.5px;
    border: none;
    box-shadow: 0 4px 10px rgba(27, 94, 59, 0.15);
    transition: 0.2s;
}

.btn-widget-success:hover {
    transform: translateY(-1px);
}

/* --- RELATED LIST --- */
.widget-title {
    font-size: 14.5px;
    font-weight: 800;
    color: var(--text-color);
    display: flex;
    align-items: center;
}

.related-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.related-item {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: 0.2s;
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 14px;
}

.related-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.related-img {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    overflow: hidden;
    background: #eef2f5;
    flex-shrink: 0;
}

.related-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
}

.related-info {
    flex-grow: 1;
    overflow: hidden;
}

.related-cat {
    font-size: 9.5px;
    font-weight: 700;
    color: var(--primary-color);
    text-transform: uppercase;
    display: block;
    margin-bottom: 2px;
}

.related-title {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-color);
    margin: 0 0 4px 0;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.related-author {
    font-size: 10.5px;
    color: var(--light-text);
}

.related-item:hover .related-title {
    color: var(--primary-color);
}

.related-item:hover .related-img img {
    transform: scale(1.05);
    transition: 0.3s;
}

@media (max-width: 991px) {
    .btn-back-articles {
        width: 100%;
        text-align: center;
    }
    
    .article-reader-cover {
        height: 240px;
    }
    
    .reader-title {
        font-size: 20px;
    }
    
    .referenced-kitab-card {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .btn-read-ref {
        width: 100%;
        text-align: center;
    }
}

/* --- PREMIUM COMMENTS LIST STYLES --- */
.comments-scroll-list::-webkit-scrollbar {
    width: 4px;
}
.comments-scroll-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.comments-scroll-list::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 10px;
}
.comments-scroll-list::-webkit-scrollbar-thumb:hover {
    background: var(--primary-light);
}

.comment-item-card {
    transition: all 0.25s ease;
}

.comment-item-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
    border-color: var(--primary-light) !important;
}

.btn-link:hover {
    color: #bd2130 !important;
}

/* --- FLOATING SHARE BAR --- */
.share-floating-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    padding: 10px 16px;
    background: var(--card-bg);
    border: 1.5px solid var(--border-color);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
}

.share-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--light-text);
    margin-right: 4px;
}

.share-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
    text-decoration: none;
}

.share-wa {
    background: rgba(37, 211, 102, 0.12);
    color: #25d366;
}
.share-wa:hover {
    background: #25d366;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
}

.share-fb {
    background: rgba(24, 119, 242, 0.1);
    color: #1877f2;
}
.share-fb:hover {
    background: #1877f2;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(24, 119, 242, 0.3);
}

.share-tw {
    background: rgba(29, 161, 242, 0.1);
    color: #1da1f2;
}
.share-tw:hover {
    background: #1da1f2;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(29, 161, 242, 0.3);
}

.share-copy {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}
.share-copy:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(27, 94, 59, 0.3);
}

@media (max-width: 576px) {
    .share-floating-bar {
        justify-content: center;
        flex-wrap: wrap;
    }
}
</style>

<script>
    // Copy Article Link to Clipboard
    function copyArticleLink() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Tautan artikel berhasil disalin!'
                });
            } else {
                alert('Tautan berhasil disalin!');
            }
        }).catch(function() {
            // Fallback for older browsers
            const tempInput = document.createElement('input');
            tempInput.value = window.location.href;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);
            alert('Tautan berhasil disalin!');
        });
    }
</script>

<script>
    window.addEventListener('load', function() {
        if (typeof $ !== 'undefined') {
            // Helper to escape HTML tags to prevent XSS injection
            function escapeHtml(string) {
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return string.replace(/[&<>"']/g, function(m) { return map[m]; });
            }

            // Helper to dynamically update visual comment count badge in sidebar
            function updateCommentCount(change) {
                const titleContainer = $('.sidebar-widget .widget-title');
                if (!titleContainer.length) return;
                
                // Matches the number inside parentheses
                const matches = titleContainer.html().match(/\((\d+)\)/);
                if (matches && matches[1]) {
                    const newCount = Math.max(0, parseInt(matches[1]) + change);
                    titleContainer.html(`<i class="far fa-comments text-accent me-2"></i>Komentar Faedah (${newCount})`);
                }
            }

            // AJAX Comment Submit Handler
            $('#articleCommentForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                const textarea = form.find('textarea[name="content"]');
                const submitBtn = form.find('button[type="submit"]');
                const contentVal = textarea.val().trim();

                if (contentVal.length < 3) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Komentar Terlalu Pendek',
                        text: 'Komentar minimal berisi 3 karakter.',
                        confirmButtonColor: 'var(--primary-color)'
                    });
                    return;
                }

                // Loading indication on premium CTA button
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2" style="font-size: 11px;"></i> Mengirim...');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-paper-plane" style="font-size: 11px;"></i> Kirim Komentar');
                        
                        if (response.success) {
                            // Clear input field cleanly
                            textarea.val('');
                            
                            const comment = response.comment;
                            let avatarHtml = '';
                            if (comment.user.profile_picture_url) {
                                avatarHtml = `<img src="${comment.user.profile_picture_url}" alt="${comment.user.username}" style="width: 100%; height: 100%; object-fit: cover;">`;
                            } else {
                                avatarHtml = comment.user.initial;
                            }
                            
                            const newCommentCard = $(`
                                <div class="comment-item-card p-3 rounded" style="background: #f8f9fb; border: 1px solid var(--border-color); position: relative; border-radius: 12px !important; display: none;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="comment-avatar" style="width: 28px; height: 28px; border-radius: 50%; background: var(--primary-light); color: white; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; overflow: hidden; border: 1px solid rgba(27, 94, 59, 0.1);">
                                                ${avatarHtml}
                                            </div>
                                            <div>
                                                <h5 class="mb-0 text-dark" style="font-size: 12px; font-weight: 800;">${comment.user.username}</h5>
                                                <span class="text-muted" style="font-size: 9px;">${comment.created_at_human}</span>
                                            </div>
                                        </div>
                                        
                                        <form action="/artikel/comment/${comment.id}" method="POST" class="comment-delete-form">
                                            <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-link p-0 text-danger border-0" title="Hapus Komentar" style="box-shadow: none;">
                                                <i class="far fa-trash-alt" style="font-size: 11px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <p class="mb-0 text-secondary" style="font-size: 12px; line-height: 1.5; white-space: pre-wrap; font-weight: 400;">${escapeHtml(comment.content)}</p>
                                </div>
                            `);

                            const list = $('.comments-scroll-list');
                            const placeholder = list.find('.text-center');
                            if (placeholder.length) {
                                placeholder.fadeOut(200, function() { $(this).remove(); });
                            }
                            
                            // Insert with dynamic premium animation
                            list.prepend(newCommentCard);
                            newCommentCard.slideDown(300);
                            
                            // Scroll list seamlessly
                            list.animate({ scrollTop: 0 }, 350);
                            
                            updateCommentCount(1);

                            // SweetAlert success toast feedback
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message || 'Gagal menambahkan komentar.',
                                confirmButtonColor: 'var(--primary-color)'
                            });
                        }
                    },
                    error: function(xhr) {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-paper-plane" style="font-size: 11px;"></i> Kirim Komentar');
                        let errorMsg = 'Terjadi kesalahan saat menambahkan komentar.';
                        if (xhr.status === 401) {
                            errorMsg = 'Sesi Anda telah berakhir. Silakan masuk kembali.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: errorMsg,
                            confirmButtonColor: 'var(--primary-color)'
                        });
                    }
                });
            });

            // AJAX Comment Delete Handler
            $(document).on('submit', '.comment-delete-form', function(e) {
                e.preventDefault();
                const form = $(this);
                
                Swal.fire({
                    title: 'Hapus Komentar?',
                    text: "Tindakan ini akan menghapus komentar faedah Anda secara permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: form.attr('action'),
                            type: 'POST',
                            data: form.serialize(),
                            success: function(response) {
                                if (response.success) {
                                    form.closest('.comment-item-card').fadeOut(300, function() {
                                        $(this).remove();
                                        
                                        // If list is now totally empty, show placeholder
                                        const list = $('.comments-scroll-list');
                                        if (list.children('.comment-item-card').length === 0) {
                                            list.html(`
                                                <div class="text-center py-5">
                                                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" 
                                                         style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, rgba(200, 169, 81, 0.15), rgba(27, 94, 59, 0.08));">
                                                        <i class="far fa-comment-dots fa-lg" style="color: var(--accent-color); opacity: 0.7;"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Belum Ada Tanggapan</h6>
                                                    <p class="text-muted mb-0" style="font-size: 11px; line-height: 1.5; max-width: 220px; margin: 0 auto;">Jadilah yang pertama berbagi faedah atau tanggapan ilmiah terhadap kajian ini.</p>
                                                </div>
                                            `);
                                        }
                                        
                                        updateCommentCount(-1);
                                    });

                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true
                                    });
                                    Toast.fire({
                                        icon: 'success',
                                        title: response.message
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal',
                                        text: response.message || 'Gagal menghapus komentar.',
                                        confirmButtonColor: 'var(--primary-color)'
                                    });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Terjadi Kesalahan',
                                    text: 'Terjadi kesalahan sistem saat menghapus komentar.',
                                    confirmButtonColor: 'var(--primary-color)'
                                });
                            }
                        });
                    }
                });
            });
        }
    });
</script>

@endsection
