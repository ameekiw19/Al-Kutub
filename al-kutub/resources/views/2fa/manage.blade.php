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
                <div class="acc-avatar tfa-avatar-shield">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="acc-avatar-badge">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <h3 class="acc-name">Two-Factor Auth</h3>
            <p class="acc-email">Kelola keamanan ekstra akun Anda</p>
            <div class="acc-badge-container">
                @if($twoFactor && $twoFactor->is_enabled)
                    <span class="acc-role-badge tfa-badge-active"><i class="fas fa-check-circle"></i> 2FA Aktif</span>
                @else
                    <span class="acc-role-badge tfa-badge-inactive"><i class="fas fa-exclamation-triangle"></i> 2FA Nonaktif</span>
                @endif
            </div>
        </div>
        <div class="acc-quick-actions">
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('account.edit') }}" class="acc-action-btn glass-btn success w-100">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('home') }}" class="acc-action-btn glass-btn warning w-100">
                        <i class="fas fa-home"></i> Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('error'))
        <div class="tfa-toast tfa-toast-error">
            <div class="tfa-toast-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="tfa-toast-body">
                <strong>Gagal</strong>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif
    @if (session('success'))
        <div class="tfa-toast tfa-toast-success">
            <div class="tfa-toast-icon"><i class="fas fa-check-circle"></i></div>
            <div class="tfa-toast-body">
                <strong>Berhasil</strong>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Insight Strip: 2FA Status -->
    <div class="acc-insight-strip tfa-insight-strip">
        <div class="acc-insight-item">
            <div class="acc-insight-icon tfa-insight-status"><i class="fas fa-shield-alt"></i></div>
            <div class="acc-insight-content">
                <span>Status</span>
                <strong class="{{ $twoFactor && $twoFactor->is_enabled ? 'tfa-text-active' : 'tfa-text-inactive' }}">
                    {{ $twoFactor && $twoFactor->is_enabled ? 'Aktif' : 'Nonaktif' }}
                </strong>
            </div>
        </div>
        <div class="acc-insight-item">
            <div class="acc-insight-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="acc-insight-content">
                <span>Diaktifkan</span>
                <strong>{{ $twoFactor->enabled_at ? $twoFactor->enabled_at->format('d M Y') : '-' }}</strong>
            </div>
        </div>
        <div class="acc-insight-item">
            <div class="acc-insight-icon"><i class="fas fa-clock"></i></div>
            <div class="acc-insight-content">
                <span>Terakhir Digunakan</span>
                <strong>{{ $twoFactor->last_used_at ? $twoFactor->last_used_at->format('d M Y') : 'Belum' }}</strong>
            </div>
        </div>
    </div>

    @if($twoFactor && $twoFactor->is_enabled)
        @php
            $backupCodes = $twoFactor->backup_codes ?? [];
        @endphp

        <!-- Backup Codes Section -->
        <div class="acc-section-card glass-card">
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-key"></i> Backup Codes</h3>
                <p class="acc-section-subtitle">Gunakan backup code jika Anda kehilangan akses ke aplikasi authenticator.</p>
            </div>

            <div class="tfa-info-banner" style="margin-bottom: 16px;">
                <div class="tfa-info-icon"><i class="fas fa-info-circle"></i></div>
                <div class="tfa-info-content">
                    <strong>Tentang Backup Codes</strong>
                    <p>Backup codes adalah kode 8-digit yang bisa digunakan satu kali sebagai pengganti kode dari authenticator.</p>
                </div>
            </div>

            <div class="tfa-backup-grid">
                @foreach($backupCodes as $index => $code)
                    <div class="tfa-backup-item">
                        <span class="tfa-backup-num">{{ $index + 1 }}</span>
                        <span class="tfa-backup-code">{{ $code }}</span>
                    </div>
                @endforeach
            </div>

            <div class="tfa-actions-row">
                <button type="button" class="tfa-action-btn tfa-btn-download" onclick="downloadBackupCodes()">
                    <i class="fas fa-download"></i> Download
                </button>
                <form action="{{ route('2fa.regenerate-backup-codes') }}" method="POST" style="flex:1;" id="regenForm">
                    @csrf
                    <input type="hidden" name="password" id="regenPassword">
                    <button type="button" class="tfa-action-btn tfa-btn-regen" onclick="confirmRegenerate()">
                        <i class="fas fa-sync-alt"></i> Generate Ulang
                    </button>
                </form>
            </div>
        </div>

        <!-- Security Tips -->
        <div class="acc-section-card glass-card">
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-lightbulb"></i> Tips Keamanan</h3>
                <p class="acc-section-subtitle">Praktik terbaik untuk menjaga keamanan akun Anda.</p>
            </div>

            <div class="tfa-tips-grid">
                <div class="tfa-tip-card">
                    <div class="tfa-tip-icon"><i class="fas fa-lock"></i></div>
                    <span>Simpan backup codes di tempat yang aman dan terpisah</span>
                </div>
                <div class="tfa-tip-card">
                    <div class="tfa-tip-icon"><i class="fas fa-mobile-alt"></i></div>
                    <span>Gunakan aplikasi authenticator yang terpercaya</span>
                </div>
                <div class="tfa-tip-card">
                    <div class="tfa-tip-icon"><i class="fas fa-sync"></i></div>
                    <span>Perbarui backup codes jika dicurigai bocor</span>
                </div>
                <div class="tfa-tip-card">
                    <div class="tfa-tip-icon"><i class="fas fa-globe"></i></div>
                    <span>Enable 2FA di semua akun penting Anda</span>
                </div>
            </div>
        </div>

        <!-- Danger Zone: Disable 2FA -->
        <div class="acc-section-card glass-card tfa-danger-card">
            <div class="acc-section-header">
                <h3 class="acc-section-title tfa-danger-title"><i class="fas fa-exclamation-triangle"></i> Zona Bahaya</h3>
                <p class="acc-section-subtitle">Menonaktifkan 2FA akan mengurangi keamanan akun Anda secara signifikan.</p>
            </div>

            <div class="tfa-toast tfa-toast-warning" style="margin-bottom: 16px;">
                <div class="tfa-toast-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="tfa-toast-body">
                    <strong>Peringatan</strong>
                    <p>Akun Anda akan lebih rentan terhadap akses tidak sah jika 2FA dinonaktifkan.</p>
                </div>
            </div>

            <button type="button" class="tfa-action-btn tfa-btn-danger" id="btnShowDisable">
                <i class="fas fa-times-circle"></i> Nonaktifkan Two-Factor Authentication
            </button>

            <!-- Inline Disable Form -->
            <div id="disableFormWrap" class="tfa-disable-form" style="display:none;">
                <form action="{{ route('2fa.disable') }}" method="POST">
                    @csrf
                    <div class="acc-form-grid" style="grid-template-columns: 1fr;">
                        <div class="acc-form-group">
                            <label>Password Akun</label>
                            <div class="acc-input-modern">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" required placeholder="Masukkan password Anda">
                            </div>
                        </div>
                        <div class="acc-form-group">
                            <label>Kode 2FA</label>
                            <div class="acc-input-modern">
                                <i class="fas fa-shield-alt"></i>
                                <input type="text" name="code" placeholder="000000" maxlength="6" pattern="[0-9]{6}" required autocomplete="one-time-code" style="letter-spacing: 3px; font-weight: 700;">
                            </div>
                        </div>
                    </div>
                    <div class="tfa-actions-row">
                        <button type="button" class="tfa-action-btn tfa-btn-cancel" onclick="document.getElementById('disableFormWrap').style.display='none'; document.getElementById('btnShowDisable').style.display='flex';">
                            <i class="fas fa-arrow-left"></i> Batal
                        </button>
                        <button type="submit" class="tfa-action-btn tfa-btn-danger">
                            <i class="fas fa-times-circle"></i> Nonaktifkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <!-- Enable 2FA CTA -->
        <div class="acc-section-card glass-card">
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-shield-alt"></i> Aktifkan Two-Factor Authentication</h3>
                <p class="acc-section-subtitle">Lindungi akun Anda dengan keamanan ekstra. 2FA membutuhkan kode dari aplikasi authenticator selain password.</p>
            </div>

            <a href="{{ route('2fa.setup') }}" class="acc-save-btn-modern" style="text-decoration:none;">
                <span><i class="fas fa-shield-alt"></i> Mulai Setup 2FA</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    @endif
</div>

<style>
    /* ============================================
       2FA Manage — Aligned with AccountUser Design
       ============================================ */

    .tfa-avatar-shield {
        background: linear-gradient(135deg, var(--acc-primary, #1B5E3B), var(--acc-primary-light, #2D8A5B)) !important;
        color: white !important;
    }
    .tfa-avatar-shield i { font-size: 36px; color: rgba(255,255,255,0.9); }

    .tfa-badge-active {
        background: rgba(22, 163, 74, 0.1) !important;
        color: #16A34A !important;
        display: inline-flex !important; align-items: center; gap: 6px;
    }
    .tfa-badge-inactive {
        background: rgba(217, 119, 6, 0.1) !important;
        color: #D97706 !important;
        display: inline-flex !important; align-items: center; gap: 6px;
    }
    .tfa-badge-active i, .tfa-badge-inactive i { font-size: 10px; }

    .tfa-text-active { color: #16A34A !important; }
    .tfa-text-inactive { color: #D97706 !important; }

    /* Insight strip adjustments */
    .tfa-insight-strip { grid-template-columns: repeat(3, 1fr); }
    .tfa-insight-status { background: rgba(27, 94, 59, 0.08) !important; color: var(--acc-primary, #1B5E3B) !important; }

    /* Toast Notifications */
    .tfa-toast {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 16px 20px; border-radius: 20px; margin-bottom: 16px;
        border: 1px solid transparent;
        animation: slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .tfa-toast-icon {
        width: 36px; height: 36px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .tfa-toast-body strong { display: block; font-size: 14px; font-weight: 700; margin-bottom: 2px; }
    .tfa-toast-body p { margin: 0; font-size: 13px; opacity: 0.85; }

    .tfa-toast-error { background: #FEF2F2; border-color: #FECACA; color: #991B1B; }
    .tfa-toast-error .tfa-toast-icon { background: #FEE2E2; color: #DC2626; }
    .tfa-toast-success { background: #F0FDF4; border-color: #BBF7D0; color: #166534; }
    .tfa-toast-success .tfa-toast-icon { background: #DCFCE7; color: #16A34A; }
    .tfa-toast-warning { background: #FFFBEB; border-color: #FDE68A; color: #92400E; }
    .tfa-toast-warning .tfa-toast-icon { background: #FEF3C7; color: #D97706; }

    body.dark-mode .tfa-toast-error { background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.15); color: #FCA5A5; }
    body.dark-mode .tfa-toast-success { background: rgba(22,163,74,0.08); border-color: rgba(22,163,74,0.15); color: #86EFAC; }
    body.dark-mode .tfa-toast-warning { background: rgba(217,119,6,0.08); border-color: rgba(217,119,6,0.15); color: #FCD34D; }

    /* Info Banner */
    .tfa-info-banner {
        display: flex; align-items: flex-start; gap: 16px;
        padding: 16px 18px; background: var(--acc-card, #fff);
        border: 1px solid var(--acc-border, #E2E8F0);
        border-radius: 16px;
    }
    .tfa-info-icon {
        width: 40px; height: 40px; border-radius: 12px;
        background: rgba(27, 94, 59, 0.08); color: var(--acc-primary, #1B5E3B);
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
    }
    .tfa-info-content strong { display: block; font-size: 13px; font-weight: 700; color: var(--acc-text, #1E293B); margin-bottom: 2px; }
    .tfa-info-content p { margin: 0; font-size: 12px; color: var(--acc-text-light, #64748B); line-height: 1.6; }

    /* Backup Codes Grid */
    .tfa-backup-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 10px; margin-bottom: 20px;
    }
    .tfa-backup-item {
        display: flex; align-items: center; gap: 12px;
        background: var(--acc-bg, #F8FAFC);
        border: 1px solid var(--acc-border, #E2E8F0);
        border-radius: 14px; padding: 12px 14px;
        transition: all 0.3s ease;
    }
    .tfa-backup-item:hover {
        border-color: var(--acc-gold, #C8A951);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(200, 169, 81, 0.1);
        background: var(--acc-card, #fff);
    }
    .tfa-backup-num {
        width: 26px; height: 26px; border-radius: 50%;
        background: rgba(200, 169, 81, 0.15); color: var(--acc-gold, #C8A951);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 800; flex-shrink: 0;
    }
    .tfa-backup-code {
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700; font-size: 14px; letter-spacing: 1px;
        color: var(--acc-text, #1E293B);
    }

    /* Action Buttons Row */
    .tfa-actions-row {
        display: flex; gap: 12px; margin-top: 16px;
    }
    .tfa-action-btn {
        flex: 1; padding: 14px 20px; border-radius: 16px;
        font-size: 14px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.3s ease; border: none;
        font-family: 'Poppins', sans-serif;
    }
    .tfa-btn-download {
        background: rgba(27, 94, 59, 0.08); color: var(--acc-primary, #1B5E3B);
        border: 1px solid rgba(27, 94, 59, 0.15);
    }
    .tfa-btn-download:hover {
        background: var(--acc-primary, #1B5E3B); color: white;
        transform: translateY(-2px); box-shadow: 0 4px 12px rgba(27, 94, 59, 0.2);
    }
    .tfa-btn-regen {
        width: 100%;
        background: rgba(200, 169, 81, 0.08); color: var(--acc-gold, #C8A951);
        border: 1px solid rgba(200, 169, 81, 0.15);
    }
    .tfa-btn-regen:hover {
        background: var(--acc-gold, #C8A951); color: white;
        transform: translateY(-2px); box-shadow: 0 4px 12px rgba(200, 169, 81, 0.2);
    }
    .tfa-btn-danger {
        width: 100%;
        background: rgba(239, 68, 68, 0.08); color: #DC2626;
        border: 1px solid rgba(239, 68, 68, 0.15);
    }
    .tfa-btn-danger:hover {
        background: #DC2626; color: white;
        transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }
    .tfa-btn-cancel {
        background: var(--acc-bg, #F8FAFC); color: var(--acc-text-light, #64748B);
        border: 1px solid var(--acc-border, #E2E8F0);
    }
    .tfa-btn-cancel:hover {
        background: var(--acc-card, #fff); color: var(--acc-text, #1E293B);
        transform: translateY(-2px);
    }

    /* Tips Grid */
    .tfa-tips-grid { display: flex; flex-direction: column; gap: 10px; }
    .tfa-tip-card {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 16px;
        background: var(--acc-bg, #F8FAFC);
        border: 1px solid var(--acc-border, #E2E8F0);
        border-radius: 14px;
        font-size: 14px; color: var(--acc-text, #1E293B);
        transition: all 0.3s ease;
    }
    .tfa-tip-card:hover {
        border-color: var(--acc-primary, #1B5E3B);
        transform: translateX(4px);
    }
    .tfa-tip-icon {
        width: 36px; height: 36px; border-radius: 10px;
        background: rgba(27, 94, 59, 0.08); color: var(--acc-primary, #1B5E3B);
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }

    /* Danger Card */
    .tfa-danger-card {
        border-color: rgba(239, 68, 68, 0.15) !important;
    }
    .tfa-danger-title { color: #DC2626 !important; }
    .tfa-danger-title i { color: #DC2626 !important; }

    /* Disable Form */
    .tfa-disable-form {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--acc-border, #E2E8F0);
        animation: slideDown 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Responsive */
    @media (max-width: 600px) {
        .tfa-insight-strip { grid-template-columns: 1fr !important; }
        .tfa-actions-row { flex-direction: column; }
        .tfa-backup-grid { grid-template-columns: 1fr 1fr; }
    }
</style>

<script>
document.getElementById('btnShowDisable')?.addEventListener('click', function() {
    document.getElementById('disableFormWrap').style.display = 'block';
    this.style.display = 'none';
});

function confirmRegenerate() {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Generate Ulang Backup Codes?',
            text: 'Kode backup lama akan dihapus dan tidak dapat digunakan lagi.',
            icon: 'warning',
            input: 'password',
            inputPlaceholder: 'Masukkan password Anda',
            inputAttributes: { autocomplete: 'current-password' },
            showCancelButton: true,
            confirmButtonText: 'Generate Ulang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#C8A951',
            cancelButtonColor: '#64748B',
            customClass: { popup: 'rounded-4 border-0' }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                document.getElementById('regenPassword').value = result.value;
                document.getElementById('regenForm').submit();
            }
        });
    } else {
        if (confirm('Generate ulang backup codes? Kode lama tidak akan berlaku lagi.')) {
            const pw = prompt('Masukkan password Anda:');
            if (pw) {
                document.getElementById('regenPassword').value = pw;
                document.getElementById('regenForm').submit();
            }
        }
    }
}

@if($twoFactor && $twoFactor->is_enabled)
function downloadBackupCodes() {
    const codes = [
        @foreach($backupCodes as $index => $code)
            '{{ $index + 1 }}. {{ $code }}',
        @endforeach
    ];

    const text = '════════════════════════════════\n' +
                 '   Al-Kutub Backup Codes\n' +
                 '════════════════════════════════\n\n' +
                 'Generated: ' + new Date().toLocaleString() + '\n' +
                 'User: {{ Auth::user()->email }}\n\n' +
                 codes.join('\n') + '\n\n' +
                 '────────────────────────────────\n' +
                 'PENTING: Simpan file ini di tempat\n' +
                 'yang aman. Setiap kode hanya bisa\n' +
                 'digunakan satu kali.\n' +
                 '════════════════════════════════';

    const blob = new Blob([text], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'alkutub-backup-codes.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success', title: 'Berhasil!',
            text: 'Backup codes berhasil didownload',
            timer: 1500, showConfirmButton: false,
            toast: true, position: 'top-end'
        });
    }
}
@endif
</script>
@endsection
