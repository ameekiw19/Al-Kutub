@component('mail::message')
# Verifikasi Email Anda

Halo,

Terima kasih sudah mendaftar di Al-Kutub.

Klik tombol di bawah untuk memverifikasi email Anda:

@component('mail::button', ['url' => $actionUrl])
Verifikasi Email
@endcomponent

Link verifikasi ini berlaku selama 60 menit.

Jika Anda tidak mendaftar di Al-Kutub, silakan abaikan email ini.

Salam,
Tim Al-Kutub
@endcomponent
