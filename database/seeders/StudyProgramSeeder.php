<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Program Studi Kedokteran',
                'slug' => 'program-studi-kedokteran',
                'degree' => 'Sarjana Kedokteran (S.Ked)',
                'description' => 'Program studi jenjang sarjana yang menyelenggarakan pendidikan kedokteran berbasis kompetensi dengan penekanan pada integrasi sains dasar, klinis, dan kedokteran komunitas.',
                'image' => 'study-programs/02-laboratorium-riset-biomedis-fk-ujang.jpg',
            ],
            [
                'name' => 'Program Studi Pendidikan Profesi Dokter',
                'slug' => 'program-studi-pendidikan-profesi-dokter',
                'degree' => 'Profesi Dokter (dr.)',
                'description' => 'Program pendidikan profesi dokter yang menyiapkan lulusan untuk praktik kedokteran yang aman dan profesional melalui pembelajaran klinis terstruktur di rumah sakit pendidikan dan jejaring fasilitas kesehatan mitra.',
                'image' => 'study-programs/07-peresmian-laboratorium-simulasi-klinis.jpg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program + ['image' => null]
            );
        }
    }
}
