<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory, HasMediaUrl;

    protected $fillable = [
        'judul',
        'keterangan',
        'gambar',
    ];

    /**
     * Mengembalikan URL foto galeri yang siap ditampilkan.
     */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->gambar);
    }
}
