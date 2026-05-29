@extends('TemplateUser')

@section('meta_tags')
<title>Pencarian: {{ \Illuminate\Support\Str::limit($search, 48) }} | Al-Kutub</title>
<meta name="robots" content="noindex,follow" />
@endsection

@section('konten')
<style>
    .search-page {
        max-width: 720px;
        margin: 0 auto 32px;
    }
    .search-page-head {
        margin-bottom: 20px;
    }
    .search-page-head h1 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-color);
        margin: 0 0 8px 0;
    }
    .search-page-head p {
        margin: 0;
        font-size: 13px;
        color: var(--light-text);
    }
    .search-page-head strong {
        color: var(--primary-color);
    }
    .search-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        font-size: 13px;
        font-weight: 600;
        color: var(--primary-color);
        text-decoration: none;
    }
    .search-back:hover { text-decoration: underline; }
    .search-list {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
</style>

<div class="search-page">
    <a href="{{ route('home') }}" class="search-back"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    <div class="search-page-head">
        <h1>Hasil pencarian</h1>
        <p>Kata kunci: <strong>{{ $search }}</strong> · {{ $kitab->total() }} kitab</p>
    </div>

    <div class="search-list books-list-container" id="searchKitabList">
        @include('partials.kitab_list', ['kitab' => $kitab, 'bookmarkedIds' => $bookmarkedIds])
    </div>

    <div class="pagination-wrap mt-3">
        {{ $kitab->links() }}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#searchKitabList .bookmark-btn').forEach(function (btn) {
        btn.addEventListener('click', async function (e) {
            e.preventDefault();
            e.stopPropagation();
            var kitabId = this.dataset.id;
            var isBookmarked = this.classList.contains('active');
            var url = isBookmarked ? '/kitab/bookmark/delete/' + kitabId : '/kitab/bookmark/' + kitabId;
            var method = isBookmarked ? 'DELETE' : 'POST';
            var icon = this.querySelector('i');
            var originalClass = icon ? icon.className : '';
            this.disabled = true;
            this.classList.toggle('active');
            if (isBookmarked) { if (icon) icon.className = 'far fa-bookmark'; }
            else { if (icon) icon.className = 'fas fa-bookmark'; }
            try {
                var response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                if (!response.ok) throw new Error('err');
            } catch (err) {
                this.classList.toggle('active');
                if (icon) icon.className = originalClass;
            } finally {
                this.disabled = false;
            }
        });
    });
});
</script>

<style>
    .books-list-container .home-list-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
        cursor: pointer;
        transition: background 0.15s;
    }
    .books-list-container .home-list-card:last-child { border-bottom: none; }
    .books-list-container .home-list-card:hover { background: var(--secondary-color); }
    .books-list-container .list-cover {
        width: 52px;
        height: 74px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        background: var(--secondary-color);
    }
    .books-list-container .list-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .books-list-container .list-info { flex: 1; min-width: 0; }
    .books-list-container .list-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text-color);
        margin: 0 0 4px 0;
        line-height: 1.35;
    }
    .books-list-container .list-author {
        font-size: 12px;
        color: var(--text-secondary);
        margin: 0 0 4px 0;
    }
    .books-list-container .list-meta {
        font-size: 11px;
        color: var(--light-text);
        margin: 0;
    }
    .books-list-container .list-bookmark {
        border: none;
        background: var(--secondary-color);
        width: 40px;
        height: 40px;
        border-radius: 12px;
        cursor: pointer;
        color: var(--primary-color);
    }
    .books-list-container .list-bookmark.active { background: rgba(27, 94, 59, 0.12); }
    .books-list-container .list-arrow { color: var(--light-text); font-size: 12px; }
    .books-list-container .premium-placeholder.mini {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-size: 1.25rem;
    }
</style>
@endsection
