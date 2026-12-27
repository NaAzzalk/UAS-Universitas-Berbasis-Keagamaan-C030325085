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
                'eyebrow' => 'Portal Akademik Resmi UIA',
                'judul' => 'Membina Ilmu, Meneguhkan Adab, Mencerahkan Peradaban',
                'subjudul' => 'Memadukan tradisi keilmuan Islam otentik dengan riset dan inovasi teknologi modern untuk melahirkan pemimpin masa depan yang berintegritas.',
                'gambar' => 'images/placeholder/hero-kampus.jpg',
                'teks_tombol' => 'Jelajahi Program Studi',
                'tautan_tombol' => '/program-studi',
                'teks_tombol_sekunder' => 'Lihat Agenda Kajian',
                'tautan_tombol_sekunder' => '/agenda',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Kajian & Diskursus Ilmiah',
                'judul' => 'Merawat Tradisi Keilmuan di Tengah Tantangan Era Digital',
                'subjudul' => 'Ikuti rangkaian kajian tafsir tematik, halaqah hadits, dan seminar nasional terbuka untuk sivitas akademika serta masyarakat umum.',
                'gambar' => 'images/placeholder/agenda-tafsir.jpg',
                'teks_tombol' => 'Buka Kalender Agenda',
                'tautan_tombol' => '/agenda?mode=kalender',
                'teks_tombol_sekunder' => 'Berita Kampus',
                'tautan_tombol_sekunder' => '/berita',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Kampus Berdaya Saing Global',
                'judul' => 'Jejaring Riset dan Kemitraan Akademik Internasional',
                'subjudul' => 'Program pertukaran mahasiswa, kolaborasi riset lintas disiplin, dan lingkungan belajar terpadu berstandar unggul.',
                'gambar' => 'images/placeholder/berita-wisuda.jpg',
                'teks_tombol' => 'Kenali Fasilitas',
                'tautan_tombol' => '/#fasilitas',
                'teks_tombol_sekunder' => 'Pengumuman Resmi',
                'tautan_tombol_sekunder' => '/pengumuman',
                'urutan' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['urutan' => $slide['urutan']],
                $slide
            );
        }
    }
}
