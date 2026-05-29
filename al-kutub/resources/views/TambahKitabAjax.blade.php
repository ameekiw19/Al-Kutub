<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kitab - Real-Time AJAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .upload-area.dragover {
            border-color: #0d6efd;
            background-color: #e7f3ff;
        }
        .file-preview {
            margin-top: 1rem;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .progress-container {
            display: none;
            margin-top: 1rem;
        }
        .real-time-status {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            max-width: 350px;
        }
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }
        .status-indicator.success {
            background-color: #28a745;
        }
        .status-indicator.error {
            background-color: #dc3545;
        }
        .status-indicator.processing {
            background-color: #ffc107;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        .form-floating label {
            color: #6c757d;
        }
        .btn-submit {
            position: relative;
            overflow: hidden;
        }
        .btn-submit.loading {
            pointer-events: none;
            opacity: 0.7;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">
                        <i class="bi bi-book-plus me-2"></i>
                        Tambah Kitab Baru
                    </h2>
                    <button class="btn btn-outline-primary" onclick="loadStats()">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Refresh Stats
                    </button>
                </div>

                <!-- Real-time Stats -->
                <div id="statsContainer" class="stats-card">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h3 id="totalKitabs" class="mb-1">-</h3>
                            <small>Total Kitab</small>
                        </div>
                        <div class="col-md-3">
                            <h3 id="totalNotifications" class="mb-1">-</h3>
                            <small>Total Notifikasi</small>
                        </div>
                        <div class="col-md-3">
                            <h3 id="recentUploads" class="mb-1">-</h3>
                            <small>Upload Hari Ini</small>
                        </div>
                        <div class="col-md-3">
                            <h3 id="systemStatus" class="mb-1">
                                <span class="status-indicator success"></span>
                                Online
                            </h3>
                            <small>Status Sistem</small>
                        </div>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form id="kitabForm" enctype="multipart/form-data">
                            <div class="row">
                                <!-- Left Column: Files -->
                                <div class="col-lg-4">
                                    <h6 class="fw-bold text-dark mb-3 small text-uppercase">Upload Files</h6>
                                    
                                    <!-- PDF Upload -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small">FILE PDF</label>
                                        <div class="upload-area" id="pdfUploadArea">
                                            <i class="bi bi-file-earmark-pdf fs-1 text-danger mb-2"></i>
                                            <p class="mb-1">Drag & drop PDF file atau klik untuk browse</p>
                                            <small class="text-muted">Maksimal 20MB</small>
                                            <input type="file" name="file_pdf" id="file_pdf" class="d-none" accept="application/pdf" required>
                                        </div>
                                        <div id="pdfPreview" class="file-preview" style="display: none;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                                    <span id="pdfFileName"></span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile('pdf')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Cover Upload -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small">COVER IMAGE</label>
                                        <div class="upload-area" id="coverUploadArea">
                                            <i class="bi bi-image fs-1 text-primary mb-2"></i>
                                            <p class="mb-1">Drag & drop cover image atau klik untuk browse</p>
                                            <small class="text-muted">JPG/PNG, Maksimal 10MB</small>
                                            <input type="file" name="cover" id="cover" class="d-none" accept="image/*" required>
                                        </div>
                                        <div id="coverPreview" class="file-preview" style="display: none;">
                                            <div class="text-center mb-3">
                                                <img id="coverThumbnail" src="" alt="Cover Preview" class="img-thumbnail shadow-sm" style="max-height: 180px; object-fit: contain;">
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-truncate me-2">
                                                    <i class="bi bi-image text-primary me-2"></i>
                                                    <span id="coverFileName" class="small fw-semibold"></span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile('cover')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column: Metadata -->
                                <div class="col-lg-8">
                                    <h6 class="fw-bold text-dark mb-3 small text-uppercase">Informasi Detail</h6>

                                    <!-- Title -->
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Judul kitab" required>
                                        <label for="judul">Judul Kitab</label>
                                    </div>

                                    <!-- Author & Language -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-7">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Penulis" required>
                                                <label for="penulis">Penulis / Pengarang</label>
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-floating">
                                                <select class="form-select" id="bahasa" name="bahasa" required>
                                                    <option value="">Pilih Bahasa</option>
                                                    <option value="indonesia">Bahasa Indonesia</option>
                                                    <option value="arab">Bahasa Arab</option>
                                                    <option value="inggris">Bahasa Inggris</option>
                                                </select>
                                                <label for="bahasa">Bahasa</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Category -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small">KATEGORI</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <input type="radio" class="btn-check" name="kategori" id="cat-aqidah" value="aqidah" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-aqidah">Aqidah</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-tauhid" value="tauhid" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-tauhid">Tauhid</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-fiqih" value="fiqih" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-fiqih">Fiqih</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-hadis" value="hadis" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-hadis">Hadis</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-tafsir" value="tafsir" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-tafsir">Tafsir</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-tasawuf" value="tasawuf" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-tasawuf">Tasawuf</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-sirah" value="sirah" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-sirah">Sirah Nabawiyah</label>
                                            
                                            <input type="radio" class="btn-check" name="kategori" id="cat-bahasa" value="bahasa-arab" required>
                                            <label class="btn btn-outline-primary rounded-pill px-3 py-1 small fw-bold" for="cat-bahasa">Bahasa Arab</label>
                                        </div>
                                    </div>

                                    <!-- Description -->
                                    <div class="form-floating mb-4">
                                        <textarea class="form-control" id="deskripsi" name="deskripsi" placeholder="Deskripsi kitab" style="height: 120px" required></textarea>
                                        <label for="deskripsi">Deskripsi Kitab</label>
                                    </div>

                                    <!-- Progress Bar Container -->
                                    <div class="progress-container mb-4" id="uploadProgressContainer" style="display: none;">
                                        <div class="d-flex justify-content-between align-items-center mb-1 small fw-bold text-muted">
                                            <span><i class="bi bi-cloud-upload-fill text-primary me-1"></i>Mengunggah Kitab...</span>
                                            <span id="uploadPercentage">0%</span>
                                        </div>
                                        <div class="progress" style="height: 12px; border-radius: 6px;">
                                            <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1 small">
                                            <span id="uploadBytesSpeed" class="text-muted">Menyiapkan berkas...</span>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg btn-submit" id="submitBtn">
                                            <span class="btn-text">
                                                <i class="bi bi-cloud-upload me-2"></i>
                                                Simpan Kitab
                                            </span>
                                            <span class="btn-loading" style="display: none;">
                                                <span class="spinner-border spinner-border-sm me-2"></span>
                                                Sedang menyimpan...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-time Status Notifications -->
    <div id="statusContainer" class="real-time-status"></div>

    
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Global variables
        let statsInterval;
        let isSubmitting = false;

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeUploadAreas();
            initializeForm();
            loadStats();
            startRealTimeUpdates();
        });

        // Initialize upload areas with drag & drop
        function initializeUploadAreas() {
            // PDF Upload Area
            const pdfArea = document.getElementById('pdfUploadArea');
            const pdfInput = document.getElementById('file_pdf');
            
            pdfArea.addEventListener('click', () => pdfInput.click());
            pdfArea.addEventListener('dragover', handleDragOver);
            pdfArea.addEventListener('dragleave', handleDragLeave);
            pdfArea.addEventListener('drop', (e) => handleDrop(e, 'pdf'));
            pdfInput.addEventListener('change', (e) => handleFileSelect(e, 'pdf'));

            // Cover Upload Area
            const coverArea = document.getElementById('coverUploadArea');
            const coverInput = document.getElementById('cover');
            
            coverArea.addEventListener('click', () => coverInput.click());
            coverArea.addEventListener('dragover', handleDragOver);
            coverArea.addEventListener('dragleave', handleDragLeave);
            coverArea.addEventListener('drop', (e) => handleDrop(e, 'cover'));
            coverInput.addEventListener('change', (e) => handleFileSelect(e, 'cover'));
        }

        // Drag & drop handlers
        function handleDragOver(e) {
            e.preventDefault();
            e.currentTarget.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('dragover');
        }

        function handleDrop(e, type) {
            e.preventDefault();
            e.currentTarget.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const input = document.getElementById(type === 'pdf' ? 'file_pdf' : 'cover');
                input.files = files;
                handleFileSelect({ target: input }, type);
            }
        }

        // File selection handler
        function handleFileSelect(e, type) {
            const file = e.target.files[0];
            if (!file) return;

            const preview = document.getElementById(type + 'Preview');
            const fileName = document.getElementById(type + 'FileName');
            const uploadArea = document.getElementById(type + 'UploadArea');

            // Validate file
            if (type === 'pdf' && file.type !== 'application/pdf') {
                showStatus('error', 'File harus berformat PDF');
                return;
            }

            if (type === 'cover' && !file.type.startsWith('image/')) {
                showStatus('error', 'File harus berformat gambar');
                return;
            }

            // Validate size
            const maxPdfSize = 20 * 1024 * 1024; // 20MB
            const maxCoverSize = 10 * 1024 * 1024; // 10MB

            if (type === 'pdf' && file.size > maxPdfSize) {
                showStatus('error', `Ukuran PDF melebihi batas maksimal 20MB (Ukuran file: ${formatFileSize(file.size)})`);
                e.target.value = '';
                return;
            }

            if (type === 'cover' && file.size > maxCoverSize) {
                showStatus('error', `Ukuran cover image melebihi batas maksimal 10MB (Ukuran file: ${formatFileSize(file.size)})`);
                e.target.value = '';
                return;
            }

            // Show preview
            fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
            preview.style.display = 'block';
            uploadArea.style.display = 'none';

            // Show visual image preview for cover image
            if (type === 'cover') {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const thumbnail = document.getElementById('coverThumbnail');
                    if (thumbnail) thumbnail.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }

            showStatus('success', `File ${file.name} berhasil dipilih`);
        }

        // Remove file
        function removeFile(type) {
            const preview = document.getElementById(type + 'Preview');
            const uploadArea = document.getElementById(type + 'UploadArea');
            const input = document.getElementById(type === 'pdf' ? 'file_pdf' : 'cover');

            input.value = '';
            preview.style.display = 'none';
            uploadArea.style.display = 'block';

            if (type === 'cover') {
                const thumbnail = document.getElementById('coverThumbnail');
                if (thumbnail) thumbnail.src = '';
            }
        }

        // Initialize form
        function initializeForm() {
            const form = document.getElementById('kitabForm');
            form.addEventListener('submit', handleFormSubmit);
        }

        // Handle form submission using XMLHttpRequest for upload progress
        function handleFormSubmit(e) {
            e.preventDefault();
            
            if (isSubmitting) return;
            
            isSubmitting = true;
            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');

            const progressContainer = document.getElementById('uploadProgressContainer');
            const progressBar = document.getElementById('uploadProgressBar');
            const progressPercentage = document.getElementById('uploadPercentage');
            const progressSpeed = document.getElementById('uploadBytesSpeed');

            // Validate form
            if (!validateForm()) {
                isSubmitting = false;
                return;
            }

            // Show loading and progress state
            submitBtn.classList.add('loading');
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';

            progressContainer.style.display = 'block';
            progressBar.style.width = '0%';
            progressBar.setAttribute('aria-valuenow', 0);
            progressPercentage.textContent = '0%';
            progressSpeed.textContent = 'Menyiapkan berkas...';

            showStatus('processing', 'Sedang mengupload kitab...');

            const formData = new FormData(e.target);
            const xhr = new XMLHttpRequest();
            const startTime = Date.now();

            // Track upload progress
            xhr.upload.addEventListener('progress', function(event) {
                if (event.lengthComputable) {
                    const percentComplete = Math.round((event.loaded / event.total) * 100);
                    progressBar.style.width = percentComplete + '%';
                    progressBar.setAttribute('aria-valuenow', percentComplete);
                    progressPercentage.textContent = percentComplete + '%';

                    // Calculate speed and remaining size
                    const elapsed = (Date.now() - startTime) / 1000; // in seconds
                    const speed = event.loaded / elapsed; // bytes/sec
                    const speedText = formatSpeed(speed);
                    
                    const uploadedMB = (event.loaded / (1024 * 1024)).toFixed(1);
                    const totalMB = (event.total / (1024 * 1024)).toFixed(1);
                    
                    progressSpeed.textContent = `${uploadedMB} MB dari ${totalMB} MB (${speedText})`;
                }
            });

            // Handle server response
            xhr.addEventListener('load', function() {
                isSubmitting = false;
                submitBtn.classList.remove('loading');
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                progressContainer.style.display = 'none';

                try {
                    const result = JSON.parse(xhr.responseText);
                    if (xhr.status >= 200 && xhr.status < 300) {
                        if (result.success) {
                            showStatus('success', result.message);
                            showSuccessModal(result);
                            loadStats(); // Refresh stats
                        } else {
                            showStatus('error', result.message || 'Gagal menambahkan kitab');
                            if (result.errors) {
                                showValidationErrors(result.errors);
                            }
                        }
                    } else {
                        showStatus('error', result.message || `Gagal menambahkan kitab (Status: ${xhr.status})`);
                        if (result.errors) {
                            showValidationErrors(result.errors);
                        }
                    }
                } catch (error) {
                    console.error('JSON parse error:', error, xhr.responseText);
                    showStatus('error', 'Terjadi kesalahan pemrosesan server');
                }
            });

            // Handle errors
            xhr.addEventListener('error', function() {
                isSubmitting = false;
                submitBtn.classList.remove('loading');
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                progressContainer.style.display = 'none';
                showStatus('error', 'Koneksi terputus saat mengupload kitab');
            });

            // Send request
            xhr.open('POST', '/api/admin/kitab/store');
            
            // Add CSRF Token header
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            }
            
            xhr.send(formData);
        }

        // Helper function to format transfer speed
        function formatSpeed(bytesPerSecond) {
            if (bytesPerSecond === 0) return '0 B/s';
            const k = 1024;
            const sizes = ['B/s', 'KB/s', 'MB/s'];
            const i = Math.floor(Math.log(bytesPerSecond) / Math.log(k));
            return parseFloat((bytesPerSecond / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        // Validate form
        function validateForm() {
            const form = document.getElementById('kitabForm');
            const formData = new FormData(form);
            
            // Check required fields
            const required = ['judul', 'penulis', 'deskripsi', 'kategori', 'bahasa'];
            for (const field of required) {
                if (!formData.get(field)) {
                    showStatus('error', `Field ${field} harus diisi`);
                    return false;
                }
            }

            // Check files
            if (!formData.get('file_pdf') || !formData.get('cover')) {
                showStatus('error', 'File PDF dan Cover harus diupload');
                return false;
            }

            return true;
        }

        // Show validation errors
        function showValidationErrors(errors) {
            for (const [field, messages] of Object.entries(errors)) {
                for (const message of messages) {
                    showStatus('error', message);
                }
            }
        }

        // Show success modal
        function showSuccessModal(result) {
            Swal.fire({
                icon: 'success',
                title: '<i class="bi bi-check-circle-fill text-success me-2"></i> Kitab Berhasil Ditambahkan!',
                html: `<p class="mb-2">${result.kitab.judul} oleh ${result.kitab.penulis} telah berhasil ditambahkan ke database.</p>`,
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-plus-lg me-1"></i> Tambah Kitab Lagi',
                cancelButtonText: 'Selesai',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm();
                }
            });
        }

        // Reset form
        function resetForm() {
            const form = document.getElementById('kitabForm');
            form.reset();
            
            // Reset file previews
            removeFile('pdf');
            removeFile('cover');
            
            showStatus('success', 'Form telah direset, siap untuk input baru');
        }

        // Load statistics
        async function loadStats() {
            try {
                const response = await fetch('/api/admin/kitab/stats');
                const result = await response.json();
                
                if (result.success) {
                    updateStatsDisplay(result.stats);
                }
            } catch (error) {
                console.error('Stats error:', error);
            }
        }

        // Update stats display
        function updateStatsDisplay(stats) {
            document.getElementById('totalKitabs').textContent = stats.total_kitabs || 0;
            document.getElementById('totalNotifications').textContent = stats.total_notifications || 0;
            
            // Count today's uploads
            const today = new Date().toDateString();
            const todayUploads = stats.recent_kitabs?.filter(kitab => 
                new Date(kitab.created_at).toDateString() === today
            ).length || 0;
            document.getElementById('recentUploads').textContent = todayUploads;
        }

        // Start real-time updates
        function startRealTimeUpdates() {
            // Update stats every 30 seconds
            statsInterval = setInterval(loadStats, 30000);
        }

        // Show status notification
        function showStatus(type, message) {
            const container = document.getElementById('statusContainer');
            const id = 'status-' + Date.now();
            
            const alertClass = type === 'success' ? 'alert-success' : 
                             type === 'error' ? 'alert-danger' : 'alert-warning';
            
            const indicatorClass = type === 'success' ? 'success' : 
                                 type === 'error' ? 'error' : 'processing';
            
            const statusHtml = `
                <div id="${id}" class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <span class="status-indicator ${indicatorClass}"></span>
                    <strong>${type === 'success' ? 'Success' : type === 'error' ? 'Error' : 'Processing'}:</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', statusHtml);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                const element = document.getElementById(id);
                if (element) {
                    element.remove();
                }
            }, 5000);
        }

        // Utility functions
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (statsInterval) {
                clearInterval(statsInterval);
            }
        });
    </script>
</body>
</html>
