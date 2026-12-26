<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\Webinar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WebinarSeeder extends Seeder
{
    public function run(): void
    {
        $webinars = [
            [
                'title' => 'Pendekatan Diagnostik Penyakit Infeksi Tropis',
                'description' => '<p>Webinar ini membahas pendekatan diagnostik penyakit infeksi tropis yang sering dijumpai pada praktik klinis sehari-hari, termasuk malaria, demam berdarah dengue, dan tuberkulosis.</p><p>Peserta akan diajak meninjau alur anamnesis, pemeriksaan penunjang, dan kriteria rujukan berdasarkan kondisi pasien.</p>',
                'speaker' => 'dr. Ratna Wijaya, Sp.PD, FINASIM',
                'starts_at' => now()->addDays(7)->setTime(9, 0),
                'ends_at' => now()->addDays(7)->setTime(12, 0),
                'location' => 'Daring (Zoom)',
                'quota' => 100,
                'registration_deadline' => now()->addDays(5)->setTime(23, 59),
                'is_published' => true,
                'poster' => 'webinars/05-poster-webinar-kedokteran-tropis.jpg',
                'registrations' => [
                    ['name' => 'Nabila Putri Ramadhani', 'email' => 'nabila.putri@example.com', 'phone' => '081234567801', 'institution' => 'Universitas Jagat Nusantara Gerhana', 'participant_type' => Registration::TYPE_MAHASISWA, 'status' => Registration::STATUS_TERDAFTAR],
                    ['name' => 'dr. Bambang Setiawan', 'email' => 'bambang.setiawan@example.com', 'phone' => '081234567802', 'institution' => 'RSUD Kota Nusantara', 'participant_type' => Registration::TYPE_DOKTER, 'status' => Registration::STATUS_TERDAFTAR],
                    ['name' => 'Sari Dewi Anggraini', 'email' => 'sari.dewi.dibatalkan@example.com', 'phone' => '081234567803', 'institution' => 'Puskesmas Melati', 'participant_type' => Registration::TYPE_TENAGA_KESEHATAN, 'status' => Registration::STATUS_DIBATALKAN],
                ],
            ],
            [
                'title' => 'Tata Laksana Gagal Jantung Akut di Instalasi Gawat Darurat',
                'description' => '<p>Webinar ini membahas tata laksana gagal jantung akut di instalasi gawat darurat, mulai dari penilaian awal, stabilisasi, hingga keputusan perawatan lanjutan.</p>',
                'speaker' => 'dr. Yusuf Hakim, Sp.JP, FIHA',
                'starts_at' => now()->addDays(14)->setTime(13, 0),
                'ends_at' => now()->addDays(14)->setTime(15, 30),
                'location' => 'Daring (Zoom)',
                'quota' => null,
                'registration_deadline' => now()->addDays(12)->setTime(23, 59),
                'is_published' => true,
                'poster' => 'webinars/04-poster-simposium-kardiologi-klinis.jpg',
                'registrations' => [
                    ['name' => 'Rizky Pratama', 'email' => 'rizky.pratama@example.com', 'phone' => '081234567804', 'institution' => 'RSUD Kota Nusantara', 'participant_type' => Registration::TYPE_DOKTER, 'status' => Registration::STATUS_TERDAFTAR],
                ],
            ],
            [
                'title' => 'Update Penanganan Diabetes Melitus Tipe 2',
                'description' => '<p>Webinar ini memaparkan pembaruan penanganan diabetes melitus tipe 2, termasuk pemilihan terapi oral dan injeksi secara rasional pada praktik klinis.</p>',
                'speaker' => 'dr. Maya Kusuma, Sp.PD, M.Kes',
                'starts_at' => now()->addDays(10)->setTime(9, 0),
                'ends_at' => now()->addDays(10)->setTime(12, 0),
                'location' => 'Auditorium Fakultas Kedokteran UJANG',
                'quota' => 2,
                'registration_deadline' => now()->addDays(8)->setTime(23, 59),
                'is_published' => true,
                'registrations' => [
                    ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@example.com', 'phone' => '081234567805', 'institution' => 'Puskesmas Melati', 'participant_type' => Registration::TYPE_TENAGA_KESEHATAN, 'status' => Registration::STATUS_TERDAFTAR],
                    ['name' => 'Andi Kurniawan', 'email' => 'andi.kurniawan@example.com', 'phone' => '081234567806', 'institution' => 'Umum', 'participant_type' => Registration::TYPE_UMUM, 'status' => Registration::STATUS_TERDAFTAR],
                ],
            ],
            [
                'title' => 'Workshop Penulisan dan Publikasi Jurnal Medis',
                'description' => '<p>Workshop ini membahas tahapan penulisan artikel ilmiah medis hingga proses publikasi pada jurnal bereputasi, termasuk etika publikasi dan pemilihan jurnal yang tepat.</p>',
                'speaker' => 'Prof. dr. Hendra Gunawan, M.P.H.',
                'starts_at' => now()->addDays(21)->setTime(13, 0),
                'ends_at' => now()->addDays(21)->setTime(16, 0),
                'location' => 'Ruang Seminar Fakultas Kedokteran UJANG',
                'quota' => 50,
                'registration_deadline' => now()->subDay()->setTime(23, 59),
                'is_published' => true,
                'registrations' => [
                    ['name' => 'Fitri Rahmawati', 'email' => 'fitri.rahmawati@example.com', 'phone' => '081234567807', 'institution' => 'Universitas Jagat Nusantara Gerhana', 'participant_type' => Registration::TYPE_MAHASISWA, 'status' => Registration::STATUS_TERDAFTAR],
                ],
            ],
            [
                'title' => 'Simposium Kegawatdaruratan Pediatrik',
                'description' => '<p>Simposium ini membahas kegawatdaruratan pediatrik yang paling sering ditemui, termasuk penilaian cepat anak sakit, syok, dan gangguan pernapasan pada anak.</p>',
                'speaker' => 'dr. Larasati Prameswari, Sp.A',
                'starts_at' => now()->subDays(7)->setTime(8, 30),
                'ends_at' => now()->subDays(7)->setTime(12, 0),
                'location' => 'Daring (Zoom)',
                'quota' => 100,
                'registration_deadline' => now()->subDays(9)->setTime(23, 59),
                'is_published' => true,
                'registrations' => [
                    ['name' => 'Putri Ayu Lestari', 'email' => 'putri.ayu@example.com', 'phone' => '081234567808', 'institution' => 'RSUD Kota Nusantara', 'participant_type' => Registration::TYPE_TENAGA_KESEHATAN, 'status' => Registration::STATUS_TERDAFTAR],
                    ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@example.com', 'phone' => '081234567809', 'institution' => 'Universitas Indonesia', 'participant_type' => Registration::TYPE_MAHASISWA, 'status' => Registration::STATUS_TERDAFTAR],
                ],
            ],
            [
                'title' => 'Etika Kedokteran dan Kecerdasan Buatan dalam Praktik Klinis',
                'description' => '<p>Webinar draf ini masih dalam tahap penyusunan materi dan belum diterbitkan untuk publik.</p>',
                'speaker' => 'dr. Aditya Prawira, M.H., M.Ked.Eth',
                'starts_at' => now()->addDays(30)->setTime(9, 0),
                'ends_at' => now()->addDays(30)->setTime(11, 0),
                'location' => 'Daring (Zoom)',
                'quota' => 50,
                'registration_deadline' => now()->addDays(28)->setTime(23, 59),
                'is_published' => false,
                'registrations' => [],
            ],
        ];

        foreach ($webinars as $data) {
            $registrations = $data['registrations'];
            unset($data['registrations']);

            $webinar = Webinar::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                $data + ['poster' => null]
            );

            foreach ($registrations as $registration) {
                Registration::updateOrCreate(
                    ['webinar_id' => $webinar->id, 'email' => $registration['email']],
                    $registration
                );
            }
        }
    }
}
