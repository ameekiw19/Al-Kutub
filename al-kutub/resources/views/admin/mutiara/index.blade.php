@extends('Template')

@section('isi')
<div class="page-heading mb-4 animate-fade-in">
    <div class="row align-items-center">
        <div class="col-12 col-md-6">
            <h3 class="fw-bold text-dark">Manajemen Mutiara Hikmah</h3>
            <p class="text-subtitle text-muted mb-0">Kelola kutipan hikmah, nasihat ulama, dan kata mutiara Islami secara dinamis.</p>
        </div>
        <div class="col-12 col-md-6 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary px-4 py-2 d-inline-flex align-items-center gap-2 rounded-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="fas fa-plus"></i>
                <span class="fw-semibold">Tambah Kutipan</span>
            </button>
        </div>
    </div>
</div>

<div class="row animate-fade-in" style="animation-delay: 0.1s;">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center p-3 mb-4 text-success" style="background: rgba(46, 125, 50, 0.1); border-radius: 12px;">
                <i class="fas fa-check-circle fa-lg me-3"></i>
                <div class="small fw-bold">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <!-- Data Card -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-quote-left me-2 text-primary"></i> Daftar Mutiara Hikmah ({{ $quotes->count() }})
                </h5>
            </div>
            
            <div class="card-body p-4">
                @if($quotes->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-quote-right fa-3x mb-3 text-muted" style="opacity: 0.35;"></i>
                        <h6 class="fw-bold text-dark">Tidak Ada Kutipan</h6>
                        <p class="small text-muted mb-0">Belum ada kutipan mutiara hikmah yang ditambahkan oleh Admin.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0 mb-0">
                            <thead>
                                <tr class="text-muted small fw-bold border-bottom">
                                    <th scope="col" style="width: 8%;">No</th>
                                    <th scope="col" style="width: 60%;">Kutipan Mutiara</th>
                                    <th scope="col" style="width: 20%;">Penulis / Rujukan</th>
                                    <th scope="col" class="text-end" style="width: 12%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quotes as $index => $quote)
                                    <tr class="border-bottom" id="quote-row-{{ $quote->id }}">
                                        <td>
                                            <span class="text-secondary fw-semibold">{{ $index + 1 }}</span>
                                        </td>
                                        <td>
                                            <div class="text-dark py-1" style="font-size: 14px; font-style: italic; line-height: 1.6;">
                                                "{{ $quote->quote }}"
                                            </div>
                                            <small class="text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Dibuat: {{ $quote->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary fw-bold px-3 py-2 rounded-3" style="font-size: 12px; background: rgba(27, 94, 59, 0.08);">
                                                <i class="fas fa-feather-alt me-1.5"></i>{{ $quote->author }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex align-items-center justify-content-end gap-2">
                                                <!-- Edit Trigger -->
                                                <button type="button" class="btn btn-sm btn-light-warning btn-icon d-flex align-items-center justify-content-center rounded-3 p-2" 
                                                        style="width: 34px; height: 34px; background: rgba(255, 193, 7, 0.12); color: #ffc107; border: none;"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editModal{{ $quote->id }}"
                                                        title="Edit">
                                                    <i class="fas fa-edit" style="font-size: 13px;"></i>
                                                </button>
                                                
                                                <!-- Delete Trigger -->
                                                <form action="{{ route('admin.mutiara.destroy', $quote->id) }}" method="POST" class="d-inline-block delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-light-danger btn-icon d-flex align-items-center justify-content-center rounded-3 p-2 btn-delete" 
                                                            style="width: 34px; height: 34px; background: rgba(220, 53, 69, 0.12); color: #dc3545; border: none;"
                                                            title="Hapus">
                                                        <i class="fas fa-trash-alt" style="font-size: 13px;"></i>
                                                    </button>
                                                </form>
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
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 pt-4 px-4 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="createModalLabel">
                    <i class="fas fa-plus-circle me-2 text-primary"></i> Tambah Mutiara Hikmah Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.mutiara.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="quote" class="form-label fw-semibold small text-secondary">Isi Kutipan Hikmah</label>
                        <textarea class="form-control border-2 rounded-3 p-3 @error('quote') is-invalid @enderror" 
                                  id="quote" name="quote" rows="4" placeholder="Tuliskan kata mutiara hikmah di sini..." required 
                                  style="background: #FAFAF9; border-color: #E8E7D5; font-size: 14px;">{{ old('quote') }}</textarea>
                        @error('quote')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-0">
                        <label for="author" class="form-label fw-semibold small text-secondary">Rujukan / Penulis</label>
                        <input type="text" class="form-control border-2 rounded-3 px-3 py-2.5 @error('author') is-invalid @enderror" 
                               id="author" name="author" placeholder="Contoh: Imam Al-Ghazali, HR. Muslim" value="{{ old('author') }}" required
                               style="background: #FAFAF9; border-color: #E8E7D5; font-size: 14px;">
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4 pt-0">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3" data-bs-dismiss="modal" style="font-weight: 500;">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded-3" style="font-weight: 600;">Tambah Kutipan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modals (Cleanly outside table structure to prevent DOM breaking) -->
@foreach($quotes as $quote)
    <div class="modal fade" id="editModal{{ $quote->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $quote->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pt-4 px-4 pb-0">
                    <h5 class="modal-title fw-bold text-dark" id="editModalLabel{{ $quote->id }}">
                        <i class="fas fa-edit me-2 text-warning"></i> Edit Mutiara Hikmah
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.mutiara.update', $quote->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="quote{{ $quote->id }}" class="form-label fw-semibold small text-secondary">Isi Kutipan Hikmah</label>
                            <textarea class="form-control border-2 rounded-3 p-3 @error('quote') is-invalid @enderror" 
                                      id="quote{{ $quote->id }}" name="quote" rows="4" required 
                                      style="background: #FAFAF9; border-color: #E8E7D5; font-size: 14px;">{{ old('quote', $quote->quote) }}</textarea>
                            @error('quote')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-0">
                            <label for="author{{ $quote->id }}" class="form-label fw-semibold small text-secondary">Rujukan / Penulis (Contoh: Imam Syafii, HR. Bukhari)</label>
                            <input type="text" class="form-control border-2 rounded-3 px-3 py-2.5 @error('author') is-invalid @enderror" 
                                   id="author{{ $quote->id }}" name="author" value="{{ old('author', $quote->author) }}" required
                                   style="background: #FAFAF9; border-color: #E8E7D5; font-size: 14px;">
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4 px-4 pt-0">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3" data-bs-dismiss="modal" style="font-weight: 500;">Batal</button>
                        <button type="submit" class="btn btn-warning px-4 py-2 rounded-3 text-white" style="font-weight: 600;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // SweetAlert2 Delete Confirmation
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('.delete-form');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Mutiara hikmah ini akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#1B5E3B',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-4 border-0'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

<style>
    .animate-fade-in {
        animation: fadeInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
