<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seluruh seeder awal aplikasi Company Profile AIKO.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CompanyProfileSeeder::class,
            ProductSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
