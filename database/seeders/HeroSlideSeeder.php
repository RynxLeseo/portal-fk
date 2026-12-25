<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'Selamat Datang di Fakultas Kedokteran UJANG',
                'subtitle' => 'Pendidikan kedokteran yang unggul, berintegritas, dan berorientasi pada pelayanan kesehatan masyarakat.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kalender Webinar Ilmiah',
                'subtitle' => 'Ikuti rangkaian webinar klinis dan pendidikan kedokteran berkelanjutan dari para praktisi dan akademisi.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Penerimaan Mahasiswa Baru',
                'subtitle' => 'Informasi program studi dan jalur penerimaan dapat dilihat melalui halaman program studi.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Slide Arsip (Nonaktif)',
                'subtitle' => 'Slide ini sengaja dinonaktifkan sebagai contoh bahwa slide nonaktif tidak tampil di beranda.',
                'sort_order' => 4,
                'is_active' => false,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                $slide + ['image' => null]
            );
        }
    }
}
