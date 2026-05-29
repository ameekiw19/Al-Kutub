<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kitab;

class KitabRealSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'judul' => 'Riyadhus Shalihin',
                'penulis' => 'Imam An-Nawawi',
                'deskripsi' => 'Kitab kumpulan hadis populer yang membahas tentang akhlak, adab, dan penyucian jiwa.',
                'kategori' => 'Hadits',
                'bahasa' => 'Indonesia',
                'cover' => 'riyadhus_shalihin.jpg',
                'file_pdf' => 'https://archive.org/download/etaoin/Riyadhus%20Shalihin.pdf',
                'views' => 1250,
                'downloads' => 450,
                'viewed_by' => [1, 2, 3, 4, 5],
                'publication_status' => 'published',
                'published_at' => now(),
            ],
            [
                'judul' => 'Shahih Bukhari',
                'penulis' => 'Imam Bukhari',
                'deskripsi' => 'Kumpulan hadis paling shahih yang menjadi rujukan utama umat Islam setelah Al-Quran.',
                'kategori' => 'Hadits',
                'bahasa' => 'Arab',
                'cover' => 'shahih_bukhari.jpg',
                'file_pdf' => 'https://archive.org/download/etaoin/Shahih%20Bukhari.pdf',
                'views' => 3400,
                'downloads' => 890,
                'viewed_by' => [1, 2, 3, 4, 5, 6, 7],
                'publication_status' => 'published',
                'published_at' => now(),
            ],
            [
                'judul' => 'Fiqih Islam Syafi\'i',
                'penulis' => 'Matan Al-Ghayah wat Taqrib',
                'deskripsi' => 'Ringkasan hukum fiqih dalam madzhab Syafi\'i yang sangat populer bagi pemula.',
                'kategori' => 'Fiqih',
                'bahasa' => 'Indonesia',
                'cover' => 'fiqih_syafii.jpg',
                'file_pdf' => 'https://ia903106.us.archive.org/22/items/etaoin/Fiqih%20Islam%20Lengkap%20Madzhab%20Syafi%27i.pdf',
                'views' => 2100,
                'downloads' => 600,
                'viewed_by' => [1, 2, 3, 4],
                'publication_status' => 'published',
                'published_at' => now(),
            ],
            [
                'judul' => 'Tafsir Ibnu Katsir',
                'penulis' => 'Ibnu Katsir',
                'deskripsi' => 'Salah satu kitab tafsir Al-Quran paling otoritatif dan banyak digunakan di seluruh dunia.',
                'kategori' => 'Tafsir',
                'bahasa' => 'Indonesia',
                'cover' => 'tafsir_ibnukatsir.jpg',
                'file_pdf' => 'https://archive.org/download/TafsirIbnuKatsir_201709/Tafsir%20Ibnu%20Katsir.pdf',
                'views' => 4500,
                'downloads' => 1200,
                'viewed_by' => [1, 2, 3, 4, 5, 6],
                'publication_status' => 'published',
                'published_at' => now(),
            ],
            [
                'judul' => 'Bulughul Maram',
                'penulis' => 'Ibnu Hajar Al-Asqalani',
                'deskripsi' => 'Kitab hadis hukum yang menjadi rujukan utama dalam penentuan hukum fiqih.',
                'kategori' => 'Hadits',
                'bahasa' => 'Indonesia',
                'cover' => 'bulughul_maram.jpg',
                'file_pdf' => 'https://archive.org/download/etaoin/Bulughul%20Maram.pdf',
                'views' => 1800,
                'downloads' => 320,
                'viewed_by' => [1, 2, 3],
                'publication_status' => 'published',
                'published_at' => now(),
            ],
        ];

        foreach ($books as $book) {
            Kitab::create($book);
        }
    }
}
