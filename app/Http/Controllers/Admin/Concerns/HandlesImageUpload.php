<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Http\Request;

trait HandlesImageUpload
{
    /**
     * Menyimpan file gambar baru ke storage/app/public/{folder}
     * dan menghapus file gambar lama bila berasal dari upload sebelumnya.
     */
    protected function handleImageUpload(
        Request $request,
        string $field,
        string $folder,
        ?string $existingPath = null
    ): ?string {
        if (! $request->hasFile($field)) {
            return $existingPath;
        }

        HasMediaUrl::deleteStoredMedia($existingPath);

        return $request->file($field)->store($folder, 'public');
    }
}
