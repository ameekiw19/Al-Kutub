# Requirements Document

## Introduction

Fitur ini menambahkan dukungan filter bahasa Inggris pada daftar kitab (buku) di layar Katalog aplikasi Android AlKutub. Saat ini, filter bahasa hanya mendukung "Indonesia" dan "Arab". Pengguna ingin dapat menyaring daftar kitab berdasarkan bahasa Inggris, sehingga kitab-kitab berbahasa Inggris dapat ditemukan dengan mudah.

Fitur ini mencakup:
1. Penambahan opsi "Inggris" pada chip filter bahasa di layar Katalog
2. Normalisasi nilai bahasa Inggris agar sesuai dengan parameter API backend
3. Pembaruan tampilan label filter yang aktif
4. Persistensi state filter bahasa Inggris selama sesi navigasi

## Glossary

- **KatalogScreen**: Layar utama yang menampilkan daftar kitab beserta filter kategori, bahasa, dan pengurutan
- **KatalogViewModel**: ViewModel yang mengelola state dan logika bisnis layar Katalog
- **Language_Filter**: Komponen UI berupa chip yang dapat dipilih pengguna untuk menyaring kitab berdasarkan bahasa
- **Filter_Chip**: Elemen UI berbentuk pill/chip yang merepresentasikan satu opsi filter bahasa
- **API_Filter**: Parameter query yang dikirim ke endpoint `katalog/filter` untuk menyaring data di sisi server
- **Bahasa_Value**: Nilai string bahasa yang dikirim ke API (contoh: "indonesia", "arab", "english")
- **normalizeLanguage**: Fungsi di KatalogViewModel yang mengonversi label bahasa tampilan menjadi nilai API
- **LANGUAGE_FILTERS**: Konstanta daftar bahasa default di KatalogViewModel
- **KatalogRepository**: Repository yang menangani pemanggilan API katalog
- **Semua**: Label filter yang berarti tidak ada filter bahasa aktif (menampilkan semua bahasa)

## Requirements

### Requirement 1: Tampilan Opsi Filter Bahasa Inggris

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin melihat opsi filter "Inggris" pada daftar chip bahasa di layar Katalog, sehingga saya dapat memilihnya untuk menyaring kitab berbahasa Inggris.

#### Acceptance Criteria

1. THE KatalogScreen SHALL menampilkan chip filter dengan label "Inggris" pada baris filter bahasa di layar Katalog
2. WHEN pengguna membuka layar Katalog, THE KatalogScreen SHALL menampilkan chip filter bahasa dalam urutan: "Semua", "Indonesia", "Arab", "Inggris", diikuti bahasa lain yang tersedia dari API
3. WHEN chip "Inggris" belum dipilih, THE Language_Filter SHALL menampilkan chip "Inggris" dengan tampilan tidak aktif (background putih, border abu-abu)
4. WHEN chip "Inggris" dipilih, THE Language_Filter SHALL menampilkan chip "Inggris" dengan tampilan aktif (background emas/gold, teks putih) dan tampilan aktif hanya diterapkan ketika chip tersebut benar-benar dipilih
5. WHEN chip "Semua" dipilih, THE KatalogScreen SHALL menampilkan chip "Semua" dalam keadaan aktif dan chip bahasa spesifik lainnya (termasuk "Inggris") dalam keadaan tidak aktif

### Requirement 2: Fungsionalitas Filter Bahasa Inggris

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin memilih filter "Inggris" untuk menyaring daftar kitab sehingga hanya kitab berbahasa Inggris yang ditampilkan.

#### Acceptance Criteria

1. WHEN pengguna mengetuk chip "Inggris", THE KatalogViewModel SHALL memperbarui `selectedLanguage` menjadi "Inggris"
2. WHEN `selectedLanguage` bernilai "Inggris", THE KatalogViewModel SHALL mengirim parameter `bahasa` dengan nilai yang sesuai ke API endpoint `katalog/filter`
3. WHEN filter "Inggris" aktif, THE KatalogScreen SHALL menampilkan hanya kitab yang memiliki field `bahasa` bernilai bahasa Inggris
4. WHEN pengguna mengetuk chip "Semua" setelah filter "Inggris" aktif, THE KatalogViewModel SHALL menghapus filter bahasa dan menampilkan semua kitab
5. WHEN pengguna mengetuk chip bahasa lain (terlepas dari filter bahasa yang sedang aktif), THE KatalogViewModel SHALL mengganti filter bahasa aktif dengan pilihan baru tersebut

### Requirement 3: Normalisasi Nilai Bahasa Inggris ke API

**User Story:** Sebagai developer, saya ingin fungsi `normalizeLanguage` mendukung konversi label "Inggris" ke nilai API yang benar, sehingga request ke backend menggunakan parameter yang valid.

#### Acceptance Criteria

1. WHEN `normalizeLanguage` menerima input "Inggris" (exact match, case-insensitive), THE KatalogViewModel SHALL mengembalikan nilai string yang sesuai dengan format yang diterima API backend (contoh: "english" atau "inggris"), dan pencocokan exact match diprioritaskan di atas pencocokan pola
2. WHEN `normalizeLanguage` menerima input yang mengandung kata "english" (case-insensitive) dan tidak cocok dengan exact match manapun, THE KatalogViewModel SHALL mengembalikan nilai API yang konsisten untuk bahasa Inggris
3. THE KatalogViewModel SHALL mempertahankan perilaku normalisasi yang sudah ada untuk nilai "indonesia", "arab", dan "semua"
4. WHEN `normalizeLanguage` menerima input yang tidak dikenali oleh semua aturan pencocokan, THE KatalogViewModel SHALL mengembalikan nilai input dalam bentuk lowercase sebagai fallback

### Requirement 4: Pembaruan Label Ringkasan Filter Aktif

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin melihat informasi filter yang sedang aktif pada label ringkasan di layar Katalog, sehingga saya tahu filter bahasa apa yang sedang diterapkan.

#### Acceptance Criteria

1. WHEN filter "Inggris" aktif, THE KatalogScreen SHALL menampilkan label ringkasan yang menyertakan teks "· Inggris" setelah jumlah kitab
2. WHEN filter "Inggris" aktif bersamaan dengan filter kategori, THE KatalogScreen SHALL selalu menampilkan label ringkasan dalam format "[jumlah] kitab · [kategori] · Inggris" dengan kedua indikator filter ditampilkan
3. WHEN filter "Inggris" dinonaktifkan (kembali ke "Semua"), THE KatalogScreen SHALL menghapus teks "· Inggris" dari label ringkasan
4. THE KatalogScreen SHALL menampilkan label ringkasan yang akurat sesuai kombinasi filter kategori dan bahasa yang aktif

### Requirement 5: Integrasi dengan Fitur Reset Filter

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin tombol "Reset Filter" juga menghapus filter bahasa Inggris yang aktif, sehingga saya dapat kembali ke tampilan semua kitab dengan satu tindakan.

#### Acceptance Criteria

1. WHEN pengguna mengetuk tombol "Reset Filter" saat filter "Inggris" aktif, THE KatalogViewModel SHALL mengatur `selectedLanguage` kembali ke "Semua"
2. WHEN `resetFilters()` dipanggil, THE KatalogViewModel SHALL mengatur ulang semua filter (kategori, bahasa, pencarian, pengurutan) ke nilai default secara bersamaan; IF salah satu filter gagal direset karena error teknis, THEN THE KatalogViewModel SHALL membatalkan seluruh operasi reset dan mempertahankan semua filter pada state saat ini
3. WHEN filter direset, THE KatalogScreen SHALL memperbarui tampilan chip "Inggris" menjadi tidak aktif

### Requirement 6: Integrasi dengan Navigasi dari Layar Lain

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin filter bahasa Inggris dapat diatur melalui navigasi dari layar lain (seperti layar Pencarian), sehingga pengalaman filter konsisten di seluruh aplikasi.

#### Acceptance Criteria

1. WHEN layar Katalog dibuka dengan parameter `initialLanguage` bernilai "Inggris" atau "english", THE KatalogScreen SHALL secara otomatis mengaktifkan chip filter "Inggris"
2. WHEN pengguna membuka pencarian dari layar Katalog dengan filter "Inggris" aktif, THE KatalogScreen SHALL meneruskan nilai filter bahasa yang aktif ke layar Pencarian melalui parameter navigasi; IF navigasi gagal menerima parameter filter, THEN THE KatalogScreen SHALL tetap melanjutkan navigasi tanpa parameter filter
3. WHEN filter bahasa "Inggris" aktif dan pengguna kembali ke layar Katalog dari layar lain, THE KatalogViewModel SHALL mempertahankan state filter "Inggris" yang aktif

### Requirement 7: Penanganan Kondisi Tidak Ada Kitab Berbahasa Inggris

**User Story:** Sebagai pengguna aplikasi AlKutub, saya ingin mendapatkan umpan balik yang jelas ketika tidak ada kitab berbahasa Inggris yang tersedia, sehingga saya tidak bingung dengan daftar kosong.

#### Acceptance Criteria

1. WHEN filter "Inggris" aktif dan API mengembalikan daftar kitab kosong, THE KatalogScreen SHALL menampilkan pesan kosong yang sama seperti filter bahasa lainnya
2. WHEN filter "Inggris" aktif dan API mengembalikan error, THE KatalogViewModel SHALL menampilkan pesan error yang sesuai dan menyediakan opsi untuk mencoba lagi
3. IF API mengembalikan response error saat filter "Inggris" aktif, THEN THE KatalogViewModel SHALL mempertahankan state filter "Inggris" agar pengguna dapat mencoba lagi tanpa mengatur ulang filter
