@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('admin.discussions.index') }}">Manajemen Diskusi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Topik</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark">{{ $discussion->title }}</h3>
            <p class="text-subtitle text-muted mb-0">Diskusi pada kitab: <span class="text-primary fw-bold">{{ $discussion->kitab->judul ?? 'N/A' }}</span></p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar avatar-md me-3">
                        @if($discussion->user->profile_picture)
                            <img src="{{ url('profile_pictures/' . $discussion->user->profile_picture) }}" alt="Avatar" class="rounded-circle" style="width: 45px; height: 45px; object-fit: cover;">
                        @else
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                {{ strtoupper(substr($discussion->user->username ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">{{ $discussion->user->username ?? 'User' }}</h6>
                        <small class="text-muted">{{ $discussion->created_at->format('d M Y, H:i') }} • {{ $discussion->created_at->diffForHumans() }}</small>
                    </div>
                    @if($discussion->is_pinned)
                        <span class="badge bg-warning text-dark ms-auto rounded-pill px-3">
                            <i class="bi bi-pin-angle-fill me-1"></i> Disematkan
                        </span>
                    @endif
                </div>
                <div class="p-3 bg-light rounded-3 text-dark fs-5" style="white-space: pre-wrap; line-height: 1.6;">{{ $discussion->content }}</div>
            </div>
        </div>

        <h5 class="fw-bold text-dark mb-3">
            <i class="bi bi-chat-left-dots text-primary me-2"></i>Balasan ({{ $discussion->replies->count() }})
        </h5>

        <div class="replies-container">
            @forelse($discussion->replies as $reply)
            <div class="card border-0 shadow-sm rounded-4 mb-3 animate-fade-in">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar avatar-sm me-2">
                                @if($reply->user->profile_picture)
                                    <img src="{{ url('profile_pictures/' . $reply->user->profile_picture) }}" alt="Avatar" class="rounded-circle" style="width: 35px; height: 35px; object-fit: cover;">
                                @else
                                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($reply->user->username ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark small">{{ $reply->user->username ?? 'User' }}</h6>
                                <small class="text-muted text-xs">{{ $reply->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-icon text-danger opacity-75" onclick="deleteReply('{{ $reply->id_reply }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-reply-{{ $reply->id_reply }}" action="{{ route('admin.discussions.reply.destroy', $reply->id_reply) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                    <div class="text-muted" style="white-space: pre-wrap;">{{ $reply->content }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border">
                <p class="text-muted mb-0">Belum ada balasan pada topik ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function deleteReply(id) {
        Swal.fire({
            title: 'Hapus Balasan?',
            text: "Tindakan ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4 border-0',
                confirmButton: 'btn btn-danger px-4 py-2',
                cancelButton: 'btn btn-secondary px-4 py-2 ms-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-reply-' + id).submit();
            }
        });
    }
</script>
@endsection
