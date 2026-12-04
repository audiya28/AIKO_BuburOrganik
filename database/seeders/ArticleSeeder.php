<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Mengisi artikel contoh seputar MPASI dan Bubur Organik Aiko.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();

        $articles = [
            [
                'judul' => 'Panduan Memulai MPASI Pertama di Usia 6 Bulan',
                'slug' => 'panduan-memulai-mpasi-pertama-di-usia-6-bulan',
                'isi' => "Memasuki usia 6 bulan, ASI saja mulai tidak mencukupi seluruh kebutuhan energi dan zat gizi mikro si kecil. Pada tahap ini, orang tua dapat mulai mengenalkan Makanan Pendamping ASI (MPASI) dengan tekstur halus dan porsi bertahap.\n\nPastikan bahan pangan yang dipilih segar, bebas pengawet, dan sesuai kemampuan mengunyah bayi. Bubur Organik Aiko menghadirkan varian bubur saring berbahan alami yang membantu orang tua menyiapkan menu awal MPASI secara praktis dan higienis.",
                'gambar' => 'bubur-organik.png',
                'status' => 'publish',
                'tanggal_publish' => now()->subDays(10)->toDateString(),
            ],
            [
                'judul' => 'Mengenal Tekstur Tim Organik untuk Bayi Usia 9 Bulan ke Atas',
                'slug' => 'mengenal-tekstur-tim-organik-untuk-bayi-usia-9-bulan',
                'isi' => "Saat bayi menginjak usia 9 bulan, kemampuan oromotor dan refleks mengunyahnya semakin berkembang. Menu dengan tekstur lebih padat seperti tim lunak atau cincang halus sangat dianjurkan untuk melatih keterampilan makan si kecil.\n\nKombinasi karbohidrat, protein hewani, serta sayuran organik dalam satu porsi tim membantu memenuhi kebutuhan nutrisi harian bayi agar tumbuh kembangnya tetap optimal.",
                'gambar' => 'tim-organik.png',
                'status' => 'publish',
                'tanggal_publish' => now()->subDays(5)->toDateString(),
            ],
            [
                'judul' => 'Manfaat Labu Parang dan Ubi Ungu dalam Menu Pure Bayi',
                'slug' => 'manfaat-labu-parang-dan-ubi-ungu-dalam-menu-pure-bayi',
                'isi' => "Labu parang dan ubi ungu dikenal kaya akan beta-karoten, serat alami, serta rasa manis lembut yang disukai bayi tanpa tambahan gula. Kedua bahan ini cocok dijadikan menu pure maupun selingan sehat.\n\nDengan pengolahan higienis tanpa pewarna dan pemanis buatan, nutrisi alami dari sayuran dan umbi tetap terjaga untuk mendukung daya tahan tubuh si kecil.",
                'gambar' => 'pure-labu.jpg',
                'status' => 'publish',
                'tanggal_publish' => now()->subDays(2)->toDateString(),
            ],
            [
                'judul' => 'Tips Menjaga Kebersihan Peralatan Makan MPASI di Rumah',
                'slug' => 'tips-menjaga-kebersihan-peralatan-makan-mpasi-di-rumah',
                'isi' => "Kebersihan alat makan sangat menentukan keamanan pangan bagi bayi yang sistem pencernaannya masih sensitif. Biasakan mencuci tangan dengan sabun sebelum menyiapkan makanan dan mensterilkan mangkuk serta sendok bayi secara berkala.\n\nArtikel ini masih berupa draf internal tim edukasi Aiko sebelum diterbitkan pada buletin bulanan orang tua.",
                'gambar' => 'layanan-mpasi.jpg',
                'status' => 'draft',
                'tanggal_publish' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, ['user_id' => $admin?->id])
            );
        }
    }
}
