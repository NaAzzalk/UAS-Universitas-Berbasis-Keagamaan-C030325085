<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Nadia Azzahra, S.E.',
                'asal_status' => 'Alumni 2023 • Ekonomi Syariah',
                'isi_testimoni' => 'Pembinaan riset dan adab di UIA membentuk kesiapan saya saat berkarier di lembaga perbankan syariah nasional.',
                'foto' => null,
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama' => 'Muhammad Farhan',
                'asal_status' => 'Mahasiswa Semester 6 • PAI',
                'isi_testimoni' => 'Suasana masjid kampus, perpustakaan yang nyaman, dan kajian ilmiah rutin membuat proses kuliah terasa sangat bermakna.',
                'foto' => null,
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama' => 'Ir. Hendra Kusuma',
                'asal_status' => 'Mitra Industri Teknologi',
                'isi_testimoni' => 'Lulusan Teknik Informatika UIA memiliki kompetensi teknis yang kuat sekaligus etika profesional yang sangat baik.',
                'foto' => null,
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama' => 'Dr. Hj. Aisyah Malik, M.Pd.',
                'asal_status' => 'Orang Tua Mahasiswa',
                'isi_testimoni' => 'Kami merasa tenang melihat lingkungan kampus yang kondusif, ramah, dan konsisten menanamkan kedisiplinan serta akhlak mulia.',
                'foto' => null,
                'urutan' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::query()->updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
