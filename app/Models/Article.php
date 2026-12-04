<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory, HasMediaUrl, HasUniqueSlug;

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'isi',
        'gambar',
        'status',
        'tanggal_publish',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publish' => 'date',
        ];
    }

    /**
     * Relasi artikel ke penulis (user admin).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Filter hanya artikel yang berstatus publish.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'publish');
    }

    /**
     * Mengembalikan URL gambar artikel yang siap ditampilkan.
     */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->gambar);
    }
}
