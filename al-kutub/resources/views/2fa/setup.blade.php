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
                    <i class="fas fa-lock"></i>
                </div>
            </div>
            <h3 class="acc-name">Setup Two-Factor Auth</h3>
            <p class="acc-email">Tambahkan lapisan keamanan ekstra ke akun Anda</p>
            <div class="acc-badge-container">
                <span class="acc-role-badge tfa-badge-security"><i class="fas fa-shield-alt"></i> Security Setup</span>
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

    <!-- Info Banner -->
    <div class="tfa-info-banner">
        <div class="tfa-info-icon"><i class="fas fa-info-circle"></i></div>
        <div class="tfa-info-content">
            <strong>Apa itu Two-Factor Authentication?</strong>
            <p>2FA menambah keamanan ekstra ke akun Anda. Setelah memasukkan password, Anda perlu memasukkan kode dari aplikasi authenticator.</p>
        </div>
    </div>

    <form action="{{ route('2fa.enable') }}" method="POST">
        @csrf

        <!-- Step 1: QR Code -->
        <div class="acc-section-card glass-card tfa-step-card">
            <div class="tfa-step-indicator">
                <div class="tfa-step-num">1</div>
                <div class="tfa-step-line"></div>
            </div>
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-qrcode"></i> Scan QR Code</h3>
                <p class="acc-section-subtitle">Buka aplikasi authenticator (Google Authenticator, Authy, dll) dan scan QR code di bawah ini.</p>
            </div>

            <div class="tfa-qr-container">
                <div class="tfa-qr-frame">
                    <div class="tfa-qr-corner tfa-qr-tl"></div>
                    <div class="tfa-qr-corner tfa-qr-tr"></div>
                    <div class="tfa-qr-corner tfa-qr-bl"></div>
                    <div class="tfa-qr-corner tfa-qr-br"></div>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($qrCodeUrl) }}" alt="QR Code" class="tfa-qr-img">
                </div>
                <p class="tfa-qr-hint"><i class="fas fa-camera"></i> Arahkan kamera ke QR Code</p>
            </div>

            <div class="tfa-manual-section">
                <div class="tfa-manual-label">
                    <i class="fas fa-keyboard"></i>
                    <span><strong>Tidak bisa scan?</strong> Masukkan kode ini secara manual:</span>
                </div>
                <div class="tfa-secret-row">
                    <code class="tfa-secret-code" id="secretKeyCode">{{ $secretKey }}</code>
                    <button type="button" class="tfa-copy-btn" onclick="copyToClipboard('{{ $secretKey }}')" title="Salin kode">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Step 2: Verification -->
        <div class="acc-section-card glass-card tfa-step-card">
            <div class="tfa-step-indicator">
                <div class="tfa-step-num">2</div>
                <div class="tfa-step-line"></div>
            </div>
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-key"></i> Masukkan Kode Verifikasi</h3>
                <p class="acc-section-subtitle">Masukkan 6-digit kode dari aplikasi authenticator Anda untuk mengkonfirmasi.</p>
            </div>

            <div class="tfa-code-input-group">
                <div class="acc-input-modern tfa-otp-input-wrap">
                    <i class="fas fa-shield-alt"></i>
                    <input type="text" id="code" name="code" placeholder="000000" maxlength="6" pattern="[0-9]{6}" required autocomplete="one-time-code" class="tfa-otp-input">
                </div>
                <small class="tfa-input-hint"><i class="fas fa-info-circle"></i> Masukkan 6-digit kode dari aplikasi authenticator</small>
            </div>
        </div>

        <!-- Step 3: Backup Codes -->
        <div class="acc-section-card glass-card tfa-step-card">
            <div class="tfa-step-indicator">
                <div class="tfa-step-num">3</div>
            </div>
            <div class="acc-section-header">
                <h3 class="acc-section-title"><i class="fas fa-save"></i> Simpan Backup Codes</h3>
                <p class="acc-section-subtitle">Backup codes digunakan sebagai cadangan jika Anda kehilangan akses ke authenticator.</p>
            </div>

            <div class="tfa-toast tfa-toast-warning" style="margin-bottom: 16px;">
                <div class="tfa-toast-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="tfa-toast-body">
                    <strong>Penting!</strong>
                    <p>Simpan backup codes ini di tempat aman. Setiap kode hanya bisa digunakan satu kali.</p>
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

            <label class="tfa-confirm-check">
                <input type="checkbox" id="backup_saved" required>
                <span class="tfa-check-mark"><i class="fas fa-check"></i></span>
                <span class="tfa-check-label">Saya telah menyimpan backup codes di tempat yang aman</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="acc-save-btn-modern tfa-submit-btn">
            <span><i class="fas fa-shield-alt"></i> Aktifkan Two-Factor Authentication</span>
            <i class="fas fa-arrow-right"></i>
        </button>
    </form>
</div>

<style>
    /* ============================================
       2FA Setup — Aligned with AccountUser.blade.php
       Design System (acc-* + glass-card patterns)
       ============================================ */

    /* Shield Avatar for 2FA */
    .tfa-avatar-shield {
        background: linear-gradient(135deg, var(--acc-primary, #1B5E3B), var(--acc-primary-light, #2D8A5B)) !important;
        color: white !important;
    }
    .tfa-avatar-shield i {
        font-size: 36px;
        color: rgba(255,255,255,0.9);
    }

    .tfa-badge-security {
        background: rgba(200, 169, 81, 0.12) !important;
        color: var(--acc-gold, #C8A951) !important;
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
    }
    .tfa-badge-security i { font-size: 10px; }

    /* Toast Notifications */
    .tfa-toast {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 20px;
        border-radius: 20px;
        margin-bottom: 16px;
        border: 1px solid transparent;
        animation: slideDown 0.4s var(--ease-out-expo, cubic-bezier(0.16, 1, 0.3, 1));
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

    .tfa-toast-error {
        background: #FEF2F2; border-color: #FECACA; color: #991B1B;
    }
    .tfa-toast-error .tfa-toast-icon { background: #FEE2E2; color: #DC2626; }

    .tfa-toast-success {
        background: #F0FDF4; border-color: #BBF7D0; color: #166534;
    }
    .tfa-toast-success .tfa-toast-icon { background: #DCFCE7; color: #16A34A; }

    .tfa-toast-warning {
        background: #FFFBEB; border-color: #FDE68A; color: #92400E;
    }
    .tfa-toast-warning .tfa-toast-icon { background: #FEF3C7; color: #D97706; }

    body.dark-mode .tfa-toast-error { background: rgba(239,68,68,0.08); border-color: rgba(239,68,68,0.15); color: #FCA5A5; }
    body.dark-mode .tfa-toast-success { background: rgba(22,163,74,0.08); border-color: rgba(22,163,74,0.15); color: #86EFAC; }
    body.dark-mode .tfa-toast-warning { background: rgba(217,119,6,0.08); border-color: rgba(217,119,6,0.15); color: #FCD34D; }

    /* Info Banner */
    .tfa-info-banner {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 20px;
        background: var(--acc-card, #fff);
        border: 1px solid var(--acc-border, #E2E8F0);
        border-radius: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .tfa-info-icon {
        width: 44px; height: 44px; border-radius: 14px;
        background: rgba(27, 94, 59, 0.08); color: var(--acc-primary, #1B5E3B);
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .tfa-info-content strong { display: block; font-size: 14px; font-weight: 700; color: var(--acc-text, #1E293B); margin-bottom: 4px; }
    .tfa-info-content p { margin: 0; font-size: 13px; color: var(--acc-text-light, #64748B); line-height: 1.6; }

    /* Step Cards (extends acc-section-card) */
    .tfa-step-card {
        position: relative;
        margin-bottom: 20px;
        padding-left: 24px;
    }
    .tfa-step-indicator {
        position: absolute;
        top: 24px;
        left: -12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        z-index: 2;
    }
    .tfa-step-num {
        width: 28px; height: 28px; border-radius: 50%;
        background: linear-gradient(135deg, var(--acc-primary, #1B5E3B), var(--acc-primary-light, #2D8A5B));
        color: white; font-size: 13px; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 10px rgba(27, 94, 59, 0.3);
    }
    .tfa-step-line {
        width: 2px;
        height: calc(100% + 20px);
        background: linear-gradient(to bottom, var(--acc-primary, #1B5E3B), transparent);
        margin-top: 8px;
        opacity: 0.2;
    }

    /* QR Code Section */
    .tfa-qr-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 24px 0;
    }
    .tfa-qr-frame {
        position: relative;
        padding: 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        border: 1px solid var(--acc-border, #E2E8F0);
    }
    body.dark-mode .tfa-qr-frame { background: #F8FAFC; }

    .tfa-qr-corner {
        position: absolute; width: 20px; height: 20px;
        border-color: var(--acc-primary, #1B5E3B); border-style: solid; border-width: 0;
    }
    .tfa-qr-tl { top: -2px; left: -2px; border-top-width: 3px; border-left-width: 3px; border-top-left-radius: 10px; }
    .tfa-qr-tr { top: -2px; right: -2px; border-top-width: 3px; border-right-width: 3px; border-top-right-radius: 10px; }
    .tfa-qr-bl { bottom: -2px; left: -2px; border-bottom-width: 3px; border-left-width: 3px; border-bottom-left-radius: 10px; }
    .tfa-qr-br { bottom: -2px; right: -2px; border-bottom-width: 3px; border-right-width: 3px; border-bottom-right-radius: 10px; }

    .tfa-qr-img {
        display: block;
        border-radius: 8px;
    }
    .tfa-qr-hint {
        margin-top: 14px;
        font-size: 12px;
        color: var(--acc-text-light, #64748B);
        display: flex; align-items: center; gap: 6px;
    }

    /* Manual Entry */
    .tfa-manual-section {
        background: rgba(0,0,0,0.02);
        padding: 16px 18px;
        border-radius: 16px;
        margin-top: 8px;
        border: 1px dashed var(--acc-border, #E2E8F0);
    }
    body.dark-mode .tfa-manual-section { background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.08); }

    .tfa-manual-label {
        display: flex; align-items: center; gap: 8px;
        font-size: 13px; color: var(--acc-text-light, #64748B); margin-bottom: 10px;
    }
    .tfa-manual-label i { color: var(--acc-primary, #1B5E3B); font-size: 14px; }

    .tfa-secret-row {
        display: flex; align-items: center; gap: 10px;
    }
    .tfa-secret-code {
        flex: 1;
        background: var(--acc-card, #fff);
        padding: 12px 16px;
        border-radius: 14px;
        font-family: 'Courier New', Courier, monospace;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        color: var(--acc-text, #1E293B);
        border: 1.5px solid var(--acc-border, #E2E8F0);
        word-break: break-all;
        user-select: all;
    }
    .tfa-copy-btn {
        width: 44px; height: 44px; border-radius: 14px;
        background: linear-gradient(135deg, var(--acc-primary, #1B5E3B), var(--acc-primary-light, #2D8A5B));
        color: white; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(27, 94, 59, 0.2);
    }
    .tfa-copy-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(27, 94, 59, 0.3);
    }
    .tfa-copy-btn:active { transform: translateY(0); }

    /* OTP Code Input */
    .tfa-code-input-group { max-width: 320px; }
    .tfa-otp-input-wrap {
        position: relative;
    }
    .tfa-otp-input-wrap i {
        position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
        color: var(--acc-text-light, #64748B); font-size: 16px; transition: 0.3s; z-index: 1;
    }
    .tfa-otp-input {
        width: 100%;
        padding: 16px 20px 16px 48px;
        background: var(--acc-bg, #F8FAFC);
        border: 1.5px solid var(--acc-border, #E2E8F0);
        border-radius: 16px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 6px;
        text-align: center;
        color: var(--acc-text, #1E293B);
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s ease;
    }
    .tfa-otp-input:focus {
        outline: none;
        border-color: var(--acc-primary, #1B5E3B);
        background: var(--acc-card, #fff);
        box-shadow: 0 0 0 4px rgba(27, 94, 59, 0.08);
    }
    .tfa-otp-input:focus + i,
    .tfa-otp-input-wrap:focus-within i { color: var(--acc-primary, #1B5E3B); }

    .tfa-otp-input::placeholder {
        color: var(--acc-text-light, #64748B);
        opacity: 0.35;
        font-weight: 400;
        letter-spacing: 4px;
    }
    .tfa-input-hint {
        display: block;
        margin-top: 10px;
        font-size: 12px;
        color: var(--acc-text-light, #64748B);
    }
    .tfa-input-hint i { margin-right: 4px; }

    /* Backup Codes Grid */
    .tfa-backup-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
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
        background: rgba(200, 169, 81, 0.15);
        color: var(--acc-gold, #C8A951);
        display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 800; flex-shrink: 0;
    }
    .tfa-backup-code {
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700; font-size: 14px; letter-spacing: 1px;
        color: var(--acc-text, #1E293B);
    }

    /* Checkbox - Custom styled */
    .tfa-confirm-check {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 16px;
        background: rgba(0,0,0,0.02);
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        user-select: none;
    }
    body.dark-mode .tfa-confirm-check { background: rgba(255,255,255,0.03); }
    .tfa-confirm-check:hover { background: rgba(27, 94, 59, 0.04); }

    .tfa-confirm-check input[type="checkbox"] {
        position: absolute; opacity: 0; width: 0; height: 0;
    }
    .tfa-check-mark {
        width: 22px; height: 22px; border-radius: 8px;
        border: 2px solid var(--acc-border, #E2E8F0);
        display: flex; align-items: center; justify-content: center;
        transition: all 0.3s ease; flex-shrink: 0;
        font-size: 11px; color: transparent;
    }
    .tfa-confirm-check input:checked ~ .tfa-check-mark {
        background: var(--acc-primary, #1B5E3B);
        border-color: var(--acc-primary, #1B5E3B);
        color: white;
    }
    .tfa-check-label {
        font-size: 14px; font-weight: 500;
        color: var(--acc-text, #1E293B);
    }

    /* Submit Button */
    .tfa-submit-btn {
        margin-top: 4px;
        margin-bottom: 20px;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .tfa-step-indicator { display: none; }
        .tfa-step-card { padding-left: 24px; }
        .tfa-backup-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
        .tfa-backup-item { padding: 10px 12px; }
        .tfa-secret-code { font-size: 11px; letter-spacing: 1px; }
    }
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        const btn = document.querySelector('.tfa-copy-btn');
        btn.innerHTML = '<i class="fas fa-check"></i>';
        btn.style.background = '#16A34A';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-copy"></i>';
            btn.style.background = '';
        }, 2000);

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success', title: 'Disalin!',
                text: 'Secret key berhasil disalin ke clipboard',
                timer: 1500, showConfirmButton: false,
                toast: true, position: 'top-end',
                customClass: { popup: 'rounded-4 border-0' }
            });
        }
    });
}

document.getElementById('code').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '').substring(0, 6);
});
</script>
@endsection
