<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoredImageUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_url_dibangun_dari_disk_bawaan_config(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $post = Post::factory()->berita()->terbit()->create([
            'image' => 'posts/gambar-uji.jpg',
        ]);

        $this->assertSame(
            Storage::disk($disk)->url('posts/gambar-uji.jpg'),
            $post->image_url
        );

        $this->get(route('berita.show', $post->slug))
            ->assertOk()
            ->assertSee(Storage::disk($disk)->url('posts/gambar-uji.jpg'), false);
    }

    public function test_poster_url_dibangun_dari_disk_bawaan_config(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $webinar = Webinar::factory()->terbit()->create([
            'poster' => 'webinars/poster-uji.png',
        ]);

        $this->assertSame(
            Storage::disk($disk)->url('webinars/poster-uji.png'),
            $webinar->poster_url
        );
    }

    public function test_url_supabase_dibangun_sebagai_url_publik_tanpa_aws_url(): void
    {
        config([
            'filesystems.default' => 's3',
            'filesystems.disks.s3.url' => null,
            'filesystems.disks.s3.endpoint' => 'https://projek-uji.supabase.co/storage/v1/s3',
            'filesystems.disks.s3.bucket' => 'portal-fk',
        ]);

        $post = Post::factory()->berita()->terbit()->create([
            'image' => 'posts/gambar-baru.jpg',
        ]);

        $this->assertSame(
            'https://projek-uji.supabase.co/storage/v1/object/public/portal-fk/posts/gambar-baru.jpg',
            $post->image_url
        );
    }

    public function test_url_eksternal_diteruskan_dan_path_kosong_menjadi_null(): void
    {
        $facility = Facility::factory()->create([
            'image' => 'https://contoh.ac.id/gambar.jpg',
        ]);

        $this->assertSame('https://contoh.ac.id/gambar.jpg', $facility->image_url);

        $facilityWithoutImage = Facility::factory()->create(['image' => null]);

        $this->assertNull($facilityWithoutImage->image_url);
    }
}
