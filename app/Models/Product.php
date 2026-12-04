<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, HasMediaUrl, HasUniqueSlug;

    protected $table = 'products';

    protected $fillable = [
        'nama_produk',
        'slug',
        'deskripsi',
        'kategori',
        'harga',
        'gambar',
        'komposisi',
        'usia_bayi',
        'status',
    ];

    /**
     * Mengembalikan URL gambar produk yang siap ditampilkan di Blade.
     */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->gambar);
    }
}
