@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark">Tambah Kitab Baru</h3>
            <p class="text-subtitle text-muted mb-0">Lengkapi detail informasi untuk publikasi kitab baru.</p>
        </div>
        <div>
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.kitab.index') }}">Kitab</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section">
    <form id="kitabForm" enctype="multipart/form-data" class="animate-form">
        @csrf
        
        <div class="card border-0 shadow-sm animate-fade-in">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold m-0 text-dark"><i class="bi bi-journal-plus me-2 text-primary"></i>Formulir Tambah Kitab</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    {{-- LEFT COLUMN: Media Uploads --}}
                    <div class="col-lg-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h6 class="fw-bold text-dark mb-3 small text-uppercase">Media Pustaka</h6>
                            
                            {{-- Cover Upload --}}
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">SAMPUL KITAB</label>
                                <div class="filepond-wrapper">
                                    <input type="file" name="cover" class="tambah-kitab-cover" accept="image/jpeg, image/png, image/jpg" required>
                                </div>
                                <p class="text-muted text-center small mt-2 fst-italic">
                                    Format: JPG/PNG, Rasio potret disarankan.
                                </p>
                            </div>

                            <hr class="border-secondary opacity-10">

                            {{-- PDF URL --}}
                            <div class="mb-2">
                                <label class="form-label text-muted small fw-bold">LINK FILE PDF (URL)</label>
                                <div class="input-wrapper position-relative">
                                    <input type="url" name="file_pdf" class="form-control" placeholder="https://example.com/kitab.pdf" required style="padding-left: 40px;">
                                    <i class="bi bi-link-45deg position-absolute text-muted fs-5" style="left: 12px; top: 50%; transform: translateY(-50%);"></i>
                                </div>
                                <p class="text-muted small mt-2">
                                    Masukkan link langsung ke file PDF.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT COLUMN: Metadata --}}
                    <div class="col-lg-8">
                        <div class="ps-lg-3">
                            <h6 class="fw-bold text-dark mb-3 small text-uppercase">Informasi Detail</h6>

                            {{-- Title --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small">JUDUL KITAB</label>
                                <div class="input-wrapper position-relative">
                                    <input type="text" class="form-control form-control-lg" id="judul" name="judul" placeholder="Masukkan judul lengkap..." required minlength="3" maxlength="255" style="padding-left: 48px; font-weight: 600;">
                                    <i class="bi bi-book position-absolute text-muted fs-5" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                                </div>
                            </div>

                            {{-- Author & Language --}}
                            <div class="row g-3 mb-4">
                                <div class="col-md-7">
                                    <label class="form-label fw-bold text-muted small">PENULIS / PENGARANG</label>
                                    <div class="input-wrapper position-relative">
                                        <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Nama penulis..." required minlength="3" maxlength="255" style="padding-left: 45px;">
                                        <i class="bi bi-person position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-bold text-muted small">BAHASA</label>
                                    <div class="input-wrapper position-relative">
                                        <select class="form-select" id="bahasa" name="bahasa" required style="padding-left: 45px;">
                                            <option value="" disabled selected>Pilih Bahasa</option>
                                            <option value="indonesia">Bahasa Indonesia</option>
                                            <option value="arab">Bahasa Arab</option>
                                            <option value="inggris">Bahasa Inggris</option>
                                        </select>
                                        <i class="bi bi-translate position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%); pointer-events: none;"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Category --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted small">KATEGORI</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @php
                                        $categories = $categories ?? \App\Models\CategoryKatalog::getActiveForSelect();
                                    @endphp
                                    @foreach($categories as $key => $val)
                                        <input type="radio" class="btn-check" name="kategori" id="cat-{{ $key }}" value="{{ $key }}" required>
                                        <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-{{ $key }}">{{ $val }}</label>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="mb-2">
                                <label class="form-label fw-bold text-muted small">DESKRIPSI / SINOPSIS</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" placeholder="Tuliskan ringkasan isi kitab..." required minlength="10" maxlength="2000"></textarea>
                                <div class="text-end mt-1">
                                    <small class="text-muted"><span id="charCount">0</span> karakter</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-light py-3 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.kitab.index') }}" class="btn btn-link text-muted text-decoration-none fw-bold small">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm px-5 fw-bold" id="submitBtn">
                        <i class="bi bi-send-fill me-2"></i> <span class="btn-text">Publikasikan</span>
                        <div class="spinner-border spinner-border-sm ms-2" role="status" id="btnLoader" style="display: none;"></div>
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>

<style>
    .focus-within-primary:focus-within {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 0.25rem rgba(68, 161, 148, 0.1) !important;
    }
    .transition-all { transition: all 0.3s ease; }
    
    .animate-card-left { opacity: 0; transform: translateX(-30px); animation: fadeInSide 0.6s ease forwards; }
    .animate-card-right { opacity: 0; transform: translateX(30px); animation: fadeInSide 0.6s ease forwards; animation-delay: 0.2s; }
    @keyframes fadeInSide { to { opacity: 1; transform: translateX(0); } }

    /* FilePond Tweaks */
    .filepond--panel-root { background-color: #f8fafc; }
    .filepond--drop-label { color: #64748b; font-weight: 600; }
    
    /* Custom Radio Buttons for Categories */
    .btn-check:checked + .btn-outline-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter
        const textarea = document.getElementById('deskripsi');
        const countSpan = document.getElementById('charCount');
        textarea.addEventListener('input', () => {
            countSpan.textContent = textarea.value.length;
        });

        // Auto-convert common cloud links to direct links
        const pdfInput = document.querySelector('input[name="file_pdf"]');
        if (pdfInput) {
            pdfInput.addEventListener('blur', function() {
                let url = this.value.trim();
                if (!url) return;

                // Google Drive conversion
                if (url.includes('drive.google.com')) {
                    const match = url.match(/\/d\/(.+?)\/(view|edit|usp=sharing)/) || url.match(/\/d\/(.+)$/);
                    if (match && match[1]) {
                        this.value = `https://drive.google.com/uc?export=download&id=${match[1]}`;
                        Toastify({
                            text: "Link Google Drive diubah ke format direct download otomatis.",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#4fbe87",
                        }).showToast();
                    }
                }
                // Dropbox conversion
                else if (url.includes('dropbox.com')) {
                    if (url.includes('dl=0')) {
                        this.value = url.replace('dl=0', 'raw=1');
                        Toastify({
                            text: "Link Dropbox diubah ke format direct download otomatis.",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#4fbe87",
                        }).showToast();
                    } else if (!url.includes('raw=1')) {
                        this.value = url + (url.includes('?') ? '&raw=1' : '?raw=1');
                        Toastify({
                            text: "Link Dropbox diubah ke format direct download otomatis.",
                            duration: 3000,
                            close: true,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "#4fbe87",
                        }).showToast();
                    }
                }
            });
        }

        // Initialize FilePond untuk form Tambah Kitab (class unik agar tidak konflik dengan filepond.js global)
        FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateSize, FilePondPluginFileValidateType);
        
        const coverInput = document.querySelector('.tambah-kitab-cover');
        if (coverInput) {
            FilePond.create(coverInput, {
                labelIdle: '<i class="bi bi-upload fs-2 d-block mb-2"></i> Upload Sampul',
                imagePreviewHeight: 250,
                stylePanelLayout: 'compact',
                styleLoadIndicatorPosition: 'center bottom',
                styleProgressIndicatorPosition: 'right bottom',
                styleButtonRemoveItemPosition: 'left bottom',
                styleButtonProcessItemPosition: 'right bottom',
                credits: null,
                allowImagePreview: true,
                acceptedFileTypes: ['image/png', 'image/jpg', 'image/jpeg'],
                maxFileSize: '10MB',
                storeAsFile: true,
            });
        }


        // AJAX Submission
        document.getElementById('kitabForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('submitBtn');
            const loader = document.getElementById('btnLoader');
            const text = btn.querySelector('.btn-text');

            // Validate text fields
            const judul = document.querySelector('input[name="judul"]').value.trim();
            const penulis = document.querySelector('input[name="penulis"]').value.trim();
            const deskripsi = document.querySelector('textarea[name="deskripsi"]').value.trim();
            const kategori = document.querySelector('input[name="kategori"]:checked');
            const bahasa = document.querySelector('select[name="bahasa"]').value;
            const pdfInput = document.querySelector('input[name="file_pdf"]');
            const pdfUrl = pdfInput ? pdfInput.value.trim() : '';

            // Get FilePond instance for cover
            const pond = FilePond.find(document.querySelector('.tambah-kitab-cover'));
            const hasCover = pond && pond.getFiles().length > 0;
            
            console.log('Form validation:', {
                judul, penulis, deskripsi, 
                kategori: kategori ? kategori.value : null,
                bahasa,
                hasCover,
                hasPdf: !!pdfUrl
            });
            
            if (!judul || !penulis || !deskripsi || !kategori || !bahasa || !pdfUrl || !hasCover) {
                let missingFields = [];
                if (!judul) missingFields.push('Judul Kitab');
                if (!penulis) missingFields.push('Penulis');
                if (!deskripsi) missingFields.push('Deskripsi');
                if (!kategori) missingFields.push('Kategori');
                if (!bahasa) missingFields.push('Bahasa');
                if (!pdfUrl) missingFields.push('Link PDF');
                if (!hasCover) missingFields.push('Sampul Kitab');

                Swal.fire({
                    icon: 'error',
                    title: 'Data Belum Lengkap',
                    html: `Silakan lengkapi bidang berikut:<br><br><div class="text-start ps-4"><b>${missingFields.join('</b>, <b>')}</b></div>`,
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            btn.disabled = true;
            text.style.opacity = '0.5';
            loader.style.display = 'inline-block';

            const formData = new FormData(this);

            // Debug FormData contents
            console.log('FormData contents:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }

            // Add info for debugging
            console.log('Uploading with link:', {
                pdf_url: pdfUrl,
                hasCover: hasCover
            });

            fetch("{{ route('admin.kitab.store') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(async response => {
                const data = await response.json();
                
                console.log('Server response:', data);
                
                if (!response.ok) {
                    throw data;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Kitab baru telah dipublikasikan dan notifikasi telah dikirim ke pengguna.',
                    confirmButtonColor: '#44A194',
                    customClass: { popup: 'rounded-4 border-0' }
                }).then(() => {
                    window.location.href = "{{ route('admin.kitab.index') }}";
                });
            })
            .catch(error => {
                console.error('Upload error:', error);
                
                btn.disabled = false;
                text.style.opacity = '1';
                loader.style.display = 'none';

                let errorMsg = error.message || 'Terjadi kesalahan sistem.';
                
                if (error.errors) {
                    // Format validation errors
                    const errorMessages = [];
                    Object.keys(error.errors).forEach(key => {
                        const messages = error.errors[key];
                        if (Array.isArray(messages)) {
                            errorMessages.push(...messages);
                        } else {
                            errorMessages.push(messages);
                        }
                    });
                    errorMsg = errorMessages.join('<br>');
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Upload Gagal',
                    html: errorMsg,
                    confirmButtonColor: '#dc3545',
                    customClass: { popup: 'rounded-4 border-0' }
                });
            });
        });
    });
</script>
@endsection
