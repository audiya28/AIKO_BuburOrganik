<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Mengisi data galeri awal Bubur Organik Aiko.
     */
    public function run(): void
    {
        $galleries = [
            [
                'judul' => 'Dapur Produksi Higienis Aiko',
                'keterangan' => 'Proses pengolahan bubur organik dilakukan setiap pagi dengan bahan segar pilihan.',
                'gambar' => 'aiko.home.jpeg',
            ],
            [
                'judul' => 'Menu Bubur Organik 6 Bulan+',
                'keterangan' => 'Sajian bubur organik lembut untuk tahap awal pengenalan MPASI.',
                'gambar' => 'bubur-organik.png',
            ],
            [
                'judul' => 'Varian Tim Organik Bergizi',
                'keterangan' => 'Kombinasi protein, sayuran segar, dan karbohidrat untuk bayi 9 bulan ke atas.',
                'gambar' => 'tim-organik.png',
            ],
            [
                'judul' => 'Layanan Informasi Produk Aiko',
                'keterangan' => 'Transparansi komposisi bahan dan petunjuk usia pada setiap produk Aiko.',
                'gambar' => 'layanan-produk.jpg',
            ],
            [
                'judul' => 'Panduan Penyajian Praktis',
                'keterangan' => 'Langkah penyajian higienis agar kualitas dan kehangatan MPASI tetap terjaga.',
                'gambar' => 'layanan-penyajian.jpg',
            ],
            [
                'judul' => 'Edukasi MPASI Seimbang',
                'keterangan' => 'Mendampingi orang tua memahami tekstur dan gizi seimbang bagi si kecil.',
                'gambar' => 'layanan-mpasi.jpg',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(
                ['judul' => $gallery['judul']],
                $gallery
            );
        }
    }
}
