<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::query()->first();

        abort_if($author === null, 500, 'Seeder pengguna harus dijalankan sebelum PostSeeder.');

        $posts = [
            [
                'title' => 'Fakultas Kedokteran UJANG Gelar Webinar Pencegahan Penyakit Tropis',
                'type' => Post::TYPE_BERITA,
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'body' => '<p>Fakultas Kedokteran Universitas Jagat Nusantara Gerhana menyelenggarakan webinar pencegahan penyakit tropis sebagai bagian dari rangkaian kegiatan ilmiah tahun akademik.</p><p>Webinar ini menghadirkan pembicara dari bidang penyakit dalam dan kesehatan masyarakat serta diikuti oleh mahasiswa, dokter, dan tenaga kesehatan dari berbagai institusi.</p>',
                'image' => 'posts/05-poster-webinar-kedokteran-tropis.jpg',
            ],
            [
                'title' => 'Mahasiswa FK UJANG Ikuti Bakti Sosial Pemeriksaan Kesehatan Masyarakat',
                'type' => Post::TYPE_BERITA,
                'is_published' => true,
                'published_at' => now()->subDays(6),
                'body' => '<p>Mahasiswa Fakultas Kedokteran UJANG mengikuti bakti sosial pemeriksaan kesehatan dasar bagi warga sebagai wujud pengabdian kepada masyarakat.</p><p>Kegiatan ini juga menjadi pembelajaran lapangan bagi mahasiswa dalam berkomunikasi dengan masyarakat dan mengenali masalah kesehatan komunitas.</p>',
                'image' => 'posts/06-pelantikan-dokter-baru-fk-ujang.jpg',
            ],
            [
                'title' => 'Pengisian Kartu Rencana Studi Semester Genap Dibuka',
                'type' => Post::TYPE_PENGUMUMAN,
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'body' => '<p>Pengisian Kartu Rencana Studi (KRS) semester genap dibuka melalui SIAKAD. Mahasiswa diminta memeriksa jadwal pengisian dan berkonsultasi dengan dosen wali apabila terdapat kendala.</p><p>Mahasiswa yang belum menyelesaikan kewajiban administrasi semester sebelumnya agar segera menghubungi bagian akademik fakultas.</p>',
                'image' => 'posts/01-gedung-fakultas-kedokteran-ujang.jpg',
            ],
            [
                'title' => 'Penyesuaian Jam Layanan Perpustakaan Medika',
                'type' => Post::TYPE_PENGUMUMAN,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'body' => '<p>Jam layanan Perpustakaan Medika disesuaikan selama masa ujian. Perpustakaan dibuka lebih awal pada hari kerja dan layanan peminjaman ditutup menjelang jam penutupan.</p><p>Informasi perubahan jam layanan akan diumumkan kembali apabila terdapat penyesuaian lanjutan.</p>',
            ],
            [
                'title' => 'Draf Berita Kegiatan Akademik (Belum Terbit)',
                'type' => Post::TYPE_BERITA,
                'is_published' => false,
                'published_at' => null,
                'body' => '<p>Konten draf ini sengaja belum diterbitkan untuk memastikan berita draf tidak tampil di halaman publik.</p>',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                $post + ['user_id' => $author->id, 'image' => null]
            );
        }
    }
}
