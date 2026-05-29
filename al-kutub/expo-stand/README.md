# Stand Expo Al-Kutub

Paket materi pameran untuk booth / stan project **Al-Kutub** (web Laravel + Android).

**Pengembang:** Amir Syahid Al Zagi · 3 Ulya Salafiyyah / 12 SMA · Jurusan Pemrograman

Konten poster mengacu pada dokumen proyek (§1.1–1.6).

## Isi folder (utama: 2 halaman)

| File | Isi |
|------|-----|
| **`halaman-1-profil-projek.html`** | Judul, tema, pengembang, §1.1–1.5 |
| **`halaman-2-fitur.html`** | §1.6 fitur tersedia + rencana |
| `index.html` | Menu ke dua halaman |
| `stand-backdrop.html` | Opsional — banner roll-up |

File `poster-1` … `poster-4` masih ada jika ingin versi terpisah per panel.

## Cara pakai

1. Buka `index.html` di browser (Chrome/Edge).
2. Klik poster yang ingin dicetak → **Ctrl+P** / **Cmd+P**.
3. Pilih **Save as PDF** atau printer banner.
4. Untuk roll-up: buka `stand-backdrop.html`, set kustom 80×200 cm di dialog cetak.

## Susunan stan (2 halaman)

```
        [ stand-backdrop — opsional ]
      [ Halaman 1 ]    [ Halaman 2 ]
        [ laptop + HP demo ]
```

## Demo live

- Web: `php artisan serve` → `http://localhost:8000`
- Android: APK debug, backend `10.0.2.2:8000` (emulator) atau sync URL ngrok

Dokumentasi integrasi: `docs/INTEGRASI_ANDROID.md`
