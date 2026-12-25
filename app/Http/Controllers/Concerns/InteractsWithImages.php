<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait InteractsWithImages
{
    protected function storeUploadedImage(UploadedFile $file, string $folder): string
    {
        // Tanpa menyebut nama disk: memakai disk bawaan dari konfigurasi.
        return $file->store($folder);
    }

    protected function deleteStoredImage(?string $path): void
    {
        if ($path === null || $path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::delete($path);
    }
}
