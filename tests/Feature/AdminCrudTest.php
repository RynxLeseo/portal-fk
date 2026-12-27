<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_dapat_mengelola_berita_dan_pengumuman(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.berita.index'))->assertOk()->assertSee('Kelola Berita');

        $this->actingAs($editor)
            ->get(route('admin.berita.create'))->assertOk();

        $this->actingAs($editor)
            ->post(route('admin.berita.store'), [
                'title' => 'Berita Buatan Editor',
                'body' => '<p>Isi berita editor.</p>',
                'is_published' => '1',
            ])->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Berita Buatan Editor',
            'slug' => 'berita-buatan-editor',
            'type' => Post::TYPE_BERITA,
            'user_id' => $editor->id,
            'is_published' => true,
        ]);

        $berita = Post::query()->where('slug', 'berita-buatan-editor')->firstOrFail();

        $this->actingAs($editor)
            ->put(route('admin.berita.update', $berita), [
                'title' => 'Berita Editor Diubah',
                'body' => '<p>Isi baru.</p>',
            ])->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $berita->id,
            'title' => 'Berita Editor Diubah',
            'slug' => 'berita-editor-diubah',
            'is_published' => false,
        ]);

        $this->actingAs($editor)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Buatan Editor',
                'body' => '<p>Pengumuman editor.</p>',
            ])->assertRedirect(route('admin.pengumuman.index'));

        $pengumuman = Post::query()->where('slug', 'pengumuman-buatan-editor')->firstOrFail();

        $this->actingAs($editor)
            ->delete(route('admin.pengumuman.destroy', $pengumuman))
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseMissing('posts', ['id' => $pengumuman->id]);
    }

    public function test_editor_ditolak_403_dari_modul_lain(): void
    {
        $editor = User::factory()->editor()->create();
        $facility = Facility::factory()->create();

        $routes = [
            route('admin.hero-slides.index'),
            route('admin.hero-slides.create'),
            route('admin.pages.sambutan.edit'),
            route('admin.pages.visi-misi.edit'),
            route('admin.study-programs.index'),
            route('admin.facilities.index'),
            route('admin.site-links.index'),
            route('admin.users.index'),
            route('admin.users.create'),
        ];

        foreach ($routes as $url) {
            $this->actingAs($editor)->get($url)->assertForbidden();
        }

        $this->actingAs($editor)
            ->post(route('admin.hero-slides.store'), ['title' => 'Tidak Boleh', 'sort_order' => 1])
            ->assertForbidden();

        $this->actingAs($editor)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertForbidden();

        $this->assertDatabaseHas('facilities', ['id' => $facility->id]);
    }

    public function test_slug_duplikat_menghasilkan_slug_berbeda(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 2) as $i) {
            $this->actingAs($admin)
                ->post(route('admin.berita.store'), [
                    'title' => 'Judul Sama Persis',
                    'body' => '<p>Isi.</p>',
                ])
                ->assertRedirect(route('admin.berita.index'));
        }

        $slugs = Post::query()->where('title', 'Judul Sama Persis')->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['judul-sama-persis', 'judul-sama-persis-2'], $slugs);
    }

    public function test_admin_dapat_mengelola_hero_prodi_fasilitas_dan_tautan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Slide Uji',
                'subtitle' => 'Subjudul uji',
                'sort_order' => 3,
                'is_active' => '1',
            ])->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', ['title' => 'Slide Uji', 'sort_order' => 3, 'is_active' => true]);

        $slide = HeroSlide::query()->where('title', 'Slide Uji')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide), [
                'title' => 'Slide Uji Diubah',
                'sort_order' => 1,
            ])->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', ['id' => $slide->id, 'title' => 'Slide Uji Diubah', 'is_active' => false]);

        $this->actingAs($admin)
            ->post(route('admin.study-programs.store'), [
                'name' => 'Program Studi Uji',
                'degree' => 'Sarjana Kedokteran',
                'description' => 'Deskripsi uji.',
            ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['name' => 'Program Studi Uji', 'slug' => 'program-studi-uji']);

        $program = StudyProgram::query()->where('slug', 'program-studi-uji')->firstOrFail();
        $this->actingAs($admin)
            ->put(route('admin.study-programs.update', $program), [
                'name' => 'Program Studi Uji Baru',
                'degree' => 'Sarjana Kedokteran',
                'description' => 'Deskripsi baru.',
            ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'slug' => 'program-studi-uji-baru']);

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Uji',
                'description' => 'Deskripsi fasilitas uji.',
            ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::query()->where('name', 'Fasilitas Uji')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Hapus');
        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'label' => 'SIAKAD Uji',
                'url' => 'bukan-url',
                'sort_order' => 1,
            ])->assertSessionHasErrors('url');

        $this->actingAs($admin)
            ->post(route('admin.site-links.store'), [
                'label' => 'SIAKAD Uji',
                'url' => 'https://siakad-uji.example.ac.id',
                'sort_order' => 1,
            ])->assertRedirect(route('admin.site-links.index'));
        $this->assertDatabaseHas('site_links', ['label' => 'SIAKAD Uji']);
    }

    public function test_unggah_gambar_valid_tersimpan_dan_yang_tidak_valid_ditolak(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Bergambar',
                'description' => 'Ada gambar.',
                'image' => UploadedFile::fake()->createWithContent('fasilitas.png', $png),
            ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->where('name', 'Fasilitas Bergambar')->firstOrFail();
        $this->assertNotEmpty($facility->image);
        Storage::disk($disk)->assertExists($facility->image);

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Bukan Gambar',
                'description' => 'Dokumen.',
                'image' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
            ])->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Bukan Gambar']);

        $this->actingAs($admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Fasilitas Terlalu Besar',
                'description' => 'Besar.',
                'image' => UploadedFile::fake()->createWithContent('besar.png', $png.str_repeat("\0", 2049 * 1024)),
            ])->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Terlalu Besar']);

        $oldImage = $facility->image;
        $this->actingAs($admin)
            ->put(route('admin.facilities.update', $facility), [
                'name' => 'Fasilitas Bergambar',
                'description' => 'Gambar diganti.',
                'image' => UploadedFile::fake()->createWithContent('baru.png', $png),
            ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();
        Storage::disk($disk)->assertExists($facility->image);
        Storage::disk($disk)->assertMissing($oldImage);

        $newImage = $facility->image;
        $this->actingAs($admin)
            ->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        Storage::disk($disk)->assertMissing($newImage);
    }

    public function test_halaman_sambutan_dan_visi_misi_dapat_diubah_admin(): void
    {
        $admin = User::factory()->admin()->create();

        Page::factory()->create([
            'title' => 'Sambutan Lama',
            'slug' => 'sambutan',
            'body' => '<p>Sambutan lama.</p>',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pages.sambutan.edit'))
            ->assertOk()
            ->assertSee('Sambutan Lama');

        $this->actingAs($admin)
            ->put(route('admin.pages.sambutan.update'), [
                'title' => 'Sambutan Baru',
                'body' => '<p>Sambutan hasil perubahan admin.</p>',
            ])->assertRedirect(route('admin.pages.sambutan.edit'));

        $this->assertDatabaseHas('pages', [
            'slug' => 'sambutan',
            'title' => 'Sambutan Baru',
        ]);

        $this->get('/')->assertOk()->assertSee('Sambutan hasil perubahan admin.');

        $this->actingAs($admin)
            ->put(route('admin.pages.visi-misi.update'), [
                'title' => 'Visi dan Misi Baru',
                'body' => '<p>Visi hasil perubahan admin.</p>',
            ])->assertRedirect(route('admin.pages.visi-misi.edit'));

        $this->assertDatabaseHas('pages', ['slug' => 'visi-misi', 'title' => 'Visi dan Misi Baru']);
        $this->get(route('profil'))->assertOk()->assertSee('Visi hasil perubahan admin.');
    }

    public function test_admin_mengelola_pengguna_dan_tidak_bisa_menghapus_dirinya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Editor Baru',
                'email' => 'editor-baru@ujang.ac.id',
                'role' => 'editor',
                'password' => 'rahasia-baru',
                'password_confirmation' => 'rahasia-baru',
            ])->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'editor-baru@ujang.ac.id', 'role' => 'editor']);

        $editor = User::query()->where('email', 'editor-baru@ujang.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Duplikat',
                'email' => 'editor-baru@ujang.ac.id',
                'role' => 'editor',
                'password' => 'rahasia-baru',
                'password_confirmation' => 'rahasia-baru',
            ])->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $editor), [
                'name' => 'Editor Diubah',
                'email' => 'editor-baru@ujang.ac.id',
                'role' => 'editor',
                'password' => '',
                'password_confirmation' => '',
            ])->assertRedirect(route('admin.users.index'));

        auth()->logout();
        $this->post(route('login.store'), [
            'email' => 'editor-baru@ujang.ac.id',
            'password' => 'rahasia-baru',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_edit_berita_ganti_gambar_dengan_gambar_lama_kosong_eksternal_dan_hilang(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');

        $berita = Post::factory()->berita()->create([
            'title' => 'Berita Terbit',
            'slug' => 'berita-terbit',
            'is_published' => true,
            'published_at' => '2026-01-02 03:04:05',
            'image' => null,
        ]);

        $payload = fn (string $file): array => [
            'title' => 'Berita Terbit',
            'body' => '<p>Isi diperbarui.</p>',
            'is_published' => '1',
            'published_at' => '2026-01-02T03:04',
            'image' => UploadedFile::fake()->createWithContent($file, $png),
        ];

        // Gambar lama null, judul tetap (slug tidak berubah), tanggal ala datetime-local.
        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), $payload('satu.png'))
            ->assertRedirect(route('admin.berita.index'));

        $berita->refresh();
        $this->assertSame('berita-terbit', $berita->slug);
        $this->assertSame('2026-01-02 03:04:00', $berita->published_at->format('Y-m-d H:i:s'));
        $this->assertNotEmpty($berita->image);
        Storage::disk($disk)->assertExists($berita->image);

        // Gambar lama berupa URL eksternal (data seed lama) tidak ikut dihapus dari disk.
        $berita->forceFill(['image' => 'https://example.com/gambar-lama.jpg'])->save();
        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), $payload('dua.png'))
            ->assertRedirect(route('admin.berita.index'));

        // Path gambar lama tercatat di database tetapi berkasnya sudah tidak ada di disk.
        $berita->forceFill(['image' => 'posts/sudah-tidak-ada.jpg'])->save();
        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), $payload('tiga.png'))
            ->assertRedirect(route('admin.berita.index'));

        $berita->refresh();
        $this->assertSame('<p>Isi diperbarui.</p>', $berita->body);
        Storage::disk($disk)->assertExists($berita->image);
    }

    public function test_penghapusan_gambar_lama_yang_gagal_tidak_menghasilkan_error(): void
    {
        $subject = new class
        {
            use \App\Http\Controllers\Concerns\InteractsWithImages;

            public function hapusLama(?string $path): void
            {
                $this->deleteStoredImage($path);
            }
        };

        $storage = \Mockery::mock();
        $storage->shouldReceive('delete')
            ->once()
            ->with('posts/gambar-lama.jpg')
            ->andThrow(new \RuntimeException('Penyimpanan tidak tersedia.'));
        Storage::swap($storage);

        // Delete yang throw (mis. S3 di produksi) ditelan trait; path kosong/URL dilewati.
        $subject->hapusLama('posts/gambar-lama.jpg');
        $subject->hapusLama(null);
        $subject->hapusLama('');
        $subject->hapusLama('https://example.com/gambar.jpg');

        $this->addToAssertionCount(1);
    }

    public function test_edit_semua_menu_dengan_gambar_baru_menyimpan_di_disk_bawaan_dan_menghapus_lama(): void
    {
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $admin = User::factory()->admin()->create();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');
        $gambar = fn (string $nama): UploadedFile => UploadedFile::fake()->createWithContent($nama, $png);

        // Pengumuman: POST multipart + spoofing _method=PUT, persis form browser.
        $pengumuman = Post::factory()->create(['type' => Post::TYPE_PENGUMUMAN, 'image' => 'posts/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.pengumuman.update', $pengumuman),
            ['_method' => 'PUT', 'title' => $pengumuman->title, 'body' => '<p>Isi.</p>'],
            [], ['image' => $gambar('pengumuman.png')])
            ->assertRedirect(route('admin.pengumuman.index'));
        $pengumuman->refresh();
        $this->assertNotEmpty($pengumuman->image);
        Storage::disk($disk)->assertExists($pengumuman->image);
        Storage::disk($disk)->assertMissing('posts/lama.jpg');
        $this->assertSame(Storage::disk($disk)->url($pengumuman->image), $pengumuman->image_url);

        // Webinar (poster).
        $webinar = Webinar::factory()->create(['poster' => 'webinars/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.webinars.update', $webinar),
            ['_method' => 'PUT', 'title' => $webinar->title, 'description' => 'Deskripsi.', 'speaker' => 'Pembicara',
             'starts_at' => '2027-01-01T09:00', 'ends_at' => '', 'location' => 'Daring',
             'quota' => '', 'registration_deadline' => '2026-12-01T09:00', 'is_published' => '1'],
            [], ['poster' => $gambar('poster.png')])
            ->assertRedirect(route('admin.webinars.index'));
        $webinar->refresh();
        $this->assertNotEmpty($webinar->poster);
        Storage::disk($disk)->assertExists($webinar->poster);
        Storage::disk($disk)->assertMissing('webinars/lama.jpg');

        // Hero slider.
        $hero = HeroSlide::factory()->create(['image' => 'hero-slides/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.hero-slides.update', $hero),
            ['_method' => 'PUT', 'title' => $hero->title, 'subtitle' => '', 'sort_order' => 1, 'is_active' => '1'],
            [], ['image' => $gambar('hero.png')])
            ->assertRedirect(route('admin.hero-slides.index'));
        $hero->refresh();
        $this->assertNotEmpty($hero->image);
        Storage::disk($disk)->assertExists($hero->image);
        Storage::disk($disk)->assertMissing('hero-slides/lama.jpg');

        // Program studi.
        $prodi = StudyProgram::factory()->create(['image' => 'study-programs/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.study-programs.update', $prodi),
            ['_method' => 'PUT', 'name' => $prodi->name, 'degree' => 'Sarjana Kedokteran', 'description' => 'Deskripsi.'],
            [], ['image' => $gambar('prodi.png')])
            ->assertRedirect(route('admin.study-programs.index'));
        $prodi->refresh();
        $this->assertNotEmpty($prodi->image);
        Storage::disk($disk)->assertExists($prodi->image);
        Storage::disk($disk)->assertMissing('study-programs/lama.jpg');

        // Fasilitas.
        $fasilitas = Facility::factory()->create(['image' => 'facilities/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.facilities.update', $fasilitas),
            ['_method' => 'PUT', 'name' => $fasilitas->name, 'description' => 'Deskripsi.'],
            [], ['image' => $gambar('fasilitas.png')])
            ->assertRedirect(route('admin.facilities.index'));
        $fasilitas->refresh();
        $this->assertNotEmpty($fasilitas->image);
        Storage::disk($disk)->assertExists($fasilitas->image);
        Storage::disk($disk)->assertMissing('facilities/lama.jpg');

        // Halaman sambutan.
        $sambutan = Page::factory()->create(['slug' => 'sambutan', 'image' => 'pages/lama.jpg']);
        $this->actingAs($admin)->call('POST', route('admin.pages.sambutan.update'),
            ['_method' => 'PUT', 'title' => 'Sambutan', 'body' => '<p>Isi.</p>'],
            [], ['image' => $gambar('sambutan.png')])
            ->assertRedirect(route('admin.pages.sambutan.edit'));
        $sambutan->refresh();
        $this->assertNotEmpty($sambutan->image);
        Storage::disk($disk)->assertExists($sambutan->image);
        Storage::disk($disk)->assertMissing('pages/lama.jpg');
    }

    public function test_gagal_menyimpan_gambar_melempar_exception_jelas_bukan_type_error(): void
    {
        $disk = \Mockery::mock();
        $disk->shouldReceive('putFileAs')->andReturn(false);

        $factory = \Mockery::mock(\Illuminate\Contracts\Filesystem\Factory::class);
        $factory->shouldReceive('disk')->with(null)->andReturn($disk);
        $this->app->instance(\Illuminate\Contracts\Filesystem\Factory::class, $factory);

        $subject = new class
        {
            use \App\Http\Controllers\Concerns\InteractsWithImages;

            public function simpan(UploadedFile $file): string
            {
                return $this->storeUploadedImage($file, 'posts');
            }
        };

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Gagal menyimpan gambar ke penyimpanan');

        $subject->simpan(UploadedFile::fake()->createWithContent('gambar.png', $png));
    }

    public function test_edit_berita_cek_slug_tanpa_kolom_key_not_dan_slug_unik_tetap(): void
    {
        $admin = User::factory()->admin()->create();

        $lain = Post::factory()->berita()->create([
            'title' => 'Judul Lain',
            'slug' => 'judul-lain',
        ]);
        $berita = Post::factory()->berita()->create([
            'title' => 'Judul Berita',
            'slug' => 'judul-berita',
        ]);

        // Query pengecekan slug saat edit tidak boleh menyebut kolom "key_not"
        // (whereKeyNot() pada DB::table() menghasilkan kolom tersebut dan
        // PostgreSQL menolaknya dengan SQLSTATE 42703).
        \Illuminate\Support\Facades\DB::enableQueryLog();

        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'title' => 'Judul Berita',
                'body' => '<p>Isi diperbarui.</p>',
            ])->assertRedirect(route('admin.berita.index'));

        $queries = collect(\Illuminate\Support\Facades\DB::getQueryLog())
            ->pluck('query')->implode(' ');
        \Illuminate\Support\Facades\DB::disableQueryLog();

        $this->assertStringNotContainsString('key_not', $queries);
        $this->assertStringContainsString('"id" != ?', $queries);

        // Judul tidak berubah: slug sendiri tidak dianggap bentrok.
        $this->assertSame('judul-berita', $berita->refresh()->slug);

        // Judul berubah menabrak slug berita lain: mendapat sufiks -2.
        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'title' => 'Judul Lain',
                'body' => '<p>Isi.</p>',
            ])->assertRedirect(route('admin.berita.index'));

        $this->assertSame('judul-lain-2', $berita->refresh()->slug);
        $this->assertSame('judul-lain', $lain->refresh()->slug);

        // Edit lagi tanpa mengubah judul: slug hasil sufiks dipertahankan.
        $this->actingAs($admin)
            ->put(route('admin.berita.update', $berita), [
                'title' => 'Judul Lain',
                'body' => '<p>Isi kedua.</p>',
            ])->assertRedirect(route('admin.berita.index'));

        $this->assertSame('judul-lain-2', $berita->refresh()->slug);
    }

    public function test_paginasi_daftar_admin(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 11) as $number) {
            Facility::factory()->create([
                'name' => 'Fasilitas Ke-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertSee('Fasilitas Ke-01')
            ->assertDontSee('Fasilitas Ke-11');

        $this->actingAs($admin)
            ->get(route('admin.facilities.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Fasilitas Ke-11')
            ->assertDontSee('Fasilitas Ke-01');
    }
}
