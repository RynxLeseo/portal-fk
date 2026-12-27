<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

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

        try {
            Storage::delete($path);
        } catch (Throwable $e) {
            // Penghapusan berkas lama bersifat pelengkap: kegagalan pada disk
            // (mis. S3/Supabase Storage di produksi) tidak boleh mengubah
            // respons update/hapus yang sudah berhasil menjadi error 500.
            Log::warning('Gagal menghapus gambar lama dari penyimpanan.', [
                'path' => $path,
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
