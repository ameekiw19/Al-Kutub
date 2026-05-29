@extends('TemplateUser')

@section('meta_tags')
<title>Kategori Kitab | Al-Kutub</title>
@endsection

@section('konten')

<div class="page-header-bar">
    <div class="page-header-left">
        <i class="fas fa-layer-group page-header-icon"></i>
        <h2 class="page-header-title">Kategori Kitab</h2>
    </div>
    <p class="page-header-hint">Pilih chip cepat atau sesuaikan filter di bawah.</p>
</div>

<div class="kategori-filter-card">
    <div class="kfc-head">
        <i class="fas fa-sliders-h"></i>
        <span>Filter lanjutan</span>
    </div>
    <div class="kfc-grid">
        <div class="kfc-field kfc-span-2">
            <label for="kf-q">Kata kunci</label>
            <input type="search" id="kf-q" class="kfc-input" placeholder="Judul atau penulis…" autocomplete="off">
        </div>
        <div class="kfc-field">
            <label for="kf-penulis">Penulis mengandung</label>
            <input type="text" id="kf-penulis" class="kfc-input" placeholder="Opsional">
        </div>
        <div class="kfc-field">
            <label for="kf-bahasa">Bahasa</label>
            <select id="kf-bahasa" class="kfc-select">
                <option value="">Semua bahasa</option>
                @foreach($bahasaList as $b)
                    <option value="{{ $b }}">{{ $b }}</option>
                @endforeach
            </select>
        </div>
        <div class="kfc-field">
            <label for="kf-sort">Urutan</label>
            <select id="kf-sort" class="kfc-select">
                <option value="newest">Terbaru</option>
                <option value="views">Terpopuler (dibaca)</option>
                <option value="downloads">Terbanyak unduhan</option>
                <option value="title_asc">Judul A–Z</option>
                <option value="title_desc">Judul Z–A</option>
                <option value="oldest">Terlama</option>
            </select>
        </div>
    </div>
    <div class="kfc-actions">
        <button type="button" class="kfc-btn kfc-btn-secondary" id="kf-reset"><i class="fas fa-undo"></i> Reset</button>
        <button type="button" class="kfc-btn kfc-btn-primary" id="kf-apply"><i class="fas fa-check"></i> Terapkan</button>
    </div>
</div>

<div class="category-chips">
    <button type="button" class="chip active" data-kategori="">Semua</button>
    @foreach($kategori as $kat)
        <button type="button" class="chip" data-kategori="{{ $kat }}">{{ ucwords(str_replace('-', ' ', $kat)) }}</button>
    @endforeach
</div>

<div class="katalog-grid" id="books-container">
    @if($kitab->count() > 0)
        @foreach($kitab as $item)
            <div class="katalog-card" onclick="window.location.href='{{ route('kitab.view', $item->id_kitab) }}'">
                <div class="katalog-cover">
                    @if($item->cover)
                        <img src="{{ asset('cover/'.$item->cover) }}" alt="{{ $item->judul }}" loading="lazy">
                    @else
                        <div class="katalog-placeholder"><i class="fas fa-book"></i></div>
                    @endif
                </div>
                <h3 class="katalog-title">{{ \Illuminate\Support\Str::limit($item->judul, 35) }}</h3>
                <p class="katalog-author">{{ $item->penulis }}</p>
                <div class="katalog-footer">
                    <span class="katalog-badge">{{ ucwords(str_replace('-', ' ', $item->kategori)) }}</span>
                    <button type="button" class="katalog-bm bookmark-btn {{ in_array($item->id_kitab, $bookmarkedIds ?? []) ? 'active' : '' }}" data-id="{{ $item->id_kitab }}" onclick="event.stopPropagation();">
                        <i class="{{ in_array($item->id_kitab, $bookmarkedIds ?? []) ? 'fas' : 'far' }} fa-bookmark"></i>
                    </button>
                </div>
            </div>
        @endforeach
    @else
        <div class="empty-state-box">
            <div style="font-size: 3rem; margin-bottom: 12px;">📖</div>
            <h3>Belum ada kitab</h3>
            <p>Coba ubah filter atau pilih kategori lain</p>
        </div>
    @endif
</div>

<div class="pagination-wrap" id="kategori-pagination-wrap">
    @if(isset($kitab) && $kitab->hasPages())
        {{ $kitab->links() }}
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const FILTER_URL = @json(route('kategori.filter'));
        const CSRF = @json(csrf_token());
        const COVER_BASE = @json(rtrim(asset('cover'), '/'));
        const KITAB_VIEW = @json(url('/kitab/view'));
        const BM_ADD = @json(url('/kitab/bookmark'));
        const BM_DEL_BASE = @json(url('/kitab/bookmark/delete'));

        const kategoriButtons = document.querySelectorAll('.chip');
        const container = document.querySelector('#books-container');
        const paginationWrap = document.querySelector('#kategori-pagination-wrap');
        const qInput = document.querySelector('#kf-q');
        const penulisInput = document.querySelector('#kf-penulis');
        const bahasaSelect = document.querySelector('#kf-bahasa');
        const sortSelect = document.querySelector('#kf-sort');
        const btnApply = document.querySelector('#kf-apply');
        const btnReset = document.querySelector('#kf-reset');

        let selectedKategori = '';
        let currentPage = 1;

        function toggleBookmarkUI(btn, isAdded) {
            const icon = btn.querySelector('i');
            if (isAdded) {
                btn.classList.add('active');
                icon.className = 'fas fa-bookmark';
            } else {
                btn.classList.remove('active');
                icon.className = 'far fa-bookmark';
            }
        }

        container.addEventListener('click', async (e) => {
            const btn = e.target.closest('.bookmark-btn');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            const id = btn.dataset.id;
            const isActive = btn.classList.contains('active');
            toggleBookmarkUI(btn, !isActive);

            try {
                const url = isActive ? BM_DEL_BASE + '/' + id : BM_ADD + '/' + id;
                const method = isActive ? 'DELETE' : 'POST';
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                });
                if (res.ok) {
                    const data = await res.json().catch(() => ({}));
                    if (method === 'POST' && data.status === 'exists') {
                        toggleBookmarkUI(btn, true);
                    }
                } else {
                    toggleBookmarkUI(btn, isActive);
                    if (res.status === 401) alert('Silakan login terlebih dahulu.');
                }
            } catch (err) {
                console.error('Bookmark error:', err);
                toggleBookmarkUI(btn, isActive);
            }
        });

        function coverSrc(cover) {
            if (cover) return COVER_BASE + '/' + encodeURIComponent(cover);
            return '';
        }

        function renderGrid(data) {
            container.innerHTML = '';
            if (!data.kitab || data.kitab.length === 0) {
                container.innerHTML = `
                    <div class="empty-state-box">
                        <div style="font-size: 3rem; margin-bottom: 12px;">📖</div>
                        <h3>Tidak ada kitab ditemukan</h3>
                        <p>Coba ubah filter lalu Terapkan</p>
                    </div>`;
                if (paginationWrap) paginationWrap.innerHTML = '';
                return;
            }

            data.kitab.forEach(k => {
                const isBookmarked = data.bookmarkedIds && data.bookmarkedIds.includes(k.id_kitab);
                const hasCover = k.cover && String(k.cover).length > 0;
                const coverImg = hasCover
                    ? `<img src="${coverSrc(k.cover)}" alt="${escapeAttr(k.judul)}" loading="lazy">`
                    : `<div class="katalog-placeholder"><i class="fas fa-book"></i></div>`;
                const judul = String(k.judul || '');
                const judulShort = judul.length > 80 ? judul.slice(0, 80) + '…' : judul;
                const html = `
                    <div class="katalog-card" onclick="window.location.href='${KITAB_VIEW}/${k.id_kitab}'">
                        <div class="katalog-cover">${coverImg}</div>
                        <h3 class="katalog-title">${escapeHtml(judulShort)}</h3>
                        <p class="katalog-author">${escapeHtml(k.penulis || '')}</p>
                        <div class="katalog-footer">
                            <span class="katalog-badge">${escapeHtml(String(k.kategori || '').replace(/-/g, ' '))}</span>
                            <button type="button" class="katalog-bm bookmark-btn ${isBookmarked ? 'active' : ''}" data-id="${k.id_kitab}" onclick="event.stopPropagation();">
                                <i class="${isBookmarked ? 'fas' : 'far'} fa-bookmark"></i>
                            </button>
                        </div>
                    </div>`;
                container.insertAdjacentHTML('beforeend', html);
            });

            if (paginationWrap) {
                paginationWrap.innerHTML = data.pagination_html || '';
                bindPaginationLinks();
            }
        }

        function bindPaginationLinks() {
            if (!paginationWrap) return;
            paginationWrap.querySelectorAll('a').forEach(a => {
                a.addEventListener('click', (ev) => {
                    ev.preventDefault();
                    try {
                        const u = new URL(a.href);
                        const p = parseInt(u.searchParams.get('page') || '1', 10);
                        currentPage = isNaN(p) ? 1 : p;
                    } catch (e) {
                        currentPage = 1;
                    }
                    fetchKitab();
                });
            });
        }

        function escapeHtml(s) {
            if (s == null) return '';
            return String(s)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }
        function escapeAttr(s) {
            return escapeHtml(s).replace(/'/g, '&#039;');
        }

        async function fetchKitab() {
            const params = new URLSearchParams();
            if (selectedKategori) params.set('kategori', selectedKategori);
            const b = (bahasaSelect && bahasaSelect.value) ? bahasaSelect.value.trim() : '';
            if (b) params.set('bahasa', b);
            const q = (qInput && qInput.value) ? qInput.value.trim() : '';
            if (q) params.set('q', q);
            const p = (penulisInput && penulisInput.value) ? penulisInput.value.trim() : '';
            if (p) params.set('penulis', p);
            if (sortSelect && sortSelect.value) params.set('sort', sortSelect.value);
            params.set('page', String(currentPage || 1));

            container.style.opacity = '0.65';
            container.style.pointerEvents = 'none';
            try {
                const res = await fetch(FILTER_URL + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                renderGrid(data);
            } catch (error) {
                console.error('Error fetching:', error);
                container.innerHTML = `<p style="text-align:center; color:#c62828; grid-column: 1/-1;">Gagal memuat data.</p>`;
            } finally {
                container.style.opacity = '1';
                container.style.pointerEvents = 'auto';
            }
        }

        kategoriButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                kategoriButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedKategori = btn.dataset.kategori || '';
                currentPage = 1;
                fetchKitab();
            });
        });

        if (btnApply) btnApply.addEventListener('click', () => { currentPage = 1; fetchKitab(); });
        if (btnReset) btnReset.addEventListener('click', () => {
            if (qInput) qInput.value = '';
            if (penulisInput) penulisInput.value = '';
            if (bahasaSelect) bahasaSelect.selectedIndex = 0;
            if (sortSelect) sortSelect.value = 'newest';
            kategoriButtons.forEach(b => b.classList.remove('active'));
            const semua = document.querySelector('.chip[data-kategori=""]');
            if (semua) semua.classList.add('active');
            selectedKategori = '';
            currentPage = 1;
            fetchKitab();
        });

        try {
            const u0 = new URL(window.location.href);
            const p0 = parseInt(u0.searchParams.get('page') || '1', 10);
            if (!isNaN(p0) && p0 > 0) currentPage = p0;
        } catch (e) {}
        bindPaginationLinks();
    });
</script>

<style>
    .page-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .page-header-icon {
        color: var(--accent-color);
        font-size: 22px;
    }
    .page-header-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--text-color);
        margin: 0;
    }
    .page-header-hint {
        margin: 0;
        font-size: 12px;
        color: var(--light-text);
        max-width: 280px;
        line-height: 1.4;
    }

    .kategori-filter-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        box-shadow: var(--shadow-sm);
        padding: 16px 18px 18px;
        margin-bottom: 20px;
    }
    .kfc-head {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 800;
        color: var(--text-color);
        margin-bottom: 14px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .kfc-head i { color: var(--primary-color); }
    .kfc-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 14px;
    }
    @media (max-width: 640px) {
        .kfc-grid { grid-template-columns: 1fr; }
        .kfc-span-2 { grid-column: auto !important; }
    }
    .kfc-span-2 { grid-column: 1 / -1; }
    .kfc-field label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 6px;
    }
    .kfc-input, .kfc-select {
        width: 100%;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--input-bg);
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        color: var(--text-color);
        outline: none;
    }
    .kfc-input:focus, .kfc-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(27, 94, 59, 0.12);
    }
    .kfc-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 16px;
        flex-wrap: wrap;
    }
    .kfc-btn {
        border: none;
        border-radius: 14px;
        padding: 10px 18px;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }
    .kfc-btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: #fff;
        box-shadow: 0 4px 14px rgba(27, 94, 59, 0.22);
    }
    .kfc-btn-primary:hover { filter: brightness(1.05); }
    .kfc-btn-secondary {
        background: var(--secondary-color);
        color: var(--text-color);
        border: 1px solid var(--border-color);
    }

    .category-chips {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 16px;
        margin-bottom: 20px;
        scrollbar-width: none;
    }
    .category-chips::-webkit-scrollbar { display: none; }
    .chip {
        padding: 8px 20px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
        color: var(--text-color);
        font-weight: 600;
        font-size: 13px;
        white-space: nowrap;
        cursor: pointer;
        transition: 0.2s;
        font-family: 'Poppins', sans-serif;
    }
    .chip:hover, .chip.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(27, 94, 59, 0.2);
    }

    .katalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
    }
    .katalog-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 12px;
        cursor: pointer;
        transition: 0.25s;
        display: flex;
        flex-direction: column;
    }
    .katalog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        border-color: var(--primary-light);
    }
    .katalog-cover {
        width: 100%;
        height: 180px;
        border-radius: 12px;
        overflow: hidden;
        background: #eef2f5;
        margin-bottom: 10px;
    }
    .katalog-cover img { width: 100%; height: 100%; object-fit: cover; }
    .katalog-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white; font-size: 2rem;
    }
    .katalog-title {
        font-size: 14px; font-weight: 700; color: var(--text-color);
        line-height: 1.3; margin-bottom: 4px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .katalog-author {
        font-size: 12px; color: var(--light-text); margin-bottom: 8px; flex-grow: 1;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .katalog-footer {
        display: flex; justify-content: space-between; align-items: center; margin-top: auto;
    }
    .katalog-badge {
        font-size: 10px; font-weight: 600; padding: 4px 8px;
        border-radius: 8px; background: #F0F7F3; color: var(--primary-color);
        text-transform: capitalize;
    }
    body.dark-mode .katalog-badge { background: rgba(27,94,59,0.15); }
    .katalog-bm {
        background: none; border: none; color: var(--light-text);
        font-size: 16px; cursor: pointer; padding: 0; transition: 0.2s;
    }
    .katalog-bm.active { color: var(--primary-color); }

    .empty-state-box {
        grid-column: 1 / -1;
        text-align: center;
        padding: 50px 20px;
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px dashed var(--border-color);
        color: var(--light-text);
    }
    .empty-state-box h3 { color: var(--text-color); margin-bottom: 4px; }

    .pagination-wrap { margin-top: 30px; display: flex; justify-content: center; }

    @media (max-width: 480px) {
        .katalog-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .katalog-cover { height: 140px; }
    }
</style>

@endsection
