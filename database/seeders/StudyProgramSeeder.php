<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'Pendidikan Agama Islam',
                'slug' => 'pendidikan-agama-islam',
                'jenjang' => 'S1/S2',
                'fakultas' => 'Fakultas Tarbiyah dan Keguruan',
                'deskripsi' => 'Menyiapkan pendidik, pengembang kurikulum, dan akademisi pendidikan Islam yang inovatif, berwawasan moderasi, serta adaptif terhadap pembelajaran digital.',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Dr. H. Rahmat Hidayat, M.Pd.I.',
                'gambar' => 'images/placeholder/prodi-pai.jpg',
                'urutan' => 1,
                'is_active' => true,
            ],
            [
                'nama' => 'Ekonomi Syariah',
                'slug' => 'ekonomi-syariah',
                'jenjang' => 'S1/S2',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis Islam',
                'deskripsi' => 'Fokus pada pengembangan keuangan syariah, perbankan, filantropi Islam, serta kewirausahaan halal berbasis riset pasar dan etika bisnis Islami.',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Prof. Dr. Hj. Siti Rahmawati, M.E.',
                'gambar' => 'images/placeholder/prodi-esy.jpg',
                'urutan' => 2,
                'is_active' => true,
            ],
            [
                'nama' => 'Hukum Keluarga Islam',
                'slug' => 'hukum-keluarga-islam',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Syariah dan Hukum',
                'deskripsi' => 'Mengkaji hukum keluarga, peradilan agama, mediasi, serta regulasi wakaf dan waris secara komprehensif melalui perpaduan fikih klasik dan hukum positif Indonesia.',
                'akreditasi' => 'Baik Sekali',
                'nama_ketua_prodi' => 'Dr. Hj. Nurul Hidayah, M.H.I.',
                'gambar' => 'images/placeholder/prodi-hki.jpg',
                'urutan' => 3,
                'is_active' => true,
            ],
            [
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Sains dan Teknologi',
                'deskripsi' => 'Mengintegrasikan rekayasa perangkat lunak, kecerdasan buatan, dan keamanan siber dengan nilai etika keilmuan Islam untuk membangun teknologi yang bermaslahat.',
                'akreditasi' => 'Baik Sekali',
                'nama_ketua_prodi' => 'Ir. Rizky Maulana, M.Kom.',
                'gambar' => 'images/placeholder/agenda-lokakarya.jpg',
                'urutan' => 4,
                'is_active' => true,
            ],
            [
                'nama' => 'Ilmu Al-Qur\'an dan Tafsir',
                'slug' => 'ilmu-al-quran-dan-tafsir',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Ushuluddin',
                'deskripsi' => 'Mendalami ulumul Qur\'an, metodologi tafsir klasik hingga kontemporer, serta kajian tematik untuk menjawab persoalan kebangsaan dan kemanusiaan.',
                'akreditasi' => 'Unggul',
                'nama_ketua_prodi' => 'Dr. KH. M. Luthfi Hakim, M.A.',
                'gambar' => 'images/placeholder/agenda-tafsir.jpg',
                'urutan' => 5,
                'is_active' => true,
            ],
            [
                'nama' => 'Manajemen Bisnis Syariah',
                'slug' => 'manajemen-bisnis-syariah',
                'jenjang' => 'D4/S1',
                'fakultas' => 'Fakultas Ekonomi dan Bisnis Islam',
                'deskripsi' => 'Membentuk manajer operasional, pemasaran, dan sumber daya insani yang mahir mengelola bisnis berkelanjutan berlandaskan prinsip kejujuran dan keadilan.',
                'akreditasi' => 'Baik',
                'nama_ketua_prodi' => 'Dr. H. Arif Budiman, M.M.',
                'gambar' => 'images/placeholder/berita-debat.jpg',
                'urutan' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
