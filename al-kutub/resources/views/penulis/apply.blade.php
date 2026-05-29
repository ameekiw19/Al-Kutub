@extends('TemplateUser')

@section('konten')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <!-- Breadcrumbs / Navigation Back -->
            <div class="mb-4 d-flex align-items-center justify-content-between">
                <a href="{{ route('home') }}" class="text-decoration-none" style="color: var(--primary-color); font-weight: 600; font-size: 14px;">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
                </a>
                <span class="badge" style="background: rgba(27, 94, 59, 0.1); color: var(--primary-color); padding: 6px 12px; border-radius: 8px;">
                    Portal Kontributor
                </span>
            </div>

            <!-- Main Application Card -->
            <div class="card border-0 shadow-lg" style="border-radius: var(--radius-xl); overflow: hidden; background: var(--card-bg);">
                <div class="p-5 text-center text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);">
                    <div class="mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 70px; height: 70px; background: rgba(255,255,255,0.18); border-radius: 20px; backdrop-filter: blur(10px);">
                        <i class="fas fa-feather-alt fa-2x" style="color: var(--accent-color);"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Menjadi Penulis Al-Kutub</h3>
                    <p class="small mb-0 opacity-85">Bagikan ilmu, adab, dan faedah kajian ilmiah bersumber dari kitab terpercaya kepada ribuan pembaca.</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    
                    <!-- Alert Messages -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm d-flex align-items-start p-3 mb-4" style="border-radius: var(--radius-md); background: rgba(46, 125, 50, 0.1); color: var(--success-color);">
                            <i class="fas fa-check-circle fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Berhasil!</h6>
                                <p class="small mb-0">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start p-3 mb-4" style="border-radius: var(--radius-md); background: rgba(200, 169, 81, 0.1); color: rgb(150, 120, 40);">
                            <i class="fas fa-info-circle fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Informasi</h6>
                                <p class="small mb-0">{{ session('info') }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- User Submission Status Checks -->
                    @if($user->status_pengajuan === 'pending')
                        <div class="text-center py-4">
                            <div class="spinner-grow mb-3" style="color: var(--accent-color); width: 3rem; height: 3rem;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">Permohonan Anda Sedang Ditinjau</h5>
                            <p class="text-muted small px-3">Terima kasih telah mendaftar sebagai kontributor Al-Kutub! Data diri Anda saat ini sedang diperiksa oleh tim Admin kami untuk menjamin validitas dan kredibilitas kajian ilmiah.</p>
                            <div class="mt-4 p-3 bg-light rounded text-start" style="border-left: 4px solid var(--accent-color);">
                                <div class="small fw-semibold text-dark">Data yang diajukan:</div>
                                <div class="small text-muted mt-1"><strong>Pendidikan:</strong> {{ $user->pendidikan_terakhir }}</div>
                                <div class="small text-muted"><strong>Biografi:</strong> {{ Str::limit($user->biografi_singkat, 120) }}</div>
                            </div>
                            <a href="{{ route('home') }}" class="btn btn-primary w-100 mt-4">
                                <i class="fas fa-home me-2"></i> Kembali ke Beranda
                            </a>
                        </div>
                    @else
                        
                        @if($user->status_pengajuan === 'rejected')
                            <div class="alert alert-danger border-0 shadow-sm d-flex align-items-start p-3 mb-4" style="border-radius: var(--radius-md); background: rgba(198, 40, 40, 0.08); color: var(--error-color);">
                                <i class="fas fa-times-circle fa-lg me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Permohonan Sebelumnya Belum Disetujui</h6>
                                    <p class="small mb-0">Admin belum menyetujui pengajuan Anda. Anda diperbolehkan memperbarui data pendidikan dan biografi Anda di bawah ini untuk mengajukan permohonan ulang.</p>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('penulis.apply.submit') }}" method="POST">
                            @csrf
                            
                            <!-- Pendidikan Terakhir -->
                            <div class="mb-4">
                                <label for="pendidikan_terakhir" class="form-label small fw-bold text-dark mb-2">
                                    <i class="fas fa-graduation-cap me-2 text-muted"></i>Riwayat Pendidikan / Pesantren
                                </label>
                                <input type="text" class="form-control @error('pendidikan_terakhir') is-invalid @enderror" 
                                       id="pendidikan_terakhir" name="pendidikan_terakhir" 
                                       placeholder="Contoh: Alumni S1 Universitas Islam Madinah / Santri Ponpes Darussalam"
                                       value="{{ old('pendidikan_terakhir', $user->pendidikan_terakhir) }}" 
                                       style="border-radius: var(--radius-md); padding: 12px 16px; border: 1.5px solid var(--border-color); background: var(--input-bg);"
                                       required>
                                @error('pendidikan_terakhir')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                                <div class="form-text small text-muted">Tuliskan instansi pendidikan, halaqah, atau pesantren tempat Anda menimba ilmu agama.</div>
                            </div>

                            <!-- Biografi Singkat -->
                            <div class="mb-4">
                                <label for="biografi_singkat" class="form-label small fw-bold text-dark mb-2">
                                    <i class="fas fa-address-card me-2 text-muted"></i>Biografi Singkat & Kompetensi
                                </label>
                                <textarea class="form-control @error('biografi_singkat') is-invalid @enderror" 
                                          id="biografi_singkat" name="biografi_singkat" rows="5" 
                                          placeholder="Tuliskan latar belakang singkat Anda, fokus kajian yang biasa dibahas, atau kompetensi keilmuan lainnya yang relevan..." 
                                          style="border-radius: var(--radius-md); padding: 14px 16px; border: 1.5px solid var(--border-color); background: var(--input-bg);"
                                          required>{{ old('biografi_singkat', $user->biografi_singkat) }}</textarea>
                                @error('biografi_singkat')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                                <div class="form-text small text-muted">Maksimal 1000 karakter. Profil ini akan ditampilkan di halaman baca artikel Anda demi kredibilitas literasi ilmiah.</div>
                            </div>

                            <!-- Consent / Agreement Checkbox -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="termsCheck" required style="cursor: pointer;">
                                <label class="form-check-label small text-muted" for="termsCheck" style="cursor: pointer; user-select: none;">
                                    Saya bersumpah demi Allah bahwa data yang saya masukkan adalah benar, dan berkomitmen untuk hanya membagikan kajian ilmiah yang shahih, bersumber dari kitab ulama terpercaya bermanhaj salafus shalih, dan bebas dari hoaks/penyimpangan.
                                </label>
                            </div>

                            <!-- Submit button -->
                            <button type="submit" class="btn btn-primary w-100 py-3 d-flex align-items-center justify-content-center" style="border-radius: var(--radius-md); font-size: 15px;">
                                <i class="fas fa-paper-plane me-2"></i> Ajukan Sebagai Penulis
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Footer / Info Note -->
            <p class="text-center text-muted small mt-4">
                <i class="fas fa-shield-alt me-1 text-accent"></i> Data Anda dilindungi dan hanya digunakan untuk keperluan verifikasi penulis Al-Kutub.
            </p>

        </div>
    </div>
</div>
@endsection
