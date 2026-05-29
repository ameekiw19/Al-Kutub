@extends('TemplateUser')

@section('konten')
<div class="container py-4">
    
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center text-white" 
                     style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%); border-radius: 18px; box-shadow: var(--shadow-sm);">
                    <i class="fas fa-user-edit fa-lg"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-dark mb-0">Workspace Penulis</h3>
                    <p class="text-muted small mb-0">
                        Selamat datang kembali, <strong>{{ $user->username }}</strong> | 
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">
                            <i class="fas fa-graduation-cap me-1"></i> {{ $user->pendidikan_terakhir }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end gap-2">
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary px-4 py-2.5 d-inline-flex align-items-center gap-2" style="border-radius: var(--radius-md); border: 1.5px solid var(--border-color); color: var(--text-color); background: var(--card-bg);">
                <i class="fas fa-newspaper text-muted"></i> Baca Artikel Publik
            </a>
            <a href="{{ route('penulis.artikel.create') }}" class="btn btn-primary px-4 py-2.5 d-inline-flex align-items-center gap-2" style="border-radius: var(--radius-md);">
                <i class="fas fa-plus"></i> Tulis Artikel Baru
            </a>
        </div>
    </div>

    <!-- Alert System -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center p-3 mb-4" style="border-radius: var(--radius-md); background: rgba(46, 125, 50, 0.1); color: var(--success-color);">
            <i class="fas fa-check-circle fa-lg me-3"></i>
            <div class="small fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Statistics Grid -->
    <div class="row g-3 mb-4">
        <!-- Card: Total -->
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--card-border);">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Artikel</span>
                    <h3 class="fw-extrabold text-dark mb-0">{{ $articles->count() }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="width: 48px; height: 48px; border-radius: 12px;">
                    <i class="fas fa-copy fa-lg"></i>
                </div>
            </div>
        </div>
        <!-- Card: Terbit -->
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--card-border);">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Diterbitkan</span>
                    <h3 class="fw-extrabold text-success mb-0">{{ $articles->where('status', 'published')->count() }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center text-success" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(46, 125, 50, 0.1);">
                    <i class="fas fa-globe fa-lg"></i>
                </div>
            </div>
        </div>
        <!-- Card: Pending -->
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--card-border);">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Menunggu Tinjauan</span>
                    <h3 class="fw-extrabold text-warning mb-0">{{ $articles->where('status', 'pending')->count() }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center text-warning" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(200, 169, 81, 0.1);">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
            </div>
        </div>
        <!-- Card: Views -->
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: var(--radius-md); background: var(--card-bg); border: 1px solid var(--card-border);">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Pembaca</span>
                    <h3 class="fw-extrabold text-primary mb-0">{{ $articles->sum('views') }}</h3>
                </div>
                <div class="d-flex align-items-center justify-content-center text-primary" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(27, 94, 59, 0.1);">
                    <i class="fas fa-eye fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Writer Notifications Panel -->
    @if(isset($writerNotifications) && $writerNotifications->count() > 0)
        <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-lg); background: var(--card-bg); border: 1px solid var(--card-border);">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-bell text-warning me-2"></i> Notifikasi Terbaru
                    @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                        <span class="badge bg-danger ms-2" style="font-size: 11px; border-radius: 20px;">{{ $unreadNotifCount }} baru</span>
                    @endif
                </h5>
                @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                    <form action="{{ route('penulis.notifications.read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; font-size: 11px;">
                            <i class="fas fa-check-double me-1"></i> Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>
            <div class="card-body p-4 pt-3">
                <div class="d-flex flex-column gap-3" style="max-height: 320px; overflow-y: auto;">
                    @foreach($writerNotifications as $notif)
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3 {{ !$notif->is_read ? 'border-start border-3' : '' }}" 
                             style="background: {{ !$notif->is_read ? 'rgba(27, 94, 59, 0.04)' : '#f8f9fa' }}; 
                                    border-radius: 12px !important;
                                    {{ !$notif->is_read && $notif->type === 'approved' ? 'border-color: #2e7d32 !important;' : '' }}
                                    {{ !$notif->is_read && $notif->type === 'rejected' ? 'border-color: #dc3545 !important;' : '' }}
                                    transition: all 0.2s ease;">
                            <!-- Icon -->
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0" 
                                 style="width: 40px; height: 40px; border-radius: 10px; 
                                        background: {{ $notif->type === 'approved' ? 'rgba(46, 125, 50, 0.1)' : ($notif->type === 'rejected' ? 'rgba(220, 53, 69, 0.1)' : 'rgba(200, 169, 81, 0.1)') }};
                                        color: {{ $notif->type === 'approved' ? '#2e7d32' : ($notif->type === 'rejected' ? '#dc3545' : '#c8a951') }};">
                                <i class="fas {{ $notif->type === 'approved' ? 'fa-check-circle' : ($notif->type === 'rejected' ? 'fa-exclamation-triangle' : 'fa-info-circle') }}"></i>
                            </div>
                            <!-- Content -->
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <h6 class="fw-bold text-dark mb-0" style="font-size: 13px;">{{ $notif->title }}</h6>
                                    <span class="text-muted flex-shrink-0 ms-2" style="font-size: 10px;">{{ $notif->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mb-0 text-muted small" style="line-height: 1.5;">{{ Str::limit($notif->message, 120) }}</p>
                                @if($notif->action_url)
                                    <a href="{{ $notif->action_url }}" class="small fw-bold text-decoration-none mt-1 d-inline-block" 
                                       style="color: {{ $notif->type === 'approved' ? 'var(--primary-color)' : '#dc3545' }}; font-size: 11px;">
                                        {{ $notif->type === 'approved' ? 'Lihat Artikel →' : 'Perbaiki Artikel →' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Workspace Panel -->
    <div class="card border-0 shadow-sm" style="border-radius: var(--radius-lg); background: var(--card-bg); border: 1px solid var(--card-border);">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-stream me-2 text-muted"></i> Daftar Tulisan Anda</h5>
            <span class="text-muted small">Kelola tulisan dan draf kajian Anda</span>
        </div>
        
        <div class="card-body p-4">
            @if($articles->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4 mx-auto d-flex align-items-center justify-content-center text-muted" 
                         style="width: 90px; height: 90px; background: #f8f9fa; border-radius: 50%;">
                        <i class="fas fa-feather fa-3x" style="opacity: 0.35;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Anda Belum Menulis Artikel</h5>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 420px;">
                        Bagikan tulisan dakwah, nasehat adab, atau faedah kitab pertama Anda dengan menekan tombol tulis di bawah ini.
                    </p>
                    <a href="{{ route('penulis.artikel.create') }}" class="btn btn-primary px-4 py-2">
                        Tulis Artikel Pertama Anda
                    </a>
                </div>
            @else
                <!-- Table View -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle border-0 mb-0">
                        <thead>
                            <tr class="text-muted small fw-bold border-bottom" style="border-color: #f1f2f6 !important;">
                                <th scope="col" style="padding-bottom: 12px; width: 45%;">Judul Artikel / Kategori</th>
                                <th scope="col" style="padding-bottom: 12px;">Rujukan Kitab</th>
                                <th scope="col" style="padding-bottom: 12px;">Status</th>
                                <th scope="col" style="padding-bottom: 12px;" class="text-center">Views</th>
                                <th scope="col" style="padding-bottom: 12px;" class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($articles as $article)
                                <tr class="border-bottom" style="border-color: #f8f9fa !important;">
                                    <!-- Title & Meta -->
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($article->thumbnail)
                                                <img src="{{ asset($article->thumbnail) }}" alt="" style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center text-white" 
                                                     style="width: 48px; height: 48px; border-radius: 8px; font-weight: bold; font-size: 16px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);">
                                                    {{ strtoupper(substr($article->title, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark text-truncate mb-1" style="max-width: 320px;">
                                                    {{ $article->title }}
                                                </div>
                                                <span class="badge text-muted small" style="background: rgba(200, 169, 81, 0.15); color: var(--accent-color) !important; font-size: 10px;">
                                                    {{ $article->kategori }}
                                                </span>
                                                <span class="text-muted" style="font-size: 11px; margin-left: 8px;">
                                                    <i class="far fa-calendar-alt me-1"></i> {{ $article->created_at->format('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <!-- Reference Kitab -->
                                    <td class="py-3">
                                        @if($article->kitab)
                                            <div class="small fw-semibold text-dark">{{ $article->kitab->judul }}</div>
                                            <div class="text-muted" style="font-size: 11px;">Halaman: {{ $article->referensi_halaman ?? '-' }}</div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>

                                    <!-- Status Badges -->
                                    <td class="py-3">
                                        @if($article->status === 'published')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-3" style="border-radius: 8px; font-size: 11px;">
                                                <i class="fas fa-check-circle me-1"></i> Terbit
                                            </span>
                                        @elseif($article->status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle py-2 px-3" style="border-radius: 8px; font-size: 11px;">
                                                <i class="fas fa-clock me-1"></i> Menunggu Review
                                            </span>
                                        @elseif($article->status === 'rejected')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-3 d-inline-flex align-items-center gap-1" 
                                                  style="border-radius: 8px; font-size: 11px; cursor: pointer;" 
                                                  data-bs-toggle="tooltip" data-bs-placement="top" title="Alasan: {{ $article->reject_reason }}">
                                                <i class="fas fa-exclamation-circle"></i> Ditolak/Revisi <i class="fas fa-question-circle text-muted" style="font-size: 10px;"></i>
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-muted border border-secondary-subtle py-2 px-3" style="border-radius: 8px; font-size: 11px;">
                                                <i class="fas fa-file me-1"></i> Draf
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Views count -->
                                    <td class="py-3 text-center">
                                        <span class="fw-bold text-dark">{{ $article->views }}</span>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="py-3 text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            @if($article->status !== 'published')
                                                <!-- Edit -->
                                                <a href="{{ route('penulis.artikel.edit', $article->id) }}" class="btn btn-light btn-sm text-dark p-2 d-flex align-items-center justify-content-center" 
                                                   style="border-radius: 8px; width: 32px; height: 32px;" title="Edit Artikel">
                                                    <i class="fas fa-edit text-muted"></i>
                                                </a>
                                                
                                                <!-- Delete -->
                                                <form action="{{ route('penulis.artikel.destroy', $article->id) }}" method="POST" class="d-inline swal-delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-light btn-sm text-danger p-2 d-flex align-items-center justify-content-center btn-swal-delete" 
                                                            style="border-radius: 8px; width: 32px; height: 32px;" title="Hapus Artikel">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small px-2">Live di Android</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Rejection Reason Row helper if rejected -->
                                @if($article->status === 'rejected' && $article->reject_reason)
                                    <tr style="background: rgba(198, 40, 40, 0.02);">
                                        <td colspan="5" class="py-2.5 px-4 text-danger small border-0" style="border-radius: 8px;">
                                            <div class="d-flex align-items-start gap-2">
                                                <i class="fas fa-comment-dots mt-1 text-danger"></i>
                                                <div>
                                                    <strong>Catatan Revisi Admin:</strong> "{{ $article->reject_reason }}" 
                                                    <a href="{{ route('penulis.artikel.edit', $article->id) }}" class="text-decoration-underline text-danger fw-bold ms-2">
                                                        Klik disini untuk memperbaiki & kirim ulang
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize all tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // SweetAlert2 Delete Confirmation
        document.querySelectorAll('.btn-swal-delete').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var form = this.closest('.swal-delete-form');
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Artikel?',
                    text: 'Apakah Anda yakin ingin menghapus artikel ini? Tindakan ini tidak dapat dibatalkan.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection
