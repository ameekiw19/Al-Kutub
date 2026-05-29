@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">Moderasi & Pendaftaran Penulis</h3>
    <p class="text-subtitle text-muted mb-0">Tinjau kredibilitas akademis calon kontributor dan kelola status Penulis Al-Kutub.</p>
</div>

<div class="row">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center p-3 mb-4 text-success" style="background: rgba(46, 125, 50, 0.1); border-radius: 8px;">
                <i class="fas fa-check-circle fa-lg me-3"></i>
                <div class="small fw-bold">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <!-- Pending Applications Card -->
    <div class="col-12 col-xl-8 mb-4">
        <div class="card border-0 shadow-sm animate-fade-in" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-user-plus me-2 text-warning"></i> Pengajuan Pending ({{ $pendingAuthors->count() }})
                </h5>
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle">Perlu Tinjauan</span>
            </div>
            
            <div class="card-body p-4">
                @if($pendingAuthors->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-user-check fa-3x mb-3 text-muted" style="opacity: 0.35;"></i>
                        <h6 class="fw-bold text-dark">Tidak Ada Pengajuan Baru</h6>
                        <p class="small text-muted mb-0">Semua pendaftaran penulis telah selesai ditinjau.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0 mb-0">
                            <thead>
                                <tr class="text-muted small fw-bold border-bottom">
                                    <th scope="col" style="width: 25%;">User</th>
                                    <th scope="col" style="width: 30%;">Pendidikan Terakhir</th>
                                    <th scope="col" style="width: 25%;">Biografi Singkat</th>
                                    <th scope="col" class="text-end" style="width: 20%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingAuthors as $author)
                                    <tr class="border-bottom" id="pending-row-{{ $author->id }}">
                                        <td>
                                            <div class="fw-bold text-dark">{{ $author->username }}</div>
                                            <div class="small text-muted">{{ $author->email }}</div>
                                            <small class="text-muted" style="font-size: 10px;">Daftar: {{ $author->updated_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle py-1.5 px-2" style="font-size: 11px; white-space: normal; text-align: left; display: inline-block;">
                                                {{ $author->pendidikan_terakhir }}
                                            </span>
                                        </td>
                                        <td>
                                            <p class="small text-muted mb-0 text-wrap" style="max-height: 75px; overflow-y: auto;">
                                                {{ $author->biografi_singkat }}
                                            </p>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-2">
                                                <!-- Approve Trigger -->
                                                <button type="button" class="btn btn-success btn-sm px-3 py-1.5 d-flex align-items-center gap-1.5 trigger-approve" 
                                                        style="border-radius: 6px;"
                                                        onclick="confirmApprove({{ $author->id }}, \'{{ addslashes($author->username) }}\')">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>

                                                <!-- Reject Trigger -->
                                                <button type="button" class="btn btn-danger btn-sm px-3 py-1.5 d-flex align-items-center gap-1.5 trigger-reject" 
                                                        style="border-radius: 6px;"
                                                        onclick="confirmReject({{ $author->id }}, \'{{ addslashes($author->username) }}\', false)">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Approved Active Authors Sidebar -->
    <div class="col-12 col-xl-4 mb-4">
        <div class="card border-0 shadow-sm animate-fade-in" style="border-radius: 12px;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-feather-alt text-success me-2"></i> Penulis Aktif ({{ $approvedAuthors->count() }})
                </h5>
            </div>
            
            <div class="card-body px-4 py-3">
                @if($approvedAuthors->isEmpty())
                    <div class="text-center py-4 text-muted small">Belum ada penulis yang disetujui.</div>
                @else
                    <div class="list-group list-group-flush" style="max-height: 480px; overflow-y: auto;">
                        @foreach($approvedAuthors as $writer)
                            <div class="list-group-item px-0 py-3 d-flex align-items-center justify-content-between border-bottom border-light" id="active-row-{{ $writer->id }}">
                                <div class="overflow-hidden">
                                    <h6 class="mb-0 fw-bold text-dark">{{ $writer->username }}</h6>
                                    <small class="text-muted d-block text-truncate" style="font-size: 11px;">
                                        <i class="fas fa-graduation-cap text-success-light me-1"></i> {{ $writer->pendidikan_terakhir }}
                                    </small>
                                </div>
                                <button type="button" class="btn btn-light btn-sm text-danger p-2 rounded-circle trigger-reject" 
                                        style="width: 32px; height: 32px;" title="Cabut Akses Penulis"
                                        onclick="confirmReject({{ $writer->id }}, \'{{ addslashes($writer->username) }}\', true)">
                                    <i class="fas fa-user-slash"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmApprove(userId, username) {
        Swal.fire({
            title: 'Setujui Penulis?',
            html: `Anda akan menyetujui <strong>${username}</strong> sebagai Penulis Aktif Al-Kutub.<br><small class="text-muted">Mereka akan diberikan hak penuh untuk mempublikasikan artikel dakwah.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Setujui',
            confirmButtonColor: '#198754',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                processAction(`/admin/review/penulis/${userId}/approve`);
            }
        });
    }

    function confirmReject(userId, username, isRevoke) {
        let title = isRevoke ? 'Cabut Akses Penulis' : 'Konfirmasi Penolakan';
        let text = isRevoke 
            ? `Anda akan mencabut hak akses Penulis dari <strong>${username}</strong>.<br><small class="text-muted">Hak akses penulis akan dicabut secara penuh.</small>` 
            : `Anda akan menolak pengajuan <strong>${username}</strong>.<br><small class="text-muted">Hak akses penulis akan dicabut secara penuh.</small>`;
            
        Swal.fire({
            title: title,
            html: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-times me-1"></i> Ya, Lanjutkan',
            confirmButtonColor: '#dc3545',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                processAction(`/admin/review/penulis/${userId}/reject`);
            }
        });
    }

    function processAction(url) {
        Swal.fire({
            title: 'Memproses...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        let formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    location.reload();
                });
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
                title: 'Gagal',
                text: 'Terjadi kesalahan jaringan.'
            });
        });
    }
</script>

@endsection
