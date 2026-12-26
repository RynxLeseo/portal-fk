<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::updateOrCreate(
            ['slug' => 'sambutan'],
            [
                'title' => 'Sambutan Dekan',
                'body' => '<p>Assalamu\'alaikum warahmatullahi wabarakatuh.</p>'
                    .'<p>Selamat datang di Portal Resmi Fakultas Kedokteran Universitas Jagat Nusantara Gerhana. Portal ini menjadi pusat informasi mengenai profil fakultas, program studi, fasilitas, berita, pengumuman, dan kegiatan webinar ilmiah.</p>'
                    .'<p>Kami berharap portal ini bermanfaat bagi calon mahasiswa, mahasiswa, tenaga kesehatan, dan mitra institusi dalam memperoleh informasi yang akurat dan mudah diakses.</p>',
                'image' => 'pages/03-prof-dr-surya-dharmawan-sp-pd-kgh-ph-d-dekan.jpg',
            ]
        );

        Page::updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Visi dan Misi',
                'body' => '<h2>Visi</h2><p>Menjadi fakultas kedokteran yang unggul dalam pendidikan, penelitian, dan pengabdian kepada masyarakat di bidang kesehatan.</p>'
                    .'<h2>Misi</h2><p>Menyelenggarakan pendidikan kedokteran yang berkualitas, mengembangkan penelitian yang berdampak bagi kesehatan masyarakat, serta memperkuat kemitraan dengan fasilitas pelayanan kesehatan.</p>',
                'image' => 'pages/01-gedung-fakultas-kedokteran-ujang.jpg',
            ]
        );
    }
}
