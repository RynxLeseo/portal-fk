<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Laboratorium Klinik Terpadu',
                'description' => 'Laboratorium keterampilan klinis dan diagnostik yang mendukung pembelajaran pemeriksaan pasien, simulasi prosedur, dan penggunaan alat diagnostik dasar.',
                'image' => 'facilities/02-laboratorium-riset-biomedis-fk-ujang.jpg',
            ],
            [
                'name' => 'Perpustakaan Medika',
                'description' => 'Perpustakaan kedokteran dengan koleksi buku teks, jurnal ilmiah, dan akses sumber belajar digital untuk mahasiswa dan dosen.',
                'image' => 'facilities/01-gedung-fakultas-kedokteran-ujang.jpg',
            ],
            [
                'name' => 'Ruang Simulasi OSCE',
                'description' => 'Ruang ujian Objective Structured Clinical Examination (OSCE) untuk melatih keterampilan komunikasi klinis, pemeriksaan, dan pengambilan keputusan.',
                'image' => 'facilities/07-peresmian-laboratorium-simulasi-klinis.jpg',
            ],
            [
                'name' => 'Rumah Sakit Pendidikan Mitra',
                'description' => 'Jejaring rumah sakit pendidikan mitra sebagai wahana pembelajaran klinis dan praktik profesi mahasiswa kedokteran.',
                'image' => 'facilities/06-pelantikan-dokter-baru-fk-ujang.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility + ['image' => null]
            );
        }
    }
}
