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
        if (! $file->isValid()) {
            throw new \RuntimeException('Berkas gambar yang diunggah tidak valid.');
        }

        // Tanpa menyebut nama disk: memakai disk bawaan dari konfigurasi,
        // sama persis seperti pada method store maupun update.
        $path = $file->store($folder);

        if ($path === false) {
            // put() pada disk S3 dengan 'throw' => false kembali false secara
            // diam-diam saat object storage menolak berkas. Tanpa penanganan
            // ini, nilai false memicu TypeError pada return type string
            // (HTTP 500 sebelum save(), sehingga gambar tidak pernah tampil).
            throw new \RuntimeException(
                'Gagal menyimpan gambar ke penyimpanan (disk: '.config('filesystems.default').', folder: '.$folder.').'
            );
        }

        return $path;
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
