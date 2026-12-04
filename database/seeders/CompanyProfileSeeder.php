<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Mengisi data awal profil perusahaan Bubur Organik Aiko.
     */
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'nama_perusahaan' => 'Bubur Organik Aiko',
                'tagline' => 'Kebaikan Alami, Tumbuh Bersama Si Kecil.',
                'deskripsi' => 'Bubur Organik Aiko merupakan usaha di bidang pangan yang berfokus pada produk bubur untuk bayi dan anak. Aiko hadir untuk memperkenalkan pilihan makanan yang praktis bagi orang tua, dengan informasi produk dan komposisi yang jelas.',
                'visi' => 'Menjadi produk bubur organik pilihan orang tua dalam menyediakan makanan pendamping ASI yang praktis dan berkualitas untuk mendukung tumbuh kembang bayi secara optimal.',
                'misi' => implode("\n", [
                    'Menyediakan produk bubur dengan bahan pangan berkualitas untuk mendukung kebutuhan MPASI bayi.',
                    'Menghadirkan variasi menu bubur agar orang tua memiliki pilihan makanan yang beragam sesuai tahap usia bayi.',
                    'Menjaga kebersihan, keamanan pangan, dan kualitas dalam proses pengolahan serta penyajian informasi produk.',
                    'Memberikan informasi yang jelas mengenai komposisi, cara penyajian, dan kesesuaian usia produk kepada orang tua.',
                    'Membantu orang tua menyiapkan MPASI secara praktis sebagai bagian dari pola makan bayi yang seimbang.',
                ]),
                'alamat' => 'Jl. Melati Organik No. 28, Pamulang, Kota Tangerang Selatan, Banten 15417',
                'telepon' => '0812-3456-7890',
                'email' => 'halo@buburorganikaiko.id',
                'logo' => 'home.png',
                'instagram' => 'https://instagram.com/buburorganikaiko',
                'whatsapp' => 'https://wa.me/6281234567890',
            ]
        );
    }
}
