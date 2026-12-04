<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory, HasMediaUrl;

    protected $fillable = [
        'nama_perusahaan',
        'tagline',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'logo',
        'instagram',
        'whatsapp',
        'facebook',
    ];

    /**
     * Mengembalikan URL logo perusahaan yang siap ditampilkan di view.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->logo);
    }

    /**
     * Memecah teks misi per baris menjadi daftar poin untuk halaman publik.
     *
     * @return array<int, string>
     */
    public function getMisiListAttribute(): array
    {
        if (blank($this->misi)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $this->misi) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
