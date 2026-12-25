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
            ],
            [
                'name' => 'Perpustakaan Medika',
                'description' => 'Perpustakaan kedokteran dengan koleksi buku teks, jurnal ilmiah, dan akses sumber belajar digital untuk mahasiswa dan dosen.',
            ],
            [
                'name' => 'Ruang Simulasi OSCE',
                'description' => 'Ruang ujian Objective Structured Clinical Examination (OSCE) untuk melatih keterampilan komunikasi klinis, pemeriksaan, dan pengambilan keputusan.',
            ],
            [
                'name' => 'Rumah Sakit Pendidikan Mitra',
                'description' => 'Jejaring rumah sakit pendidikan mitra sebagai wahana pembelajaran klinis dan praktik profesi mahasiswa kedokteran.',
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
