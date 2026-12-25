<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['label' => 'SIAKAD', 'url' => 'https://siakad.ujang.ac.id', 'sort_order' => 1],
            ['label' => 'E-Learning', 'url' => 'https://elearning.ujang.ac.id', 'sort_order' => 2],
            ['label' => 'Perpustakaan', 'url' => 'https://perpustakaan.ujang.ac.id', 'sort_order' => 3],
        ];

        foreach ($links as $link) {
            SiteLink::updateOrCreate(['label' => $link['label']], $link);
        }
    }
}
