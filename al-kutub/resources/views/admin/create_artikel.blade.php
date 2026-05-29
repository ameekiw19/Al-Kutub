@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold text-dark">Tulis & Upload Artikel Admin</h3>
            <p class="text-subtitle text-muted mb-0">Terbitkan artikel kajian syar'i baru secara langsung atas nama admin atau ulama rujukan.</p>
        </div>
        <a href="{{ route('admin.review.artikel') }}" class="btn btn-outline-secondary px-3 py-2 d-inline-flex align-items-center gap-2" style="border-radius: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Moderasi
        </a>
    </div>
</div>

<!-- Summernote Lite CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<div class="row">
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; border: 1px solid var(--border-color) !important;">
            <div class="card-body p-4">
                
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center p-3 mb-4 text-danger" style="background: rgba(220, 53, 69, 0.1); border-radius: 8px;">
                        <i class="fas fa-exclamation-circle fa-lg me-3"></i>
                        <div>
                            <ul class="mb-0 small fw-bold">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.artikel.store') }}" method="POST" id="adminArticleForm" enctype="multipart/form-data">
                    @csrf

                    <!-- Title input -->
                    <div class="mb-4">
                        <label for="title" class="form-label small fw-bold text-dark mb-2">Judul Kajian / Artikel</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                               placeholder="Contoh: Pentingnya Memahami Akidah Yang Shahih Menurut Salafus Shalih"
                               value="{{ old('title') }}" required
                               style="border-radius: 8px; border: 1.5px solid var(--border-color); padding: 10px 14px; font-size: 14px;">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <!-- Category select -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="kategori" class="form-label small fw-bold text-dark mb-2">Kategori Kajian</label>
                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required
                                    style="border-radius: 8px; border: 1.5px solid var(--border-color); padding: 10px 14px; font-size: 14px;">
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
                                    <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>
                                        {{ $kat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Custom Author ("Dari Siapa") -->
                        <div class="col-md-6">
                            <label for="custom_author" class="form-label small fw-bold text-dark mb-2">Penulis Asli / Rujukan (Dari siapa)</label>
                            <input type="text" class="form-control @error('custom_author') is-invalid @enderror" id="custom_author" name="custom_author"
                                   placeholder="Contoh: Ustadz Yazid bin Abdul Qadir Jawas (Opsional)"
                                   value="{{ old('custom_author') }}"
                                   style="border-radius: 8px; border: 1.5px solid var(--border-color); padding: 10px 14px; font-size: 14px;">
                            <div class="form-text small text-muted">Isi kolom ini jika artikel bersumber dari karya ulama/ustadz tertentu agar nama beliau tertulis sebagai penulis utama.</div>
                            @error('custom_author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Referenced Book Integration -->
                    <div class="mb-4 p-4 rounded-3" style="background: rgba(248, 245, 239, 0.5); border: 1px solid var(--border-color);">
                        <h6 class="fw-bold text-dark mb-3"><i class="fas fa-book-open text-success me-2"></i> Rujukan Kitab Utama (Opsional)</h6>
                        <p class="small text-muted mb-3">Hubungkan artikel kajian Anda secara langsung dengan pustaka PDF kitab di perpustakaan Al-Kutub agar pembaca dapat mengakses kitab aslinya dalam satu klik.</p>
                        
                        <div class="row">
                            <!-- Select Book -->
                            <div class="col-md-8 mb-3 mb-md-0">
                                <label for="kitab_id" class="form-label small fw-semibold text-muted mb-1">Pilih Kitab Rujukan</label>
                                <select class="form-select" id="kitab_id" name="kitab_id"
                                        style="border-radius: 8px; border: 1.5px solid var(--border-color); padding: 10px; font-size: 13.5px;"
                                        onchange="autoFillPenulis()">
                                    <option value="" data-penulis="" selected>-- Tanpa Rujukan Kitab --</option>
                                    @foreach($kitabs as $kitab)
                                        <option value="{{ $kitab->id_kitab }}" data-penulis="{{ $kitab->penulis }}" {{ old('kitab_id') == $kitab->id_kitab ? 'selected' : '' }}>
                                            {{ $kitab->judul }} (Oleh: {{ $kitab->penulis }})
                                        </option>
                                    @endforeach
                                </select>
                                
                                <!-- Auto-fill Script -->
                                <script>
                                    function autoFillPenulis() {
                                        var select = document.getElementById('kitab_id');
                                        var selectedOption = select.options[select.selectedIndex];
                                        var penulis = selectedOption.getAttribute('data-penulis');
                                        var customAuthorInput = document.getElementById('custom_author');
                                        
                                        // Only auto-fill if the user hasn't manually typed something else, 
                                        // or if we are selecting a valid author.
                                        if (penulis) {
                                            customAuthorInput.value = penulis;
                                            // Optional: highlight the input briefly to show it was auto-filled
                                            customAuthorInput.style.backgroundColor = '#e8f5e9';
                                            setTimeout(() => { customAuthorInput.style.backgroundColor = ''; }, 800);
                                        }
                                    }
                                </script>
                            </div>
                            <!-- Page number -->
                            <div class="col-md-4">
                                <label for="referensi_halaman" class="form-label small fw-semibold text-muted mb-1">Nomor Halaman PDF</label>
                                <input type="number" class="form-control" id="referensi_halaman" name="referensi_halaman" min="1"
                                       placeholder="Contoh: 45"
                                       value="{{ old('referensi_halaman') }}"
                                       style="border-radius: 8px; border: 1.5px solid var(--border-color); padding: 10px; font-size: 13.5px;">
                            </div>
                        </div>
                    </div>

                    <!-- Thumbnail cover -->
                    <div class="mb-4">
                        <label for="thumbnail" class="form-label small fw-bold text-dark mb-2">Gambar Sampul Kajian (Opsional)</label>
                        <input class="form-control @error('thumbnail') is-invalid @enderror" type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               style="border-radius: 8px; border: 1.5px solid var(--border-color); font-size: 13.5px; padding: 10px;">
                        <div class="form-text small text-muted">Format: JPG, PNG, WEBP. Maksimal 2MB. Jika dikosongkan, aplikasi akan memberikan warna gradien default yang menawan.</div>
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Rich Content Area (Large by default) -->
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

                        <textarea id="summernote" name="content" class="form-control" 
                                  style="border-radius: 8px; border: 1.5px solid var(--border-color); min-height: 420px; font-size: 15px; padding: 16px; line-height: 1.7; width: 100%;">{{ old('content') }}</textarea>
                        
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

                    <!-- Submit action -->
                    <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top" style="border-color: #e9ecef !important;">
                        <a href="{{ route('admin.review.artikel') }}" class="btn btn-light px-4" style="border-radius: 8px;">
                            Batal
                        </a>
                        <button type="button" id="btnPublishTrigger" class="btn btn-primary px-4 d-inline-flex align-items-center gap-2" style="border-radius: 8px; box-shadow: 0 4px 12px rgba(27, 94, 59, 0.15);">
                            <i class="fas fa-upload"></i> Publikasikan Sekarang
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Instructions / Formatting Guide -->
    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px solid var(--border-color) !important;">
            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i> Pedoman Admin</h5>
            <ul class="list-unstyled mb-0 text-muted small" style="line-height: 1.75;">
                <li class="mb-3 d-flex align-items-start gap-2">
                    <i class="fas fa-check-circle text-success mt-1" style="font-size: 11px;"></i>
                    <span><strong>Publikasi Instan:</strong> Artikel yang diunggah oleh Administrator akan **langsung diterbitkan secara publik** tanpa perlu melalui antrean moderasi.</span>
                </li>
                <li class="mb-3 d-flex align-items-start gap-2">
                    <i class="fas fa-check-circle text-success mt-1" style="font-size: 11px;"></i>
                    <span><strong>Identitas Fleksibel:</strong> Melalui kolom "Penulis Rujukan", Anda bisa menerbitkan kutipan fatwa atau buku karya syaikh/ulama manhaj salaf, mempermudah pengisian literatur berkualitas.</span>
                </li>
                <li class="mb-3 d-flex align-items-start gap-2">
                    <i class="fas fa-check-circle text-success mt-1" style="font-size: 11px;"></i>
                    <span><strong>Rujukan Buku Terpadu:</strong> Hubungkan dengan PDF kitab agar pembaca web maupun android bisa langsung membandingkan tulisan Anda dengan teks halaman aslinya.</span>
                </li>
            </ul>
        </div>
        
        <div class="card border-0 shadow-sm p-4" style="border-radius: 12px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%); color: white;">
            <h5 class="fw-bold mb-2 text-white"><i class="fas fa-feather-alt me-2"></i> Adab Menulis Dakwah</h5>
            <p class="small mb-0 opacity-90" style="line-height: 1.6;">
                "Katakanlah: 'Inilah jalan (agama)ku, aku dan orang-orang yang mengikutiku mengajak (kamu) kepada Allah dengan hujjah yang nyata, Maha Suci Allah, dan aku tiada termasuk orang-orang yang musyrik'." <br>
                <strong>(QS. Yusuf: 108)</strong>
            </p>
        </div>
    </div>
</div>

<!-- Summernote Lite JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    // Paginated Writer System
    let pages = [];
    let activePageIndex = 0;
    const MAX_WORDS = 1500; // Dynamic standard limit for a book page content

    // Parse existing page content or fallback
    pages = [{!! json_encode(old('content', '')) !!}];

    // Sanitize pages array
    if (!pages || pages.length === 0 || (pages.length === 1 && !pages[0])) {
        pages = [''];
    }

    // Wait until jQuery (loaded in layout footer) is fully loaded
    window.addEventListener('load', function() {
        if (typeof $ !== 'undefined') {
            // Initialize Summernote
            $('#summernote').summernote({
                placeholder: 'Tulis isi kajian ilmiah lengkap Anda di sini... (Gunakan tombol toolbar untuk memformat kutipan arab atau hadits)',
                tabsize: 2,
                height: 450,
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

            // Set initial content
            $('#summernote').summernote('code', pages[activePageIndex] || '');
            
            // Build Workspace page-tabs
            renderPageTabs();
            updateWordCount();

            // Add Page Event
            document.getElementById('addPageBtn').addEventListener('click', function() {
                addPage();
            });

            // Trigger Publish Modal
            $('#btnPublishTrigger').on('click', function(e) {
                pages[activePageIndex] = $('#summernote').summernote('code');

                if (!$('#adminArticleForm')[0].checkValidity()) {
                    $('#adminArticleForm')[0].reportValidity();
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
                        text: 'Isi kajian lengkap wajib diisi!',
                        confirmButtonColor: 'var(--primary-color)'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Terbitkan Kajian?',
                    text: 'Kajian ini akan segera ditambahkan ke database publik dan dapat dibaca oleh seluruh umat melalui aplikasi mobile Al-Kutub.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Terbitkan',
                    confirmButtonColor: '#198754',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        const stitchedContent = pages.join('<!-- pagebreak -->');
                        document.getElementById('summernote').value = stitchedContent;
                        $('#adminArticleForm')[0].submit();
                    }
                });
            });



        } else {
            // Fallback validation for raw textarea
            $('#adminArticleForm').on('submit', function(e) {
                if (document.getElementById('summernote').value.trim() === '') {
                    alert('Isi kajian lengkap wajib diisi!');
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
