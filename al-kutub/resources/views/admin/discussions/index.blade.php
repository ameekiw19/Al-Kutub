@extends('Template')

@section('isi')
<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold text-dark">Manajemen Diskusi (Halaqah)</h3>
            <p class="text-subtitle text-muted mb-0">Kelola topik diskusi dan interaksi antar pengguna.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4 py-3">Topik</th>
                            <th class="py-3">Kitab</th>
                            <th class="py-3">Penulis</th>
                            <th class="py-3">Balasan</th>
                            <th class="py-3 text-center">Pin</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($discussions as $discussion)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-3">
                                        @if($discussion->user->profile_picture)
                                            <img src="{{ url('profile_pictures/' . $discussion->user->profile_picture) }}" alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                                {{ strtoupper(substr($discussion->user->username ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $discussion->title }}</div>
                                        <small class="text-muted">Oleh: {{ $discussion->user->username ?? 'Unknown' }} • {{ $discussion->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light-primary text-primary">{{ $discussion->kitab->judul ?? 'N/A' }}</span>
                            </td>
                            <td>{{ $discussion->user->username ?? 'N/A' }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge bg-info bg-opacity-10 text-info">{{ $discussion->replies_count }} balasan</span>
                                    <span class="badge bg-success bg-opacity-10 text-success">{{ $discussion->participants_count }} peserta</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.discussions.toggle-pin', $discussion->id_discussion) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-icon {{ $discussion->is_pinned ? 'text-warning' : 'text-muted opacity-50' }}">
                                        <i class="bi {{ $discussion->is_pinned ? 'bi-pin-angle-fill' : 'bi-pin-angle' }} fs-5"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.discussions.show', $discussion->id_discussion) }}" class="btn btn-sm btn-light-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-light-danger" onclick="confirmDelete('{{ $discussion->id_discussion }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $discussion->id_discussion }}" action="{{ route('admin.discussions.destroy', $discussion->id_discussion) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-chat-dots text-muted opacity-25 fs-1 d-block mb-3"></i>
                                <p class="text-muted">Belum ada diskusi yang dimulai.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3">
                {{ $discussions->links() }}
            </div>
        </div>
    </div>
</section>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Diskusi?',
            text: "Topik ini beserta seluruh balasannya akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4 shadow-lg border-0',
                confirmButton: 'btn btn-danger px-4 py-2',
                cancelButton: 'btn btn-secondary px-4 py-2 ms-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
