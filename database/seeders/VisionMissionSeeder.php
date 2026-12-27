<?php

namespace Database\Seeders;

use App\Models\VisionMission;
use Illuminate\Database\Seeder;

class VisionMissionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'jenis' => 'visi',
                'isi' => 'Menjadi universitas Islam terkemuka di Asia Tenggara yang unggul dalam integrasi ilmu pengetahuan, teknologi, dan adab Qurani pada tahun 2035.',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jenis' => 'misi',
                'isi' => 'Menyelenggarakan pendidikan tinggi bermutu yang memadukan khazanah keilmuan Islam dan sains kontemporer.',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jenis' => 'misi',
                'isi' => 'Mengembangkan riset terapan dan publikasi ilmiah bereputasi yang memberi solusi nyata bagi masyarakat.',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'jenis' => 'misi',
                'isi' => 'Membina karakter sivitas akademika yang berakhlak mulia, moderat, dan berjiwa kepemimpinan amanah.',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'jenis' => 'misi',
                'isi' => 'Memperluas jejaring kemitraan global dengan perguruan tinggi, lembaga keislaman, dan industri strategis.',
                'urutan' => 4,
                'is_active' => true,
            ],
            [
                'jenis' => 'tujuan',
                'isi' => 'Menghasilkan lulusan berintegritas yang kompeten secara akademik maupun profesional.',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'jenis' => 'tujuan',
                'isi' => 'Mewujudkan tata kelola universitas yang transparan, akuntabel, dan berorientasi mutu berkelanjutan.',
                'urutan' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            VisionMission::query()->updateOrCreate(
                ['jenis' => $item['jenis'], 'urutan' => $item['urutan']],
                $item
            );
        }
    }
}
