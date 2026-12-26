<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Webinar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_slide_aktif_sambutan_dan_maksimal_tiga_webinar_mendatang(): void
    {
        HeroSlide::factory()->create(['title' => 'Slide Aktif Satu', 'is_active' => true, 'sort_order' => 1]);
        HeroSlide::factory()->nonaktif()->create(['title' => 'Slide Nonaktif Rahasia', 'sort_order' => 2]);

        Page::factory()->create([
            'title' => 'Sambutan Dekan Uji',
            'slug' => 'sambutan',
            'body' => '<p>Selamat datang di portal uji.</p>',
        ]);

        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Mendatang Satu',
            'starts_at' => now()->addDays(1),
        ]);
        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Mendatang Dua',
            'starts_at' => now()->addDays(2),
        ]);
        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Mendatang Tiga',
            'starts_at' => now()->addDays(3),
        ]);
        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Mendatang Keempat',
            'starts_at' => now()->addDays(4),
        ]);
        Webinar::factory()->terbit()->create([
            'title' => 'Webinar Sudah Lewat',
            'starts_at' => now()->subDay(),
        ]);
        Webinar::factory()->draf()->create([
            'title' => 'Webinar Draf Beranda',
            'starts_at' => now()->addDays(5),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Slide Aktif Satu')
            ->assertDontSee('Slide Nonaktif Rahasia')
            ->assertSee('Selamat datang di portal uji.')
            ->assertSee('Webinar Mendatang Satu')
            ->assertSee('Webinar Mendatang Dua')
            ->assertSee('Webinar Mendatang Tiga')
            ->assertDontSee('Webinar Mendatang Keempat')
            ->assertDontSee('Webinar Sudah Lewat')
            ->assertDontSee('Webinar Draf Beranda');
    }

    public function test_landing_page_memiliki_pilihan_masuk_admin(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Masuk Admin')
            ->assertSee(route('login'), false);
    }

    public function test_berita_draf_tidak_tampil_dan_detailnya_404(): void
    {
        $published = Post::factory()->berita()->terbit()->create([
            'title' => 'Berita Terbit Unik',
            'slug' => 'berita-terbit-unik',
        ]);
        $draft = Post::factory()->berita()->draf()->create([
            'title' => 'Berita Draf Rahasia',
            'slug' => 'berita-draf-rahasia',
        ]);
        Post::factory()->pengumuman()->terbit()->create([
            'title' => 'Pengumuman Terbit Unik',
            'slug' => 'pengumuman-terbit-unik',
        ]);

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Terbit Unik')
            ->assertDontSee('Berita Draf Rahasia')
            ->assertDontSee('Pengumuman Terbit Unik');

        $this->get(route('berita.show', $published->slug))->assertOk()->assertSee('Berita Terbit Unik');
        $this->get(route('berita.show', $draft->slug))->assertNotFound();
        $this->get(route('pengumuman.show', $published->slug))->assertNotFound();
    }

    public function test_pencarian_berita_berdasarkan_judul_dan_pesan_tidak_ditemukan(): void
    {
        Post::factory()->berita()->terbit()->create([
            'title' => 'Kesehatan Ibu dan Anak',
            'slug' => 'kesehatan-ibu-dan-anak',
        ]);

        $this->get(route('berita.index', ['q' => 'kesehatan']))
            ->assertOk()
            ->assertSee('Kesehatan Ibu dan Anak');

        $this->get(route('berita.index', ['q' => 'kata-yang-tidak-ada-123']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_paginasi_berita(): void
    {
        foreach (range(1, 10) as $number) {
            Post::factory()->berita()->terbit()->create([
                'title' => 'Berita Halaman Ke-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'slug' => 'berita-halaman-ke-'.$number,
                'published_at' => now()->subHours($number),
            ]);
        }

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Halaman Ke-01')
            ->assertDontSee('Berita Halaman Ke-10');

        $this->get(route('berita.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Berita Halaman Ke-10')
            ->assertDontSee('Berita Halaman Ke-01');
    }

    public function test_pengumuman_terpisah_dari_berita(): void
    {
        $announcement = Post::factory()->pengumuman()->terbit()->create([
            'title' => 'Pengumuman Akademik Unik',
            'slug' => 'pengumuman-akademik-unik',
        ]);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee('Pengumuman Akademik Unik');

        $this->get(route('pengumuman.show', $announcement->slug))
            ->assertOk()
            ->assertSee('Pengumuman Akademik Unik', false);
    }

    public function test_profil_program_studi_dan_fasilitas_tampil_dari_database(): void
    {
        Page::factory()->create([
            'title' => 'Visi dan Misi',
            'slug' => 'visi-misi',
            'body' => '<p>Menjadi fakultas unggul.</p>',
        ]);

        $program = StudyProgram::factory()->create([
            'name' => 'Program Studi Kedokteran Uji',
            'slug' => 'kedokteran-uji',
            'degree' => 'Sarjana Kedokteran (S.Ked)',
            'description' => 'Deskripsi program studi uji.',
        ]);

        Facility::factory()->create(['name' => 'Laboratorium Klinik Uji']);

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Menjadi fakultas unggul.');

        $this->get(route('program-studi.index'))
            ->assertOk()
            ->assertSee('Program Studi Kedokteran Uji');

        $this->get(route('program-studi.show', $program->slug))
            ->assertOk()
            ->assertSee('Sarjana Kedokteran (S.Ked)')
            ->assertSee('Deskripsi program studi uji.');

        $this->get(route('program-studi.show', 'slug-tidak-ada'))->assertNotFound();

        $this->get(route('fasilitas.index'))
            ->assertOk()
            ->assertSee('Laboratorium Klinik Uji');
    }

    public function test_detail_dengan_slug_huruf_besar_tetap_ditemukan(): void
    {
        Post::factory()->berita()->terbit()->create([
            'title' => 'Berita Slug Huruf Besar',
            'slug' => 'berita-slug-huruf-besar',
        ]);
        StudyProgram::factory()->create([
            'name' => 'Program Studi Slug Uji',
            'slug' => 'program-studi-slug-uji',
        ]);

        $this->get('/berita/BERITA-SLUG-HURUF-BESAR')
            ->assertOk()
            ->assertSee('Berita Slug Huruf Besar');

        $this->get('/program-studi/PROGRAM-STUDI-SLUG-UJI')
            ->assertOk()
            ->assertSee('Program Studi Slug Uji');
    }
}
