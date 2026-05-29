# Requirements: UI Fixes & Google Sign-In

## Overview
Perbaikan 3 masalah utama di app Al-Kutub Android:
1. Warna navbar (BottomNav) hilang/tidak terlihat
2. Loading screen tidak ada animasi
3. Google Sign-In error `redirect_uri_mismatch`

---

## Requirement 1: Fix Navbar Colors

### User Story
Sebagai pengguna, saya ingin melihat navbar dengan warna yang jelas sehingga saya tahu tab mana yang sedang aktif.

### Acceptance Criteria
- [ ] Tab aktif menampilkan icon dan label berwarna hijau gelap (#1B5E3B) yang konsisten dengan tema app
- [ ] Tab aktif memiliki background highlight yang terlihat jelas
- [ ] Tab tidak aktif menampilkan icon dan label berwarna abu-abu (#8B8070 atau Slate600)
- [ ] Animasi transisi warna saat berpindah tab berjalan smooth
- [ ] Icon tab aktif sedikit lebih besar dari tab tidak aktif (scale animation)

---

## Requirement 2: Loading Screen Animation

### User Story
Sebagai pengguna, saya ingin melihat animasi yang menarik saat app pertama kali dibuka sehingga pengalaman lebih baik.

### Acceptance Criteria
- [ ] Logo Al-Kutub muncul dengan animasi fade-in + scale-up
- [ ] Teks "Al-Kutub" muncul dengan animasi slide-in dari bawah setelah logo
- [ ] Teks tagline "Plat Form Kitab Ulama Digital" muncul setelah nama app
- [ ] Background menggunakan gradient hijau tema app (#1B5E3B → #2D7A52)
- [ ] Total durasi animasi ~2 detik sebelum transisi ke layar utama
- [ ] Animasi berjalan smooth tanpa jank

---

## Requirement 3: Fix Google Sign-In

### User Story
Sebagai pengguna, saya ingin bisa login menggunakan akun Google saya tanpa error.

### Acceptance Criteria
- [ ] Tombol "Masuk dengan Google" tersedia di LoginScreen
- [ ] Menekan tombol membuka Google account picker (native Android, bukan browser)
- [ ] Setelah memilih akun Google, app mengirim `id_token` ke backend Laravel
- [ ] Backend memvalidasi token dan mengembalikan session token
- [ ] User berhasil masuk dan diarahkan ke HomeScreen
- [ ] Error ditampilkan dengan pesan yang jelas jika login gagal
- [ ] Loading state ditampilkan selama proses login berlangsung
- [ ] Tombol Google mengikuti desain Material Design dengan logo Google resmi
