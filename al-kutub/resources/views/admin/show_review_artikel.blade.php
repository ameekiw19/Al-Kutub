@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold text-dark">Detail Tinjauan Manuskrip Kajian</h3>
            <p class="text-subtitle text-muted mb-0">Tinjau konten dakwah secara seksama, periksa dalil ilmiah, dan berikan penilaian kelayakan sebelum dipublikasikan.</p>
        </div>
        <a href="{{ route('admin.review.artikel') }}" class="btn btn-outline-secondary px-3 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Antrean
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center p-3 mb-4 text-success" style="background: rgba(46, 125, 50, 0.1); border-radius: 8px;">
        <i class="fas fa-check-circle fa-lg me-3"></i>
        <div class="small fw-bold">{{ session('success') }}</div>
    </div>
@endif

<div class="row">
    <!-- Left Column: Immersive Full Article Content Reader Sheet -->
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color) !important;">
            <!-- Article Header Metadata banner -->
            <div class="card-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-1.5">
                    <span class="badge bg-primary px-3 py-1.5" style="font-size: 11px; border-radius: 20px;">
                        {{ $article->kategori }}
                    </span>
                    @if($article->reject_reason !== null)
                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1.5 fw-bold" style="font-size: 11px; border-radius: 20px;">
                            <i class="fas fa-redo-alt me-1"></i> Revisi Penulis
                        </span>
                    @endif
                </div>
                <small class="text-muted">
                    <i class="far fa-calendar-alt me-1.5"></i> Diunggah: {{ $article->created_at->locale('id')->isoFormat('dddd, D MMMM Y - H:i') }}
                </small>
            </div>

            <!-- Reading Body Card -->
            <div class="card-body p-4 p-md-5 bg-white">
                <h2 class="fw-extrabold text-dark mb-4" style="line-height: 1.35; font-size: 26px; border-bottom: 2px solid var(--border-color); padding-bottom: 20px;">
                    {{ $article->title }}
                </h2>

                @php
                    $articlePages = explode('<!-- pagebreak -->', $article->content);
                    $totalArticlePages = count($articlePages);
                @endphp

                <!-- Immersive Reading Area -->
                <div class="article-rich-content text-dark" style="font-size: 16px; line-height: 1.9; letter-spacing: 0.1px;">
                    @foreach($articlePages as $index => $pageContent)
                        <div class="article-preview-page" id="article-page-{{ $index + 1 }}" style="display: {{ $index === 0 ? 'block' : 'none' }}; min-height: 250px;">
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
                            document.querySelector('.article-rich-content').scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }

                        function changeArticlePage(offset) {
                            gotoArticlePage(currentArticlePage + offset);
                        }
                    </script>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Writer Metadata Bio & Control Actions Pane -->
    <div class="col-12 col-xl-4 mb-4">
        <!-- Moderation Action Panel -->
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important; background: #fafafa;">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-balance-scale text-primary me-2"></i> Keputusan Moderasi</h5>
            <p class="small text-muted mb-4">Silakan baca seluruh dalil dan materi di sebelah kiri terlebih dahulu sebelum mengambil keputusan publikasi.</p>

            @if($article->reject_reason !== null)
                <div class="alert alert-warning border-0 small mb-4 p-3 text-warning-emphasis bg-warning bg-opacity-10 text-start" style="border-radius: 8px; border: 1.5px solid rgba(255, 147, 0, 0.2) !important;">
                    <h6 class="fw-bold mb-1" style="color: #c46200; font-size: 13px;"><i class="fas fa-exclamation-triangle me-1"></i> Catatan Revisi Sebelumnya:</h6>
                    <p class="mb-0 small" style="line-height: 1.5; font-style: italic;">"{{ $article->reject_reason }}"</p>
                </div>
            @endif

            <div class="d-flex flex-column gap-3">
                <!-- Approve Button (SweetAlert2) -->
                <button type="button" class="btn btn-success w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-bold" 
                        style="border-radius: 8px; box-shadow: 0 4px 10px rgba(46, 125, 50, 0.15);"
                        onclick="confirmApproveArticle()">
                    <i class="fas fa-check-double"></i> Setujui & Terbitkan
                </button>

                <!-- Reject Button (SweetAlert2) -->
                <button type="button" class="btn btn-danger w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-bold" 
                        style="border-radius: 8px; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.15);"
                        onclick="confirmRejectArticle()">
                    <i class="fas fa-ban"></i> Tolak / Butuh Revisi
                </button>
            </div>
        </div>

        <!-- Referenced Book Card if any -->
        @if($article->kitab)
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important; background: rgba(27, 94, 59, 0.03);">
                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-book-open text-success me-2"></i> Buku Rujukan Penulis</h6>
                
                <div class="p-3 bg-white rounded border border-light d-flex align-items-start gap-3">
                    <div class="ref-icon bg-light text-success p-2.5 rounded-3 d-flex align-items-center justify-content-center">
                        <i class="fas fa-book-reader fa-lg"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h6 class="fw-bold text-dark text-truncate mb-1" style="font-size: 13.5px;" title="{{ $article->kitab->judul }}">{{ $article->kitab->judul }}</h6>
                        <small class="text-muted d-block mb-1">Karya: {{ $article->kitab->penulis }}</small>
                        @if($article->referensi_halaman)
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle">Halaman PDF: {{ $article->referensi_halaman }}</span>
                        @endif
                    </div>
                </div>
                
                <a href="{{ route('kitab.read', ['id_kitab' => $article->kitab_id]) }}#page={{ $article->referensi_halaman ?? 1 }}" 
                   target="_blank" 
                   class="btn btn-outline-success w-100 mt-3 d-flex align-items-center justify-content-center gap-2" 
                   style="border-radius: 8px; font-size: 13px;">
                    <i class="fas fa-external-link-alt"></i> Buka PDF Kitab Asli
                </a>
            </div>
        @endif

        <!-- Author Bio Card Information -->
        <div class="card border-0 shadow-sm p-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important;">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-user-edit text-accent me-2"></i> Profil Penulis</h5>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar bg-primary bg-opacity-10 text-primary rounded-3 fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 18px;">
                    {{ strtoupper(substr($article->custom_author ?? $article->author->username, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $article->custom_author ?? $article->author->username }}</h6>
                    <small class="text-muted d-block text-truncate">
                        <i class="fas fa-graduation-cap me-1"></i> {{ $article->custom_author ? 'Kontributor Dakwah' : ($article->author->pendidikan_terakhir ?: 'Santri / Kontributor') }}
                    </small>
                </div>
            </div>

            @if(!$article->custom_author && $article->author->biografi_singkat)
                <div class="p-3 bg-light rounded-3" style="font-size: 12px; line-height: 1.6; color: var(--light-text);">
                    "{{ $article->author->biografi_singkat }}"
                </div>
            @else
                <div class="p-3 bg-light rounded-3" style="font-size: 12px; line-height: 1.6; color: var(--light-text);">
                    Kajian ilmiah eksternal yang diunggah dan dirujuk langsung dari literatur ulama terpercaya.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
/* Immersive Reader Typography tweaks */
.article-rich-content {
    word-wrap: break-word;
    word-break: break-word;
    overflow-wrap: break-word;
}
.article-rich-content p {
    margin-bottom: 24px;
    text-align: justify;
}
.article-rich-content blockquote {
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
.article-rich-content blockquote::before {
    content: "\201C";
    font-size: 44px;
    color: var(--accent-color);
    font-family: serif;
    line-height: 0;
    display: inline-block;
    vertical-align: -18px;
    margin-right: 6px;
}
.article-rich-content h2, .article-rich-content h3 {
    font-weight: 800;
    color: var(--primary-dark);
    margin: 36px 0 16px 0;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmApproveArticle() {
    Swal.fire({
        icon: 'question',
        title: '<i class="fas fa-check-circle text-success me-2"></i> Setujui & Terbitkan',
        html: `
            <p class="mb-3" style="font-size: 14.5px;">Apakah Anda yakin ingin menyetujui dan menerbitkan manuskrip kajian ilmiah ini?</p>
            <div class="p-3 rounded mb-2 text-start" style="background: #f8f9fa; border-left: 3px solid #198754;">
                <strong class="text-dark small d-block mb-1">Judul Artikel:</strong>
                <span class="text-muted small fw-semibold">{{ $article->title }}</span>
            </div>
            <small class="text-muted d-block mt-3 text-start"><i class="fas fa-info-circle me-1 text-primary"></i> Artikel yang diterbitkan akan langsung tampil di beranda artikel publik dan aplikasi Android Al-Kutub.</small>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check-double me-1"></i> Ya, Setujui & Terbitkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        reverseButtons: true,
        customClass: { popup: 'text-start' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.review.artikel.approve", $article->id) }}';
            var csrf = document.createElement('input');
            csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function confirmRejectArticle() {
    Swal.fire({
        icon: 'warning',
        title: '<i class="fas fa-exclamation-triangle text-danger me-2"></i> Tolak / Minta Revisi',
        html: `
            <div class="text-start mb-3">
                <span class="text-muted d-block mb-1 small">Artikel yang ditolak:</span>
                <div class="p-3 rounded small fw-bold text-dark" style="background: #f8f9fa; border-left: 3px solid #dc3545; line-height: 1.5;">{{ $article->title }}</div>
            </div>
            <div class="text-start mb-2">
                <label class="form-label small fw-bold text-dark mb-2">Alasan Penolakan / Catatan Revisi</label>
                <textarea id="swal-reject-reason" class="form-control" rows="4" 
                          placeholder="Tulis catatan revisi ilmiah atau bahasa secara detail dan santun..."
                          style="border-radius: 8px; border: 1.5px solid #dee2e6; font-size: 13px;"></textarea>
                <div class="form-text small text-muted text-start mt-2">Penulis akan membaca catatan revisi ini di dashboard pribadi mereka.</div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> Kirim Revisi',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        reverseButtons: true,
        focusConfirm: false,
        customClass: { popup: 'text-start' },
        preConfirm: () => {
            const reason = document.getElementById('swal-reject-reason').value.trim();
            if (!reason) {
                Swal.showValidationMessage('Alasan penolakan wajib diisi!');
                return false;
            }
            return reason;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.review.artikel.reject", $article->id) }}';
            var csrf = document.createElement('input');
            csrf.type = 'hidden'; csrf.name = '_token'; csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            var reasonInput = document.createElement('input');
            reasonInput.type = 'hidden'; reasonInput.name = 'reject_reason'; reasonInput.value = result.value;
            form.appendChild(reasonInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endsection
