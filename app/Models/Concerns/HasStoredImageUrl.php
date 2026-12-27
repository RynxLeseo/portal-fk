<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

trait HasStoredImageUrl
{
    protected function storedImageUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = config('filesystems.default');

        if ($disk === 's3' && empty(config('filesystems.disks.s3.url'))) {
            $publicUrl = $this->supabasePublicUrl($path);

            if ($publicUrl !== null) {
                return $publicUrl;
            }
        }

        return Storage::disk($disk)->url($path);
    }

    /**
     * URL publik Supabase Storage untuk bucket publik. Tanpa AWS_URL,
     * URL bawaan adapter S3 menunjuk endpoint API S3
     * (.../storage/v1/s3/<bucket>/<path>) yang membutuhkan autentikasi,
     * sehingga gambar tampil 403/tidak muncul di halaman publik.
     */
    protected function supabasePublicUrl(string $path): ?string
    {
        $endpoint = (string) config('filesystems.disks.s3.endpoint', '');
        $bucket = (string) config('filesystems.disks.s3.bucket', '');

        if ($bucket === '' || ! str_contains($endpoint, 'supabase.co')) {
            return null;
        }

        $parts = parse_url($endpoint);

        if (empty($parts['host'])) {
            return null;
        }

        $origin = ($parts['scheme'] ?? 'https').'://'.$parts['host']
            .(isset($parts['port']) ? ':'.$parts['port'] : '');

        $encodedPath = implode('/', array_map(
            static fn (string $segment): string => rawurlencode($segment),
            explode('/', ltrim($path, '/'))
        ));

        return rtrim($origin, '/').'/storage/v1/object/public/'.$bucket.'/'.$encodedPath;
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => $this->storedImageUrl($this->image ?? null),
        );
    }
}
