<?php

namespace Database\Seeders;

use App\Models\SystemLink;
use Illuminate\Database\Seeder;

class SystemLinkSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Perpustakaan Digital',
                'url' => '/#fasilitas',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama' => 'Kalender Agenda UIA',
                'url' => '/agenda?mode=kalender',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama' => 'Arsip Pengumuman',
                'url' => '/pengumuman',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama' => 'Katalog Program Studi',
                'url' => '/program-studi',
                'urutan' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            SystemLink::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
