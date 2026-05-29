# Integrasi Android ↔ Laravel (satu domain + FCM)

## 1. Satu domain (APP_URL)

Laravel `APP_URL` harus sama dengan base URL yang dipakai APK.

### Emulator lokal (default)

- Laravel: `APP_URL=http://localhost:8000` atau `http://10.0.2.2:8000`
- Android: biarkan `alkutub.laravel.app.url` **kosong** di `AlKutub/gradle.properties` → otomatis `http://10.0.2.2:8000`

### HP fisik / ngrok / staging

```bash
cd al-kutub
# Opsi A: set APP_URL manual di .env lalu:
./scripts/sync-mobile-from-laravel.sh

# Opsi B: ngrok
ngrok http 8000
./scripts/sync-app-url-from-ngrok.sh   # update .env + Android gradle
```

Rebuild Android setelah sync.

## 2. Satu project Firebase

| File | Project ID |
|------|------------|
| `AlKutub/app/google-services.json` | `project_info.project_id` |
| `al-kutub/storage/app/firebase-auth.json` | `project_id` |
| `AlKutub/gradle.properties` | `alkutub.firebase.project.id` |
| `.env` | `FIREBASE_PROJECT_ID` |

Verifikasi server:

```bash
php artisan fcm:verify
```

## 3. Uji alur FCM (demo)

1. Jalankan Laravel: `php artisan serve`
2. Build & install app (login dengan akun biasa)
3. Pastikan token tersimpan: cek log `FcmTokenManager` atau DB tabel `fcm_tokens`
4. Login admin web → menu broadcast notifikasi → kirim judul + pesan
5. Notifikasi harus muncul di device (topic `all_users` + token per user)

### API cek status (user login)

`GET /api/v1/fcm/status` — response `fcm_ready: true`, `user_has_active_token: true`

### Logout

App memanggil `DELETE /api/v1/fcm/token` sebelum clear session.
