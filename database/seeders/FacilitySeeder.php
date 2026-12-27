<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Masjid Kampus Al-Hikmah',
                'deskripsi' => 'Pusat ibadah berkapasitas 2.500 jamaah sekaligus ruang utama kajian ilmiah dan pembinaan spiritual mahasiswa.',
                'gambar' => 'images/placeholder/fasilitas-masjid.jpg',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama' => 'Perpustakaan Terpadu',
                'deskripsi' => 'Koleksi buku akademik, jurnal digital internasional, serta ruang baca kitab turats yang tenang dan modern.',
                'gambar' => 'images/placeholder/fasilitas-perpustakaan.jpg',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama' => 'Auditorium Utama',
                'deskripsi' => 'Gedung serbaguna berstandar akustik modern untuk wisuda, seminar nasional, dan konferensi internasional.',
                'gambar' => 'images/placeholder/agenda-simposium.jpg',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama' => 'Laboratorium Terpadu',
                'deskripsi' => 'Fasilitas praktikum rekayasa perangkat lunak, riset data, dan multimedia untuk menunjang inovasi mahasiswa.',
                'gambar' => 'images/placeholder/fasilitas-lab.jpg',
                'urutan' => 4,
                'is_active' => true,
            ],
            [
                'nama' => 'Ma\'had Al-Jami\'ah',
                'deskripsi' => 'Asrama pembinaan mahasiswa berbasis tradisi pesantren untuk memperkuat bahasa Arab, tahfidz, dan akhlak mulia.',
                'gambar' => 'images/placeholder/agenda-hadits.jpg',
                'urutan' => 5,
                'is_active' => true,
            ],
            [
                'nama' => 'Pusat Kesehatan & Olahraga',
                'deskripsi' => 'Klinik pratama sivitas akademika dan sarana kebugaran terbuka untuk mendukung keseimbangan akademik serta kesehatan.',
                'gambar' => 'images/placeholder/agenda-dzikir.jpg',
                'urutan' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Facility::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
