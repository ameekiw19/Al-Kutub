@extends('TemplateUser')

@section('konten')
<!-- Summernote Lite CDN (Lightweight and zero conflicts with Bootstrap 5) -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<div class="container py-4">
    
    <!-- Navigation / Breadcrumbs -->
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <a href="{{ route('penulis.dashboard') }}" class="text-decoration-none" style="color: var(--primary-color); font-weight: 600; font-size: 14px;">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
        <span class="badge" style="background: rgba(200, 169, 81, 0.12); color: var(--accent-color); padding: 6px 12px; border-radius: 8px;">
            {{ isset($article) ? 'Edit Tulisan' : 'Tulis Kajian Baru' }}
        </span>
    </div>

    <!-- Main Workspace Form -->
    <div class="row g-4">
        <!-- Editor Canvas -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: var(--radius-lg); background: var(--card-bg); border: 1px solid var(--card-border);">
                
                <h4 class="fw-bold text-dark mb-4 pb-2 border-bottom" style="border-color: #f1f2f6 !important;">
                    <i class="fas fa-feather-alt text-muted me-2"></i>{{ isset($article) ? 'Edit Kajian Anda' : 'Mulai Tulis Kajian Baru' }}
                </h4>

                <form action="{{ isset($article) ? route('penulis.artikel.update', $article->id) : route('penulis.artikel.store') }}" 
                      method="POST" enctype="multipart/form-data" id="articleForm">
                    @csrf
                    
                    <!-- Judul Artikel -->
                    <div class="mb-4">
                        <label for="title" class="form-label small fw-bold text-dark mb-2">Judul Kajian</label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               id="title" name="title" 
                               placeholder="Contoh: Pentingnya Niat Ikhlas Dalam Belajar Ilmu Agama"
                               value="{{ old('title', isset($article) ? $article->title : '') }}" 
                               style="border-radius: var(--radius-md); border: 1.5px solid var(--border-color); background: var(--input-bg); font-weight: 600; font-size: 16px; padding: 12px 16px;"
                               required>
                        @error('title')
                            <div class="invalid-feedback small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label for="kategori" class="form-label small fw-bold text-dark mb-2">Kategori Kajian</label>
                            <select class="form-select @error('kategori') is-invalid @enderror" 
                                    id="kategori" name="kategori" 
                                    style="border-radius: var(--radius-md); border: 1.5px solid var(--border-color); background: var(--input-bg); padding: 12px 16px;"
                                    required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                @php
                                    $dbCategories = [];
                                    try {
                                        $dbCategories = \App\Models\CategoryKatalog::where('is_active', true)
                                            ->orderBy('sort_order')
                                            ->orderBy('name')
                                            ->pluck('name')
                                            ->toArray();
                                    } catch (\Exception $e) {
                                        $dbCategories = [];
                                    }
                                    
                                    // Fallback database categories if table is empty or query fails
                                    if (empty($dbCategories)) {
                                        $dbCategories = ['Aqidah', 'Tauhid', 'Fiqih', 'Hadis', 'Tafsir', 'Tasawuf', 'Sirah Nabawiyah', 'Bahasa Arab'];
                                    }

                                    // Specific article categories to keep and append
                                    $customArticleCategories = ['Adab & Akhlaq', 'Sejarah Islam', 'Manhaj', 'Nasehat Singkat', 'Lainnya'];

                                    // Uniquely merge both sets, maintaining ordering
                                    $allCategories = array_unique(array_merge($dbCategories, $customArticleCategories));
                                @endphp
                                @foreach($allCategories as $kat)
                                    <option value="{{ $kat }}" {{ old('kategori', isset($article) ? $article->kategori : '') === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Thumbnail Cover -->
                        <div class="col-md-6">
                            <label for="thumbnail" class="form-label small fw-bold text-dark mb-2">Gambar Sampul (Opsional)</label>
                            <input type="file" class="form-control @error('thumbnail') is-invalid @enderror" 
                                   id="thumbnail" name="thumbnail" accept="image/*"
                                   style="border-radius: var(--radius-md); border: 1.5px solid var(--border-color); background: var(--input-bg); padding: 10px 16px;">
                            @error('thumbnail')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                            <div class="form-text small" style="font-size: 10px;">Format: JPG, PNG. Maksimal 2MB.</div>
                        </div>
                    </div>

                    <!-- Referenced Kitab Section (Impression booster!) -->
                    <div class="p-3 mb-4 rounded bg-light border" style="border-color: var(--border-color) !important;">
                        <h6 class="fw-bold text-dark mb-2" style="font-size: 13px;">
                            <i class="fas fa-bookmark text-accent me-2"></i> Rujukan Kitab Pendukung (Opsional)
                        </h6>
                        <p class="text-muted small mb-3" style="font-size: 11px;">
                            Hubungkan kajian Anda dengan Kitab di perpustakaan Al-Kutub agar pembaca dapat langsung membuka PDF-nya!
                        </p>
                        <div class="row g-3">
                            <!-- Select Kitab -->
                            <div class="col-md-8">
                                <label for="kitab_id" class="form-label small fw-semibold text-muted mb-1">Pilih Kitab Rujukan</label>
                                <select class="form-select" id="kitab_id" name="kitab_id" 
                                        style="border-radius: var(--radius-sm); border: 1.5px solid var(--border-color); padding: 8px 12px;">
                                    <option value="">-- Tanpa Rujukan Kitab --</option>
                                    @foreach($kitabs as $kit)
                                        <option value="{{ $kit->id_kitab }}" {{ old('kitab_id', isset($article) ? $article->kitab_id : '') == $kit->id_kitab ? 'selected' : '' }}>
                                            {{ $kit->judul }} (Oleh: {{ $kit->penulis }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- Page number -->
                            <div class="col-md-4">
                                <label for="referensi_halaman" class="form-label small fw-semibold text-muted mb-1">Nomor Halaman PDF</label>
                                <input type="number" class="form-control" id="referensi_halaman" name="referensi_halaman" min="1"
                                       placeholder="Contoh: 45"
                                       value="{{ old('referensi_halaman', isset($article) ? $article->referensi_halaman : '') }}"
                                       style="border-radius: var(--radius-sm); border: 1.5px solid var(--border-color); padding: 8px 12px;">
                            </div>
                        </div>
                    </div>

                    <!-- Summernote WYSIWYG Editor Content -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="content" class="form-label small fw-bold text-dark mb-0">Isi Kajian Lengkap</label>
                            <span class="badge bg-light text-primary border" style="font-size: 11px;" id="totalPagesCount">Total: 1 Halaman</span>
                        </div>
                        
                        <!-- Premium Multi-Page Workspace Tab Bar -->
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2 p-2 rounded bg-light border" style="border-color: var(--border-color) !important;">
                            <div class="d-flex align-items-center flex-wrap gap-2" id="pagesTabContainer">
                                <!-- Dynamic JS Tabs -->
                            </div>
                            <button type="button" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 shadow-sm px-3 py-1.5" id="addPageBtn" style="border-radius: 8px; background-color: var(--primary-color); border-color: var(--primary-color); font-size: 12px; font-weight: 600;">
                                <i class="fas fa-plus"></i> Tambah Halaman
                            </button>
                        </div>

                        <textarea id="summernote" name="content" class="form-control" style="border-radius: var(--radius-md); border: 1.5px solid var(--border-color); background: var(--input-bg); min-height: 420px; font-size: 15px; padding: 16px; line-height: 1.7; width: 100%;">{{ old('content', isset($article) ? $article->content : '') }}</textarea>
                        
                        <!-- Page Limit Indicator -->
                        <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                            <span class="small text-muted" id="pageWordCount" style="font-weight: 500; font-size: 12px;">0 kata / batas 1500 kata per halaman</span>
                            <div class="progress" style="width: 200px; height: 6px; border-radius: 3px; background: #e9ecef;">
                                <div class="progress-bar bg-success" id="pageProgress" role="progressbar" style="width: 0%; transition: width 0.2s;"></div>
                            </div>
                        </div>

                        <div class="alert alert-danger py-2.5 px-3 mt-3 small" id="pageLimitWarning" style="display: none; border-radius: 8px; border-left: 4px solid #dc3545;">
                            <i class="fas fa-exclamation-circle me-1"></i> Halaman ini sudah penuh! Silakan klik tombol <strong>"Tambah Halaman"</strong> di atas untuk melanjutkan tulisan Anda di halaman berikutnya.
                        </div>
                        
                        @error('content')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hidden Input for Form Action -->
                    <input type="hidden" name="action" id="formAction" value="draft">

                    <!-- Actions -->
                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top" style="border-color: #f1f2f6 !important;">
                        <a href="{{ route('penulis.dashboard') }}" class="btn btn-light px-4" style="border-radius: var(--radius-md);">
                            Batal
                        </a>
                        <button type="button" id="btnDraftTrigger" class="btn btn-outline px-4 d-inline-flex align-items-center gap-2">
                            <i class="far fa-save"></i> Simpan Draf
                        </button>
                        <button type="button" id="btnSubmitTrigger" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2">
                            <i class="fas fa-paper-plane"></i> Kirim ke Admin
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Guidelines / Advice Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: var(--radius-lg); background: var(--card-bg); border: 1px solid var(--card-border);">
                <h5 class="fw-bold text-dark mb-3"><i class="fas fa-shield-alt text-success me-2"></i> Pedoman Penulisan</h5>
                <ul class="list-unstyled mb-0 text-muted small" style="line-height: 1.7;">
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="fas fa-circle-check text-success mt-1" style="font-size: 11px;"></i>
                        <span><strong>Validitas Rujukan:</strong> Selalu gunakan kutipan bersumber shahih dari Al-Qur'an, Hadits shahih, dan penjelasan ulama terpercaya.</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="fas fa-circle-check text-success mt-1" style="font-size: 11px;"></i>
                        <span><strong>Kaitkan dengan Kitab:</strong> Manfaatkan fitur dropdown Kitab Pendukung untuk mempermudah pembaca mengakses kitab aslinya.</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="fas fa-circle-check text-success mt-1" style="font-size: 11px;"></i>
                        <span><strong>Adab Menulis:</strong> Hindari perdebatan, polemik politik, fitnah, dan penyampaian kasar. Jaga akhlaq islami dalam mengedukasi umat.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i class="fas fa-circle-check text-success mt-1" style="font-size: 11px;"></i>
                        <span><strong>Koreksi Tulisan:</strong> Periksa kembali tulisan Anda sebelum menekan tombol "Kirim ke Admin" untuk menghindari salah ketik (typo).</span>
                    </li>
                </ul>
            </div>

            <!-- Rejection Notice helper if applicable -->
            @if(isset($article) && $article->status === 'rejected' && $article->reject_reason)
                <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: var(--radius-lg); background: linear-gradient(135deg, rgb(198, 40, 40) 0%, rgb(150, 20, 20) 100%);">
                    <h5 class="fw-bold mb-2"><i class="fas fa-exclamation-triangle me-2"></i> Alasan Revisi Admin</h5>
                    <p class="small mb-0 opacity-90" style="line-height: 1.6;">
                        "{{ $article->reject_reason }}"
                    </p>
                    <p class="small mt-3 mb-0 text-white-50" style="font-size: 10px;">
                        Silakan perbaiki kajian Anda sesuai masukan di atas, lalu tekan kembali tombol "Kirim ke Admin" untuk ditinjau ulang.
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Summernote Lite JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    // Set Action to Draft or Submit
    function setAction(actionValue) {
        document.getElementById('formAction').value = actionValue;
    }

    // Paginated Writer System
    let pages = [];
    let activePageIndex = 0;
    const MAX_WORDS = 1500; // Dynamic standard limit for a book page content

    // Parse existing page content or fallback
    @if(isset($article) && !empty($article->content))
        pages = {!! json_encode(explode('<!-- pagebreak -->', $article->content)) !!};
    @else
        pages = [{!! json_encode(old('content', '')) !!}];
    @endif

    // Sanitize pages array
    if (!pages || pages.length === 0 || (pages.length === 1 && !pages[0])) {
        pages = [''];
    }

    // Wait until jQuery (loaded in TemplateUser footer) is fully ready
    window.addEventListener('load', function() {
        if (typeof $ !== 'undefined') {
            // Initialize Summernote Lite
            $('#summernote').summernote({
                placeholder: 'Tulis kajian ilmiah lengkap Anda di sini... (Mulailah dengan basmalah atau salam hangat)',
                tabsize: 2,
                height: 450, // Large beautiful writing sheet
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                styleTags: [
                    'p', 'blockquote', 'pre', 'h3', 'h4', 'h5'
                ],
                callbacks: {
                    onChange: function(contents, $editable) {
                        updateWordCount();
                    }
                }
            });

            // Set initial content for first page
            $('#summernote').summernote('code', pages[activePageIndex] || '');
            
            // Build Workspace page-tabs
            renderPageTabs();
            updateWordCount();

            // Add Page Event
            document.getElementById('addPageBtn').addEventListener('click', function() {
                addPage();
            });

            // Trigger Draft Modal
            $('#btnDraftTrigger').on('click', function(e) {
                pages[activePageIndex] = $('#summernote').summernote('code');

                if (!$('#articleForm')[0].checkValidity()) {
                    $('#articleForm')[0].reportValidity();
                    return;
                }

                Swal.fire({
                    title: 'Simpan Draf Kajian?',
                    text: 'Tulisan Anda akan disimpan secara aman dan dapat diedit atau dilengkapi kembali nanti.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Simpan Draf',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        setAction('draft');
                        const stitchedContent = pages.join('<!-- pagebreak -->');
                        document.getElementById('summernote').value = stitchedContent;
                        $('#articleForm')[0].submit();
                    }
                });
            });

            // Trigger Submit Modal
            $('#btnSubmitTrigger').on('click', function(e) {
                pages[activePageIndex] = $('#summernote').summernote('code');

                if (!$('#articleForm')[0].checkValidity()) {
                    $('#articleForm')[0].reportValidity();
                    return;
                }

                let hasContent = false;
                for (let i = 0; i < pages.length; i++) {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = pages[i];
                    const cleanText = (tempDiv.textContent || tempDiv.innerText || '')
                        .replace(/\u00a0/g, ' ')
                        .replace(/\s+/g, ' ')
                        .trim();
                    if (cleanText !== '') {
                        hasContent = true;
                        break;
                    }
                }

                if (!hasContent) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Konten Kosong',
                        text: 'Konten artikel/kajian wajib diisi!',
                        confirmButtonColor: 'var(--primary-color)'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Kirim Kajian ke Admin?',
                    text: 'Kajian Anda akan dikirimkan kepada tim Administrator Al-Kutub untuk melalui proses penelaahan ilmiah (moderasi) sebelum dipublikasikan.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Kirim Sekarang',
                    confirmButtonColor: '#198754',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        setAction('submit');
                        const stitchedContent = pages.join('<!-- pagebreak -->');
                        document.getElementById('summernote').value = stitchedContent;
                        $('#articleForm')[0].submit();
                    }
                });
            });



        } else {
            // Fallback validation for raw textarea if jQuery is down
            $('#articleForm').on('submit', function(e) {
                if (document.getElementById('summernote').value.trim() === '') {
                    alert('Konten artikel/kajian wajib diisi!');
                    e.preventDefault();
                }
            });
        }
    });

    // Render Dynamic Page Selection Buttons
    function renderPageTabs() {
        const container = document.getElementById('pagesTabContainer');
        if (!container) return;
        container.innerHTML = '';

        document.getElementById('totalPagesCount').innerText = `Total: ${pages.length} Halaman`;

        pages.forEach((pageContent, index) => {
            const tab = document.createElement('button');
            tab.type = 'button';
            tab.className = `btn btn-sm d-inline-flex align-items-center gap-1 shadow-sm transition-all`;
            tab.style.borderRadius = '8px';
            tab.style.fontWeight = '600';
            tab.style.padding = '6px 14px';
            tab.style.fontSize = '12px';
            
            if (index === activePageIndex) {
                tab.style.background = 'var(--primary-color)';
                tab.style.borderColor = 'var(--primary-color)';
                tab.style.color = 'white';
            } else {
                tab.style.background = '#eef1f6';
                tab.style.borderColor = '#eef1f6';
                tab.style.color = 'var(--primary-dark)';
            }
            
            const fileIcon = document.createElement('i');
            fileIcon.className = 'fas fa-file-alt';
            tab.appendChild(fileIcon);

            const labelText = document.createTextNode(` Hal ${index + 1}`);
            tab.appendChild(labelText);

            // Deletion icon for page index > 0
            if (pages.length > 1) {
                const delIcon = document.createElement('i');
                delIcon.className = 'fas fa-times ms-2 text-danger-hover';
                delIcon.style.fontSize = '10px';
                delIcon.style.opacity = '0.7';
                delIcon.style.cursor = 'pointer';
                if (index === activePageIndex) {
                    delIcon.style.color = 'rgba(255,255,255,0.8)';
                } else {
                    delIcon.style.color = '#dc3545';
                }
                delIcon.title = 'Hapus Halaman';
                
                delIcon.addEventListener('click', function(e) {
                    e.stopPropagation();
                    deletePage(index);
                });
                tab.appendChild(delIcon);
            }

            tab.addEventListener('click', function() {
                switchPage(index);
            });

            container.appendChild(tab);
        });
    }

    // Switch between pages smoothly
    function switchPage(targetIndex) {
        if (targetIndex === activePageIndex) return;

        // Save current editor code
        pages[activePageIndex] = $('#summernote').summernote('code');

        // Transition index
        activePageIndex = targetIndex;

        // Load new code
        $('#summernote').summernote('code', pages[activePageIndex] || '');

        // Rerender workspace
        renderPageTabs();
        updateWordCount();
    }

    // Add new blank page to end
    function addPage() {
        // Save current active page
        pages[activePageIndex] = $('#summernote').summernote('code');

        // Push new page
        pages.push('');

        // Switch to the newly created page
        activePageIndex = pages.length - 1;

        // Clear editor
        $('#summernote').summernote('code', '');

        // Rerender
        renderPageTabs();
        updateWordCount();

        // Toast feedback
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Halaman ${activePageIndex + 1} ditambahkan!`,
                showConfirmButton: false,
                timer: 2000
            });
        }
    }

    // Delete a specific page
    function deletePage(index) {
        if (pages.length <= 1) return;

        if (confirm(`Apakah Anda yakin ingin menghapus Halaman ${index + 1}? Isi halaman ini akan dihapus permanen.`)) {
            // Save active content if not deleting current page
            if (activePageIndex !== index) {
                pages[activePageIndex] = $('#summernote').summernote('code');
            }

            // Remove page
            pages.splice(index, 1);

            // Shift active index
            if (activePageIndex >= pages.length) {
                activePageIndex = pages.length - 1;
            } else if (activePageIndex === index) {
                // If deleting active, falls back automatically
            }

            // Load contents of current active
            $('#summernote').summernote('code', pages[activePageIndex] || '');

            renderPageTabs();
            updateWordCount();
        }
    }

    // Live word-limit auditor & progress reporter
    function updateWordCount() {
        const html = $('#summernote').summernote('code');
        
        // Count words accurately via native text nodes decoding
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = html;
        const cleanText = (tempDiv.textContent || tempDiv.innerText || '')
            .replace(/\u00a0/g, ' ') // Decodes all non-breaking spaces
            .replace(/\s+/g, ' ')    // Normalize whitespace
            .trim();
        const wordCount = cleanText === '' ? 0 : cleanText.split(/\s+/).length;

        const countSpan = document.getElementById('pageWordCount');
        const progressBar = document.getElementById('pageProgress');
        const warningBox = document.getElementById('pageLimitWarning');

        if (!countSpan || !progressBar || !warningBox) return;

        countSpan.innerText = `${wordCount} kata / batas ${MAX_WORDS} kata per halaman`;

        let percentage = (wordCount / MAX_WORDS) * 100;
        if (percentage > 100) percentage = 100;
        progressBar.style.width = `${percentage}%`;

        if (wordCount >= MAX_WORDS) {
            progressBar.className = 'progress-bar bg-danger';
            warningBox.style.display = 'block';
            warningBox.className = 'alert alert-danger py-2.5 px-3 mt-3 small';
            warningBox.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i> Halaman ini sudah penuh! Silakan klik tombol <strong>"Tambah Halaman"</strong> di atas untuk melanjutkan tulisan Anda di halaman berikutnya.`;
        } else if (wordCount >= MAX_WORDS * 0.8) {
            progressBar.className = 'progress-bar bg-warning';
            warningBox.style.display = 'block';
            warningBox.className = 'alert alert-warning py-2.5 px-3 mt-3 small';
            warningBox.style.borderLeft = '4px solid #ffc107';
            warningBox.innerHTML = `<i class="fas fa-exclamation-triangle me-1"></i> Halaman ini hampir penuh (${wordCount} kata). Kami menyarankan untuk membuat halaman baru agar tulisan tetap rapi!`;
        } else {
            progressBar.className = 'progress-bar bg-success';
            warningBox.style.display = 'none';
        }
    }
</script>
@endsection
