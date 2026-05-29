@extends('TemplateUser')

@section('konten')
<div class="acc-page animate-fade-in">
    <!-- Profile Header Card -->
    <div class="acc-profile-card">
        <div class="acc-profile-bg">
            <div class="acc-bg-pattern"></div>
            <div class="acc-bg-overlay"></div>
        </div>
        <div class="acc-profile-body">
            <div class="acc-avatar-wrapper">
                <div class="acc-avatar" id="avatarContainer">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ url('profile_pictures/' . Auth::user()->profile_picture) }}" alt="{{ Auth::user()->username }}" class="acc-avatar-img">
                    @else
                        <span class="acc-avatar-initial">{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="acc-avatar-badge">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <h3 class="acc-name">{{ Auth::user()->username }}</h3>
            <p class="acc-email">{{ Auth::user()->email }}</p>
            <div class="acc-badge-container">
                <span class="acc-role-badge">Official Member</span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="acc-quick-actions">
            <a href="{{ url('logout') }}" class="acc-action-btn glass-btn danger w-100">
                <i class="fas fa-sign-out-alt"></i> Keluar dari Akun
            </a>
        </div>
    </div>

    <!-- Stats Insights -->
    <div class="acc-insight-strip">
        <div class="acc-insight-item">
            <div class="acc-insight-icon"><i class="fas fa-book-open"></i></div>
            <div class="acc-insight-content">
                <span>Kitab Dibaca</span>
                <strong>{{ number_format($kitabDibaca ?? 0) }}</strong>
            </div>
        </div>
        <div class="acc-insight-item">
            <div class="acc-insight-icon"><i class="fas fa-bookmark"></i></div>
            <div class="acc-insight-content">
                <span>Bookmark</span>
                <strong>{{ number_format($bookmark ?? 0) }}</strong>
            </div>
        </div>
        <div class="acc-insight-item">
            <div class="acc-insight-icon"><i class="fas fa-comment-alt"></i></div>
            <div class="acc-insight-content">
                <span>Komentar</span>
                <strong>{{ number_format($komentar ?? 0) }}</strong>
            </div>
        </div>
    </div>

    <div class="acc-feature-grid">
        <a href="{{ route('notifications.index') }}" class="acc-feature-card">
            <div class="acc-feature-icon bell"><i class="fas fa-bell"></i></div>
            <div class="acc-feature-info">
                <strong>Notifikasi</strong>
                <p>Update & info terbaru</p>
            </div>
            <i class="fas fa-chevron-right acc-card-arrow"></i>
        </a>
        <a href="{{ route('reading-goals.index') }}" class="acc-feature-card">
            <div class="acc-feature-icon target"><i class="fas fa-bullseye"></i></div>
            <div class="acc-feature-info">
                <strong>Reading Goals</strong>
                <p>Target baca harian</p>
            </div>
            <i class="fas fa-chevron-right acc-card-arrow"></i>
        </a>
        <a href="{{ route('reading-statistics.index') }}" class="acc-feature-card full-width">
            <div class="acc-feature-icon stats"><i class="fas fa-chart-line"></i></div>
            <div class="acc-feature-info">
                <strong>Reading Statistics</strong>
                <p>Pantau progres, streak, dan performa baca Anda secara detail</p>
            </div>
            <i class="fas fa-chevron-right acc-card-arrow"></i>
        </a>
    </div>

    <!-- Edit Profile Section Card -->
    <div class="acc-section-card glass-card">
        <div class="acc-section-header">
            <h3 class="acc-section-title"><i class="fas fa-user-edit"></i> Edit Profil</h3>
            <p class="acc-section-subtitle">Perbarui informasi akun dan foto profil Anda.</p>
        </div>
        
        <form action="{{ route('user.update') }}" method="POST" enctype="multipart/form-data" class="acc-modern-form">
            @csrf
            @method('PUT')
            <input type="hidden" name="remove_profile_picture" id="remove_profile_picture" value="0">

            <div class="acc-avatar-upload-modern">
                <div class="acc-avatar-preview-container">
                    <div class="acc-avatar-preview" id="avatarPreview">
                        @if(Auth::user()->profile_picture)
                            <img src="{{ url('profile_pictures/' . Auth::user()->profile_picture) }}" alt="{{ Auth::user()->username }}">
                        @else
                            <span>{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</span>
                        @endif
                    </div>
                    <label for="profile_picture" class="acc-avatar-edit-trigger">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                <div class="acc-avatar-info">
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" class="d-none" onchange="previewImage(this)">
                    <div class="d-flex gap-2">
                        <label for="profile_picture" class="btn-modern-sm primary">Ganti Foto</label>
                        @if(Auth::user()->profile_picture)
                            <button type="button" class="btn-modern-sm danger-outline" onclick="removeProfilePicture()">Hapus</button>
                        @endif
                    </div>
                    <small class="acc-upload-hint">JPG, PNG, atau JPEG. Maksimal 5MB.</small>
                </div>
            </div>

            <div class="acc-form-grid">
                <div class="acc-form-group">
                    <label>Username</label>
                    <div class="acc-input-modern">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" value="{{ Auth::user()->username }}" required placeholder="Username Anda">
                    </div>
                </div>

                <div class="acc-form-group">
                    <label>Email</label>
                    <div class="acc-input-modern">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" required placeholder="email@contoh.com">
                    </div>
                </div>

                <div class="acc-form-group">
                    <label>Nomor HP <span class="optional-label">(Opsional)</span></label>
                    <div class="acc-input-modern">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="phone" value="{{ Auth::user()->phone ?? '' }}" placeholder="08xxx">
                    </div>
                </div>

                <div class="acc-form-group">
                    <label>Bio <span class="optional-label">(Opsional)</span></label>
                    <div class="acc-input-modern">
                        <i class="fas fa-info-circle"></i>
                        <input type="text" name="bio" value="{{ Auth::user()->deskripsi ?? '' }}" placeholder="Ceritakan tentang Anda">
                    </div>
                </div>

                <div class="acc-form-group">
                    <label>Password Baru <span class="optional-label">(Opsional)</span></label>
                    <div class="acc-input-modern">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
                    </div>
                </div>

                <div class="acc-form-group">
                    <label>Konfirmasi Password</label>
                    <div class="acc-input-modern">
                        <i class="fas fa-shield-alt"></i>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <button type="submit" class="acc-save-btn-modern">
                <span>Simpan Perubahan</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>
</div>

<style>
    :root {
        --acc-primary: #1B5E3B;
        --acc-primary-light: #2D8A5B;
        --acc-gold: #C8A951;
        --acc-bg: #F8FAFC;
        --acc-card: #FFFFFF;
        --acc-text: #1E293B;
        --acc-text-light: #64748B;
        --acc-border: #E2E8F0;
        --acc-shadow: 0 10px 25px -5px rgba(27, 94, 59, 0.1), 0 8px 10px -6px rgba(27, 94, 59, 0.1);
    }

    body.dark-mode {
        --acc-bg: #0F172A;
        --acc-card: #1E293B;
        --acc-text: #F8FAFC;
        --acc-text-light: #94A3B8;
        --acc-border: #334155;
    }

    .acc-page { max-width: 650px; margin: 0 auto; padding-bottom: 40px; }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Profile Card */
    .acc-profile-card {
        background: var(--acc-card);
        border: 1px solid var(--acc-border);
        border-radius: 24px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: var(--acc-shadow);
    }

    .acc-profile-bg {
        height: 140px;
        background: linear-gradient(135deg, var(--acc-primary), var(--acc-primary-light));
        position: relative;
        overflow: hidden;
    }

    .acc-bg-pattern {
        position: absolute; inset: 0;
        background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.1) 1px, transparent 0);
        background-size: 20px 20px;
    }

    .acc-bg-overlay {
        position: absolute; inset: 0;
        background: linear-gradient(to bottom, transparent, rgba(0,0,0,0.2));
    }

    .acc-profile-bg::after {
        content: 'بِسْمِ اللَّهِ'; position: absolute; bottom: 15px; right: 20px;
        font-family: 'Amiri', serif; font-size: 24px; color: rgba(255,255,255,0.2);
    }

    .acc-profile-body { text-align: center; padding: 0 24px 24px; position: relative; }

    .acc-avatar-wrapper {
        position: relative;
        width: 110px; height: 110px;
        margin: -55px auto 16px;
    }

    .acc-avatar {
        width: 100%; height: 100%; border-radius: 32px;
        background: var(--acc-card);
        display: flex; align-items: center; justify-content: center;
        border: 4px solid var(--acc-card);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        overflow: hidden;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .acc-avatar:hover { transform: scale(1.05) rotate(2deg); }

    .acc-avatar-img { width: 100%; height: 100%; object-fit: cover; }
    
    .acc-avatar-initial {
        width: 100%; height: 100%;
        background: linear-gradient(135deg, var(--acc-primary), var(--acc-primary-light));
        color: white; font-size: 42px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
    }

    .acc-avatar-badge {
        position: absolute; bottom: 0; right: 0;
        background: var(--acc-card); color: var(--acc-gold);
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .acc-name { font-size: 22px; font-weight: 800; color: var(--acc-text); margin-bottom: 4px; letter-spacing: -0.5px; }
    .acc-email { font-size: 14px; color: var(--acc-text-light); margin-bottom: 16px; }
    
    .acc-role-badge {
        display: inline-block; background: rgba(27,94,59,0.1); color: var(--acc-primary);
        padding: 6px 16px; border-radius: 100px; font-size: 12px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px;
    }

    /* Quick Actions */
    .acc-quick-actions {
        padding: 20px; background: rgba(0,0,0,0.02);
        border-top: 1px solid var(--acc-border);
    }

    .glass-btn {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        padding: 12px; border-radius: 16px; font-size: 13px; font-weight: 700;
        text-decoration: none; transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .glass-btn.success { background: rgba(27,94,59,0.08); color: var(--acc-primary); }
    .glass-btn.warning { background: rgba(245,158,11,0.08); color: #D97706; }
    .glass-btn.danger { background: rgba(239,68,68,0.08); color: #DC2626; }

    .glass-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .glass-btn.danger:hover { background: #DC2626; color: white; }

    /* Insight Strip */
    .acc-insight-strip {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;
        margin-bottom: 20px;
    }

    .acc-insight-item {
        background: var(--acc-card); padding: 16px; border-radius: 20px;
        border: 1px solid var(--acc-border); display: flex; align-items: center; gap: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .acc-insight-icon {
        width: 40px; height: 40px; border-radius: 12px;
        background: rgba(27,94,59,0.05); color: var(--acc-primary);
        display: flex; align-items: center; justify-content: center; font-size: 16px;
    }

    .acc-insight-content span { display: block; font-size: 11px; color: var(--acc-text-light); text-transform: uppercase; font-weight: 700; }
    .acc-insight-content strong { font-size: 16px; color: var(--acc-text); font-weight: 800; }

    /* Feature Grid */
    .acc-feature-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 24px; }
    
    .acc-feature-card {
        background: var(--acc-card); padding: 16px; border-radius: 20px;
        border: 1px solid var(--acc-border); display: flex; align-items: center; gap: 16px;
        text-decoration: none; position: relative; transition: all 0.3s ease;
    }

    .acc-feature-card.full-width { grid-column: span 2; }

    .acc-feature-card:hover {
        border-color: var(--acc-primary); transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(27, 94, 59, 0.1);
    }

    .acc-feature-icon {
        width: 48px; height: 48px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
    }

    .acc-feature-icon.bell { background: #E0F2FE; color: #0284C7; }
    .acc-feature-icon.target { background: #FEF3C7; color: #D97706; }
    .acc-feature-icon.stats { background: #F0FDF4; color: #16A34A; }

    .acc-feature-info strong { display: block; color: var(--acc-text); font-size: 14px; font-weight: 700; }
    .acc-feature-info p { margin: 0; color: var(--acc-text-light); font-size: 12px; }
    
    .acc-card-arrow { position: absolute; right: 16px; color: var(--acc-border); font-size: 12px; transition: 0.3s; }
    .acc-feature-card:hover .acc-card-arrow { color: var(--acc-primary); transform: translateX(3px); }

    /* Section Card (Form) */
    .acc-section-card {
        background: var(--acc-card); border: 1px solid var(--acc-border);
        border-radius: 24px; padding: 24px; box-shadow: var(--acc-shadow);
    }

    .acc-section-header { margin-bottom: 24px; }
    .acc-section-title { font-size: 18px; font-weight: 800; color: var(--acc-text); margin-bottom: 4px; display: flex; align-items: center; gap: 10px; }
    .acc-section-title i { color: var(--acc-primary); }
    .acc-section-subtitle { font-size: 13px; color: var(--acc-text-light); margin: 0; }

    /* Modern Avatar Upload */
    .acc-avatar-upload-modern {
        display: flex; align-items: center; gap: 20px; margin-bottom: 24px;
        padding: 16px; background: rgba(0,0,0,0.02); border-radius: 20px;
    }

    .acc-avatar-preview-container { position: relative; }
    
    .acc-avatar-preview {
        width: 80px; height: 80px; border-radius: 24px;
        overflow: hidden; background: var(--acc-primary);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .acc-avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
    .acc-avatar-preview span { color: white; font-size: 32px; font-weight: 800; }

    .acc-avatar-edit-trigger {
        position: absolute; bottom: -8px; right: -8px;
        background: var(--acc-primary); color: white;
        width: 28px; height: 28px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; cursor: pointer; border: 2px solid var(--acc-card);
        transition: 0.3s;
    }
    .acc-avatar-edit-trigger:hover { transform: scale(1.1); }

    .btn-modern-sm {
        padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700;
        cursor: pointer; transition: 0.3s; border: 1px solid transparent;
        display: inline-block; text-decoration: none;
    }
    .btn-modern-sm.primary { background: var(--acc-primary); color: white; }
    .btn-modern-sm.danger-outline { background: transparent; color: #DC2626; border-color: #FECACA; }
    .btn-modern-sm.danger-outline:hover { background: #FEF2F2; }

    .acc-upload-hint { display: block; margin-top: 8px; font-size: 11px; color: var(--acc-text-light); }

    /* Modern Form Grid */
    .acc-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
    
    .acc-form-group label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; color: var(--acc-text); }
    .optional-label { color: var(--acc-text-light); font-weight: 400; font-size: 11px; }

    .acc-input-modern { position: relative; }
    .acc-input-modern i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--acc-text-light); font-size: 14px; transition: 0.3s; }
    
    .acc-input-modern input {
        width: 100%; padding: 14px 16px 14px 44px;
        background: var(--acc-bg); border: 1.5px solid var(--acc-border);
        border-radius: 16px; font-size: 14px; color: var(--acc-text);
        font-family: 'Poppins', sans-serif; transition: all 0.3s ease;
    }

    .acc-input-modern input:focus {
        outline: none; border-color: var(--acc-primary); background: var(--acc-card);
        box-shadow: 0 0 0 4px rgba(27, 94, 59, 0.08);
    }
    
    .acc-input-modern input:focus + i { color: var(--acc-primary); }

    .acc-save-btn-modern {
        width: 100%; padding: 16px;
        background: linear-gradient(135deg, var(--acc-primary), var(--acc-primary-light));
        color: white; border: none; border-radius: 18px;
        font-size: 15px; font-weight: 800; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 12px;
        transition: all 0.3s ease; box-shadow: 0 8px 20px -5px rgba(27, 94, 59, 0.4);
    }

    .acc-save-btn-modern:hover {
        transform: translateY(-2px); box-shadow: 0 12px 25px -5px rgba(27, 94, 59, 0.5);
    }
    
    .acc-save-btn-modern i { transition: 0.3s; }
    .acc-save-btn-modern:hover i { transform: translateX(4px); }

    @media (max-width: 600px) {
        .acc-form-grid { grid-template-columns: 1fr; }
        .acc-insight-strip { gap: 8px; }
        .acc-insight-item { padding: 12px; flex-direction: column; text-align: center; }
        .acc-insight-icon { margin-bottom: 4px; }
    }
</style>

<script>
    function previewImage(input) {
        const flag = document.getElementById('remove_profile_picture');
        if (flag) flag.value = '0';
        const preview = document.getElementById('avatarPreview');
        if (!preview) return;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                // Update header avatar too for instant feedback
                const headerAvatar = document.querySelector('.acc-avatar');
                if (headerAvatar) {
                    headerAvatar.innerHTML = '<img src="' + e.target.result + '" class="acc-avatar-img" alt="Preview">';
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function removeProfilePicture() {
        const input = document.getElementById('profile_picture');
        if (input) input.value = '';
        const flag = document.getElementById('remove_profile_picture');
        if (flag) flag.value = '1';
        const preview = document.getElementById('avatarPreview');
        const initial = @json(strtoupper(substr(Auth::user()->username, 0, 1)));
        if (preview) {
            preview.innerHTML = '<span>' + initial + '</span>';
        }
        // Update header avatar too
        const headerAvatar = document.querySelector('.acc-avatar');
        if (headerAvatar) {
            headerAvatar.innerHTML = '<span class="acc-avatar-initial">' + initial + '</span>';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#1B5E3B',
                customClass: {
                    popup: 'rounded-4 border-0',
                    confirmButton: 'btn btn-primary px-4 py-2'
                }
            });
        @endif
    });
</script>
@endsection
