@extends('Template')

@section('isi')
<div class="page-heading mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h3 class="fw-bold text-dark">Moderasi Artikel & Kajian</h3>
        <p class="text-subtitle text-muted mb-0">Tinjau konten artikel dakwah dan kajian ilmiah yang diajukan oleh kontributor penulis sebelum diterbitkan.</p>
    </div>
    <div>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary px-4 py-2.5 d-inline-flex align-items-center gap-2" style="border-radius: 8px; box-shadow: 0 4px 12px rgba(27, 94, 59, 0.15);">
            <i class="fas fa-plus-circle"></i> Tulis & Upload Artikel Admin
        </a>
    </div>
</div>

<div class="row">
    <!-- Session Alerts -->
    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center p-3 mb-4 text-success" style="background: rgba(46, 125, 50, 0.1); border-radius: 8px;">
                <i class="fas fa-check-circle fa-lg me-3"></i>
                <div class="small fw-bold">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <!-- Pending Articles Grid -->
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow-sm animate-fade-in" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-history text-warning me-2"></i> Pengajuan Artikel Baru ({{ $pendingArticles->count() }})
                </h5>
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">Menunggu Review</span>
            </div>

            <div class="card-body p-4">
                @if($pendingArticles->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-clipboard-check fa-3x mb-3 text-muted" style="opacity: 0.35;"></i>
                        <h6 class="fw-bold text-dark">Tidak Ada Artikel Menunggu Review</h6>
                        <p class="small text-muted mb-0">Semua artikel kajian dakwah telah selesai dimoderasi.</p>
                    </div>
                @else
                    @foreach($pendingArticles as $article)
                        <div class="p-4 mb-4 rounded border position-relative" style="background: #fafafa; border-color: #e9ecef !important;">
                            <!-- Header / Meta -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="d-flex align-items-center flex-wrap gap-1.5 mb-2">
                                        <span class="badge bg-secondary text-white py-1 px-2.5" style="font-size: 10px; border-radius: 4px;">
                                            {{ $article->kategori }}
                                        </span>
                                        @if($article->reject_reason !== null)
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle py-1 px-2.5 fw-bold" style="font-size: 10px; border-radius: 4px;">
                                                <i class="fas fa-redo-alt me-1"></i> Revisi Penulis
                                            </span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle py-1 px-2.5 fw-bold" style="font-size: 10px; border-radius: 4px;">
                                                <i class="fas fa-plus-circle me-1"></i> Pengajuan Baru
                                            </span>
                                        @endif
                                    </div>
                                    <h5 class="fw-extrabold text-dark mb-1">{{ $article->title }}</h5>
                                    <small class="text-muted">
                                        <i class="fas fa-user-edit me-1"></i> Penulis: <strong>{{ $article->custom_author ?? $article->author->username }}</strong> 
                                        @if(!$article->custom_author)
                                            <span class="text-muted-light">({{ $article->author->pendidikan_terakhir }})</span> 
                                        @else
                                            <span class="text-muted-light">(Kontributor Dakwah)</span>
                                        @endif
                                        | Diunggah: {{ $article->created_at->format('d M Y - H:i') }}
                                    </small>
                                </div>
                            </div>

                            <!-- Kitab reference indicator -->
                            @if($article->kitab)
                                <div class="mb-3 p-2.5 bg-white rounded border border-light d-flex align-items-center gap-2" style="font-size: 11px;">
                                    <i class="fas fa-book text-success"></i>
                                    <span><strong>Rujukan Kitab:</strong> {{ $article->kitab->judul }} | <strong>Halaman PDF:</strong> {{ $article->referensi_halaman ?? '-' }}</span>
                                </div>
                            @endif

                            <!-- Action Forms -->
                            <div class="d-flex align-items-center justify-content-end border-top pt-3" style="border-color: #eceff1 !important;">
                                <!-- Detailed Review Modal Trigger -->
                                <button type="button" onclick="openReviewModal({{ $article->id }})" class="btn btn-outline-primary px-4 py-2.5 d-inline-flex align-items-center gap-2 w-100 justify-content-center" style="border-radius: 8px; font-weight: 600; transition: all 0.25s ease;">
                                    <i class="fas fa-book-reader"></i> Baca & Tinjau Detail
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Published Articles Sidebar -->
    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow-sm animate-fade-in" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-globe text-success me-2"></i> Artikel Terbit ({{ $publishedArticles->count() }})
                </h5>
            </div>

            <div class="card-body px-4 py-3">
                @if($publishedArticles->isEmpty())
                    <div class="text-center py-4 text-muted small">Belum ada artikel yang diterbitkan.</div>
                @else
                    <div class="list-group list-group-flush" style="max-height: 520px; overflow-y: auto;">
                        @foreach($publishedArticles as $pub)
                            <div class="list-group-item px-0 py-3 border-bottom border-light" id="published-article-{{ $pub->id }}">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="overflow-hidden">
                                        <h6 class="mb-1 fw-bold text-dark text-truncate" style="font-size: 13px;">{{ $pub->title }}</h6>
                                        <small class="text-muted d-block" style="font-size: 11px;">
                                            <i class="fas fa-user text-muted me-1"></i> {{ $pub->custom_author ?? $pub->author->username }}
                                        </small>
                                        <span class="badge text-muted p-0 mt-1" style="font-size: 10px; color: var(--accent-color) !important;">
                                            {{ $pub->kategori }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark border d-block mb-1">
                                            <i class="fas fa-eye me-1"></i> {{ $pub->views }}
                                        </span>
                                        <button type="button" onclick="openDeleteModal({{ $pub->id }}, '{{ $pub->title }}')" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1" style="font-size: 11px; padding: 4px 8px; border-radius: 6px;">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>


</div>

<!-- Article Review Modal -->
<div class="modal fade" id="reviewArticleModal" tabindex="-1" aria-labelledby="reviewArticleModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 12px; border: 0; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            <div class="modal-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-1" id="reviewArticleModalLabel">Tinjau Manuskrip Kajian</h5>
                    <div class="d-flex align-items-center gap-2">
                        <span id="modal-category" class="badge bg-primary px-3 py-1.5" style="font-size: 11px; border-radius: 20px;">Kategori</span>
                        <small id="modal-date" class="text-muted"><i class="far fa-calendar-alt me-1"></i> Tanggal</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0" style="background: #f8f9fa;">
                <!-- Loading State -->
                <div id="modal-loader" class="d-flex justify-content-center align-items-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <!-- Content State -->
                <div id="modal-content-container" style="display: none;">
                    <div class="row g-0">
                        <!-- Left Side: Article Content -->
                        <div class="col-12 col-xl-8 border-end" style="border-color: #eceff1 !important; background: white;">
                            <div class="p-4 p-md-5">
                                <h2 id="modal-title" class="fw-extrabold text-dark mb-4" style="line-height: 1.35; font-size: 26px; border-bottom: 2px solid var(--border-color); padding-bottom: 20px;">
                                    Judul Artikel
                                </h2>
                                
                                <div id="modal-article-body" class="article-rich-content text-dark" style="font-size: 16px; line-height: 1.9; letter-spacing: 0.1px;">
                                    <!-- Dynamic content goes here -->
                                </div>
                                
                                <!-- Pagination controls for multi-page articles -->
                                <div id="modal-pagination-container" class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top flex-wrap gap-3" style="display: none !important;">
                                    <span class="small text-muted fw-bold" id="modalPageIndicator">Halaman 1 dari 1</span>
                                    <nav aria-label="Article Page Navigation">
                                        <ul class="pagination pagination-sm mb-0" id="modal-pagination-list" style="gap: 5px;">
                                            <!-- Dynamically generated list items -->
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>

                        <!-- Right Side: Metadata and Actions -->
                        <div class="col-12 col-xl-4 bg-light p-4">
                            <!-- Revision Note (If Any) -->
                            <div id="modal-revision-note" style="display: none;">
                                <div class="alert alert-warning border-0 small mb-4 p-3 text-warning-emphasis bg-warning bg-opacity-10 text-start" style="border-radius: 8px; border: 1.5px solid rgba(255, 147, 0, 0.2) !important;">
                                    <h6 class="fw-bold mb-1" style="color: #c46200; font-size: 13px;"><i class="fas fa-exclamation-triangle me-1"></i> Catatan Revisi Sebelumnya:</h6>
                                    <p id="modal-reject-reason-text" class="mb-0 small" style="line-height: 1.5; font-style: italic;">Alasan revisi</p>
                                </div>
                            </div>

                            <!-- Moderation Action Panel -->
                            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important; background: white;">
                                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-balance-scale text-primary me-2"></i> Keputusan Moderasi</h5>
                                
                                <!-- Reject Form Panel (hidden by default) -->
                                <div id="reject-form-panel" style="display: none;" class="mb-3">
                                    <label for="modal-reject-input" class="form-label small fw-bold text-dark">Alasan Penolakan / Revisi</label>
                                    <textarea id="modal-reject-input" class="form-control mb-2" rows="3" placeholder="Tulis catatan revisi..." style="border-radius: 8px; font-size: 13px;"></textarea>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-danger btn-sm w-100 fw-bold" onclick="submitModeration('reject')">Kirim Revisi</button>
                                        <button type="button" class="btn btn-light btn-sm w-100" onclick="toggleRejectForm(false)">Batal</button>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div id="action-buttons-panel" class="d-flex flex-column gap-3">
                                    <button type="button" class="btn btn-success w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-bold" 
                                            style="border-radius: 8px; box-shadow: 0 4px 10px rgba(46, 125, 50, 0.15);"
                                            onclick="submitModeration('approve')">
                                        <i class="fas fa-check-double"></i> Setujui & Terbitkan
                                    </button>

                                    <button type="button" class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-bold" 
                                            style="border-radius: 8px;"
                                            onclick="toggleRejectForm(true)">
                                        <i class="fas fa-ban"></i> Tolak / Butuh Revisi
                                    </button>
                                </div>
                            </div>

                            <!-- Referenced Book -->
                            <div id="modal-kitab-container" style="display: none;" class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important; background: rgba(27, 94, 59, 0.03);">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-book-open text-success me-2"></i> Buku Rujukan Penulis</h6>
                                <div class="p-3 bg-white rounded border border-light d-flex align-items-start gap-3">
                                    <div class="ref-icon bg-light text-success p-2.5 rounded-3 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-book-reader fa-lg"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 id="modal-kitab-judul" class="fw-bold text-dark text-truncate mb-1" style="font-size: 13.5px;">Judul Kitab</h6>
                                        <small id="modal-kitab-penulis" class="text-muted d-block mb-1">Karya: Penulis</small>
                                        <span id="modal-kitab-halaman" style="display:none;" class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle">Halaman PDF: 1</span>
                                    </div>
                                </div>
                                <a id="modal-kitab-link" href="#" target="_blank" class="btn btn-outline-success w-100 mt-3 d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-external-link-alt"></i> Buka PDF Kitab Asli
                                </a>
                            </div>

                            <!-- Author Bio -->
                            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important; background: white;">
                                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-user-edit text-accent me-2"></i> Profil Penulis</h5>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div id="modal-author-initial" class="avatar bg-primary bg-opacity-10 text-primary rounded-3 fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 18px;">
                                        A
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 id="modal-author-name" class="fw-bold text-dark mb-1 text-truncate">Nama Penulis</h6>
                                        <small id="modal-author-edu" class="text-muted d-block text-truncate">
                                            <i class="fas fa-graduation-cap me-1"></i> Pendidikan
                                        </small>
                                    </div>
                                </div>
                                <div id="modal-author-bio" class="p-3 bg-light rounded-3" style="font-size: 12px; line-height: 1.6; color: var(--light-text);">
                                    Biografi
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Immersive Reader Typography tweaks inside Modal */
#modal-article-body {
    word-wrap: break-word;
    word-break: break-word;
    overflow-wrap: break-word;
}
#modal-article-body p {
    margin-bottom: 24px;
    text-align: justify;
}
#modal-article-body blockquote {
    background: #fafafa;
    border-left: 4px solid var(--primary-color);
    padding: 16px 20px;
    margin: 28px 0;
    border-radius: 0 8px 8px 0;
    font-size: 15.5px;
    line-height: 1.8;
    color: var(--text-secondary);
    font-style: italic;
}
#modal-article-body blockquote::before {
    content: "\201C";
    font-size: 44px;
    color: var(--accent-color);
    font-family: serif;
    line-height: 0;
    display: inline-block;
    vertical-align: -18px;
    margin-right: 6px;
}
#modal-article-body h2, #modal-article-body h3 {
    font-weight: 800;
    color: var(--primary-dark);
    margin: 36px 0 16px 0;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let currentModalArticleId = null;
    let currentModalPage = 1;
    let totalModalPages = 1;
    let currentDeleteArticleId = null;

    // SweetAlert Toast Mixin
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        background: '#fff',
        color: '#333'
    });

    // Open Delete Modal with SweetAlert
    function openDeleteModal(articleId, articleTitle) {
        Swal.fire({
            title: 'Hapus Artikel',
            html: `Apakah Anda yakin ingin menghapus artikel ini?<br><small class="text-muted">"${articleTitle}"</small><br><br><small class="text-danger fw-bold">Tindakan ini tidak dapat dibatalkan!</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash-alt me-1"></i> Ya, Hapus',
            confirmButtonColor: '#dc3545',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                processDelete(articleId);
            }
        });
    }

    // Process Delete AJAX
    function processDelete(articleId) {
        Swal.fire({
            title: 'Menghapus...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(`/admin/artikel/${articleId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success toast
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });

                // Remove article from DOM with animation
                const articleElement = document.getElementById(`published-article-${articleId}`);
                if (articleElement) {
                    articleElement.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    articleElement.style.opacity = '0';
                    articleElement.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        articleElement.remove();

                        // Update count badge
                        const countEl = document.querySelector('.card-header h5');
                        if (countEl) {
                            const match = countEl.innerText.match(/\d+/);
                            if (match) {
                                const currentCount = parseInt(match[0]);
                                if (currentCount > 0) {
                                    countEl.innerHTML = `<i class="fas fa-globe text-success me-2"></i> Artikel Terbit (${currentCount - 1})`;
                                }
                            }
                        }

                        // Show empty state if no articles left
                        const remainingArticles = document.querySelectorAll('[id^="published-article-"]');
                        if (remainingArticles.length === 0) {
                            const listContainer = document.querySelector('.list-group');
                            if (listContainer) {
                                listContainer.innerHTML = '<div class="text-center py-4 text-muted small">Belum ada artikel yang diterbitkan.</div>';
                            }
                        }
                    }, 300);
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message || 'Terjadi kesalahan.'
                });
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal menghubungi server.'
            });
        });
    }

    function openReviewModal(articleId) {
        currentModalArticleId = articleId;
        
        // Reset states
        document.getElementById('modal-loader').style.display = 'flex';
        document.getElementById('modal-content-container').style.display = 'none';
        toggleRejectForm(false);
        
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('reviewArticleModal'));
        modal.show();

        // Fetch data via AJAX
        fetch(`/admin/review/artikel/${articleId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success && data.article) {
                populateModal(data.article);
            } else {
                Toast.fire({ icon: 'error', title: 'Gagal memuat detail artikel.' });
                modal.hide();
            }
        })
        .catch(err => {
            console.error(err);
            Toast.fire({ icon: 'error', title: 'Terjadi kesalahan jaringan.' });
            modal.hide();
        });
    }

    function populateModal(article) {
        document.getElementById('modal-title').innerText = article.title;
        document.getElementById('modal-category').innerText = article.kategori;
        document.getElementById('modal-date').innerHTML = `<i class="far fa-calendar-alt me-1"></i> ${article.created_at_formatted}`;
        
        // Revision note
        if(article.reject_reason) {
            document.getElementById('modal-revision-note').style.display = 'block';
            document.getElementById('modal-reject-reason-text').innerText = `"${article.reject_reason}"`;
        } else {
            document.getElementById('modal-revision-note').style.display = 'none';
        }

        // Author
        const authorName = article.custom_author || article.author_username;
        document.getElementById('modal-author-initial').innerText = authorName.charAt(0).toUpperCase();
        document.getElementById('modal-author-name').innerText = authorName;
        document.getElementById('modal-author-edu').innerHTML = `<i class="fas fa-graduation-cap me-1"></i> ${article.author_pendidikan}`;
        document.getElementById('modal-author-bio').innerText = article.author_biografi;

        // Kitab
        if(article.kitab) {
            document.getElementById('modal-kitab-container').style.display = 'block';
            document.getElementById('modal-kitab-judul').innerText = article.kitab.judul;
            document.getElementById('modal-kitab-penulis').innerText = `Karya: ${article.kitab.penulis}`;
            document.getElementById('modal-kitab-link').href = article.kitab.read_url;
            
            if(article.kitab.referensi_halaman) {
                document.getElementById('modal-kitab-halaman').style.display = 'inline-block';
                document.getElementById('modal-kitab-halaman').innerText = `Halaman PDF: ${article.kitab.referensi_halaman}`;
            } else {
                document.getElementById('modal-kitab-halaman').style.display = 'none';
            }
        } else {
            document.getElementById('modal-kitab-container').style.display = 'none';
        }

        // Parse pages
        const pages = article.content.split('<!-- pagebreak -->');
        totalModalPages = pages.length;
        currentModalPage = 1;

        let html = '';
        pages.forEach((pageContent, idx) => {
            html += `<div class="modal-article-page" id="modal-page-${idx + 1}" style="display: ${idx === 0 ? 'block' : 'none'}; min-height: 250px;">
                        ${pageContent}
                     </div>`;
        });
        document.getElementById('modal-article-body').innerHTML = html;

        // Render Pagination UI
        if(totalModalPages > 1) {
            document.getElementById('modal-pagination-container').style.setProperty('display', 'flex', 'important');
            let paginationHtml = `
                <li class="page-item disabled" id="modal-prev-btn">
                    <a class="page-link" href="javascript:void(0)" onclick="changeModalPage(-1)" style="border: none; border-radius: 8px; padding: 6px 12px; background-color: #f8f9fa; color: var(--primary-color); font-weight: 600;">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>`;
            
            for(let p = 1; p <= totalModalPages; p++) {
                paginationHtml += `
                    <li class="page-item ${p === 1 ? 'active' : ''}" id="modal-page-btn-${p}">
                        <a class="page-link" href="javascript:void(0)" onclick="gotoModalPage(${p})" style="border: none; border-radius: 8px; padding: 6px 12px; font-weight: 600; ${p === 1 ? 'background-color: var(--primary-color) !important; color: white !important;' : 'background-color: #f8f9fa; color: var(--text-color);'}">
                            ${p}
                        </a>
                    </li>`;
            }

            paginationHtml += `
                <li class="page-item" id="modal-next-btn">
                    <a class="page-link" href="javascript:void(0)" onclick="changeModalPage(1)" style="border: none; border-radius: 8px; padding: 6px 12px; background-color: #f8f9fa; color: var(--primary-color); font-weight: 600;">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>`;
            
            document.getElementById('modal-pagination-list').innerHTML = paginationHtml;
            document.getElementById('modalPageIndicator').innerText = `Halaman 1 dari ${totalModalPages}`;
        } else {
            document.getElementById('modal-pagination-container').style.setProperty('display', 'none', 'important');
        }

        // Show content
        document.getElementById('modal-loader').style.display = 'none';
        document.getElementById('modal-content-container').style.display = 'block';
    }

    function gotoModalPage(pageNum) {
        if (pageNum < 1 || pageNum > totalModalPages) return;

        // Hide current
        document.getElementById(`modal-page-${currentModalPage}`).style.display = 'none';
        document.getElementById(`modal-page-btn-${currentModalPage}`).classList.remove('active');
        const oldLink = document.getElementById(`modal-page-btn-${currentModalPage}`).querySelector('.page-link');
        oldLink.style.setProperty('background-color', '#f8f9fa', 'important');
        oldLink.style.setProperty('color', 'var(--text-color)', 'important');

        // Show new
        currentModalPage = pageNum;
        document.getElementById(`modal-page-${currentModalPage}`).style.display = 'block';
        document.getElementById(`modal-page-btn-${currentModalPage}`).classList.add('active');
        const newLink = document.getElementById(`modal-page-btn-${currentModalPage}`).querySelector('.page-link');
        newLink.style.setProperty('background-color', 'var(--primary-color)', 'important');
        newLink.style.setProperty('color', 'white', 'important');

        // Indicators & Buttons
        document.getElementById('modalPageIndicator').innerText = `Halaman ${currentModalPage} dari ${totalModalPages}`;
        document.getElementById('modal-prev-btn').classList.toggle('disabled', currentModalPage === 1);
        document.getElementById('modal-next-btn').classList.toggle('disabled', currentModalPage === totalModalPages);

        document.getElementById('reviewArticleModal').querySelector('.modal-body').scrollTop = 0;
    }

    function changeModalPage(offset) {
        gotoModalPage(currentModalPage + offset);
    }

    function toggleRejectForm(show) {
        if(show) {
            document.getElementById('action-buttons-panel').style.display = 'none';
            document.getElementById('reject-form-panel').style.display = 'block';
            document.getElementById('modal-reject-input').value = '';
            document.getElementById('modal-reject-input').focus();
        } else {
            document.getElementById('reject-form-panel').style.display = 'none';
            document.getElementById('action-buttons-panel').style.display = 'flex';
        }
    }

    function submitModeration(action) {
        if(!currentModalArticleId) return;

        let url = '';
        let bodyData = null;

        if (action === 'approve') {
            url = `/admin/review/artikel/${currentModalArticleId}/approve`;
        } else if (action === 'reject') {
            const reason = document.getElementById('modal-reject-input').value.trim();
            if(!reason) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Alasan penolakan / revisi wajib diisi!' });
                return;
            }
            url = `/admin/review/artikel/${currentModalArticleId}/reject`;
            bodyData = JSON.stringify({ reject_reason: reason });
        }

        // Show loading state on buttons
        const btnContainer = document.querySelector(action === 'approve' ? '#action-buttons-panel' : '#reject-form-panel');
        const oldHtml = btnContainer.innerHTML;
        btnContainer.innerHTML = '<div class="text-center py-2"><div class="spinner-border text-primary spinner-border-sm" role="status"></div> Mengirim Keputusan...</div>';

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: bodyData
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Hide modal
                const modalEl = document.getElementById('reviewArticleModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.hide();

                // Show Toast
                Toast.fire({
                    icon: 'success',
                    title: data.message
                });

                // Fade out card in dashboard
                const cardTriggerBtn = document.querySelector(`button[onclick="openReviewModal(${currentModalArticleId})"]`);
                if(cardTriggerBtn) {
                    const card = cardTriggerBtn.closest('.p-4.mb-4.rounded.border.position-relative'); // The article card container
                    if(card) {
                        card.style.transition = 'opacity 0.4s ease, transform 0.4s ease, height 0.4s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            card.remove();
                            // Update count badge
                            const countEl = document.querySelector('.card-header h5');
                            if(countEl) {
                                const match = countEl.innerText.match(/\d+/);
                                if(match) {
                                    const currentCount = parseInt(match[0]);
                                    if(currentCount > 0) {
                                        countEl.innerHTML = `<i class="fas fa-history text-warning me-2"></i> Pengajuan Artikel Baru (${currentCount - 1})`;
                                    }
                                }
                            }
                        }, 400);
                    }
                }
                
                // If there's an empty state placeholder that needs to be shown, we could do it here
                setTimeout(() => {
                    if (document.querySelectorAll('.p-4.mb-4.rounded.border.position-relative').length === 0) {
                        location.reload(); // Fallback to show the empty state cleanly if it was the last one
                    }
                }, 450);

            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan.' });
                btnContainer.innerHTML = oldHtml;
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menghubungi server.' });
            btnContainer.innerHTML = oldHtml;
        });
    }
</script>
@endsection
