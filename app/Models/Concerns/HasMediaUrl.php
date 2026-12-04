<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasMediaUrl
{
    /**
     * Menghasilkan URL gambar yang valid, baik dari folder public/images (data awal)
     * maupun dari storage/app/public (hasil upload admin).
     */
    public function resolveMediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (file_exists(public_path('images/' . $path))) {
            return asset('images/' . $path);
        }

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    /**
     * Menghapus file lama di disk public jika file tersebut berasal dari upload storage.
     */
    public static function deleteStoredMedia(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $cleanPath = ltrim($path, '/');

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}
