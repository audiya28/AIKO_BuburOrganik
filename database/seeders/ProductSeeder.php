<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Bubur Organik',
                'deskripsi' => 'Bubur organik untuk pilihan menu MPASI.',
                'kategori' => 'Bubur',
                'harga' => 5000,
                'gambar' => 'bubur-organik.png',
                'komposisi' => 'Terbuat dari bahan organik yang berkualitas dan mengandung protein serta vitamin yang cukup bagi si kecil.',
                'usia_bayi' => '6 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Tim Organik',
                'deskripsi' => 'Olahan tim untuk variasi menu MPASI.',
                'kategori' => 'Tim',
                'harga' => 6000,
                'gambar' => 'tim-organik.png',
                'komposisi' => 'Terbuat dari bahan organik yang berkualitas dan mengandung protein serta vitamin yang cukup bagi si kecil.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Cream Soup',
                'deskripsi' => 'Sup bertekstur lembut untuk variasi menu.',
                'kategori' => 'Sup',
                'harga' => 5000,
                'gambar' => 'cream-sup.jpg',
                'komposisi' => 'Terbuat dari ayam dan jagung.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Mashed Potato',
                'deskripsi' => 'Olahan kentang dengan tekstur lembut.',
                'kategori' => 'Kentang',
                'harga' => 5000,
                'gambar' => 'mushpotato.jpg',
                'komposisi' => 'Terbuat dari kentang dan bahan lainnya.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Pure Labu',
                'deskripsi' => 'Pure labu dengan tekstur lembut.',
                'kategori' => 'Pure',
                'harga' => 5000,
                'gambar' => 'pure-labu.jpg',
                'komposisi' => 'Terbuat dari labu parang murni.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Pure Ubi',
                'deskripsi' => 'Pure ubi sebagai variasi menu.',
                'kategori' => 'Pure',
                'harga' => 5000,
                'gambar' => 'pure-ubi.jpg',
                'komposisi' => 'Terbuat dari ubi ungu murni.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Sumsum Buah Naga',
                'deskripsi' => 'Olahan sumsum dengan variasi buah naga.',
                'kategori' => 'Sumsum',
                'harga' => 7000,
                'gambar' => 'sumsum-buah naga.jpg',
                'komposisi' => 'Terbuat dari tepung beras serta kombinasi buah naga.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Sumsum Mangga',
                'deskripsi' => 'Olahan sumsum dengan variasi mangga.',
                'kategori' => 'Sumsum',
                'harga' => 7000,
                'gambar' => 'sumsum-mangga.jpg',
                'komposisi' => 'Terbuat dari tepung beras serta kombinasi buah mangga.',
                'usia_bayi' => '9 bulan+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Sayur Sop',
                'deskripsi' => 'Olahan sayur sop sebagai variasi menu.',
                'kategori' => 'Sayur',
                'harga' => 7000,
                'gambar' => 'sayur-sop.jpg',
                'komposisi' => 'Terbuat dari sayur-sayuran segar serta telur puyuh dan tambahan dada ayam.',
                'usia_bayi' => '1 tahun+',
                'status' => 'Tersedia',
            ],
            [
                'nama_produk' => 'Aneka Puding',
                'deskripsi' => 'Pilihan puding dengan variasi rasa.',
                'kategori' => 'Puding',
                'harga' => 3000,
                'gambar' => 'aneka-puding.jpg',
                'komposisi' => 'Terbuat dari susu dan kombinasi buah.',
                'usia_bayi' => '8 bulan+',
                'status' => 'Tersedia',
            ],
        ];

        // Hapus data produk lama agar tidak ada card dobel
        Product::query()->delete();

        // Masukkan kembali 10 produk terbaru beserta slug unik
        foreach ($products as $product) {
            $product['slug'] = Product::generateUniqueSlug($product['nama_produk']);
            Product::create($product);
        }
    }
}
