<?php

namespace Database\Seeders;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'superadmin@uia.ac.id')->first() ?? User::query()->first();
        $editor = User::query()->where('email', 'editor@uia.ac.id')->first() ?? $admin;

        $items = [
            [
                'judul' => 'Program Studi PAI Raih Akreditasi Unggul BAN-PT',
                'slug' => 'prodi-pai-raih-akreditasi-unggul-ban-pt',
                'kategori' => 'Prestasi',
                'ringkasan' => 'Pencapaian peringkat akreditasi tertinggi berkat inovasi kurikulum integratif, publikasi dosen, dan keterlibatan alumni di tingkat nasional.',
                'isi' => implode("\n\n", [
                    'Program Studi Pendidikan Agama Islam (PAI) Universitas Islam Al-Hikmah resmi meraih peringkat Akreditasi Unggul dari Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT) untuk periode lima tahun mendatang.',
                    'Capaian ini merupakan buah dari kolaborasi berkelanjutan antara pimpinan fakultas, dosen, mahasiswa, tenaga kependidikan, serta para alumni yang konsisten meningkatkan mutu pembelajaran berbasis riset dan teknologi pendidikan.',
                    'Rektor UIA menyampaikan apresiasi mendalam dan berharap prestasi ini mendorong seluruh program studi lain untuk terus memperkuat budaya mutu akademik serta pelayanan kepada masyarakat.',
                ]),
                'gambar_sampul' => 'images/placeholder/berita-pai.jpg',
                'status' => 'published',
                'tanggal_terbit' => '2026-12-22',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Wisuda ke-24 UIA Luluskan 840 Sarjana dan Magister',
                'slug' => 'wisuda-ke-24-uia-luluskan-840-sarjana-magister',
                'kategori' => 'Akademik',
                'ringkasan' => 'Prosesi berlangsung khidmat di Auditorium Utama dengan pesan pengabdian, etika keilmuan, dan kesiapan berkontribusi bagi masyarakat.',
                'isi' => implode("\n\n", [
                    'Universitas Islam Al-Hikmah kembali menyelenggarakan Sidang Senat Terbuka Wisuda ke-24 yang mengukuhkan 840 lulusan program Sarjana (S1) dan Magister (S2) dari berbagai fakultas.',
                    'Dalam orasi ilmiahnya, pimpinan universitas menekankan pentingnya memadukan kompetensi profesional dengan keteladanan akhlak karimah agar lulusan mampu menjadi solusi nyata di tengah masyarakat.',
                    'Wisuda kali ini juga menganugerahkan penghargaan kepada 12 lulusan berprestasi akademik terbaik serta penerima beasiswa tahfidz Al-Qur\'an.',
                ]),
                'gambar_sampul' => 'images/placeholder/berita-wisuda.jpg',
                'status' => 'published',
                'tanggal_terbit' => '2026-12-18',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Mahasiswa UIA Juara 1 Debat Ekonomi Islam Nasional',
                'slug' => 'mahasiswa-uia-juara-1-debat-ekonomi-islam-nasional',
                'kategori' => 'Kemahasiswaan',
                'ringkasan' => 'Tim delegasi Fakultas Ekonomi dan Bisnis Islam mengungguli 32 perguruan tinggi dalam kompetisi debat ilmiah tingkat nasional.',
                'isi' => implode("\n\n", [
                    'Delegasi mahasiswa Program Studi Ekonomi Syariah UIA berhasil menyabet Juara 1 pada ajang Kompetisi Debat Ekonomi Islam Nasional 2026 yang diikuti 32 universitas dari seluruh Indonesia.',
                    'Argumentasi berbasis data empiris, penguasaan maqashid syariah, dan kemampuan komunikasi yang runtut menjadi keunggulan utama tim UIA pada babak final.',
                ]),
                'gambar_sampul' => 'images/placeholder/berita-debat.jpg',
                'status' => 'published',
                'tanggal_terbit' => '2026-12-12',
                'user_id' => $editor->id,
            ],
            [
                'judul' => 'Penandatanganan MoU Pertukaran Mahasiswa dengan Al-Azhar',
                'slug' => 'penandatanganan-mou-pertukaran-mahasiswa-al-azhar',
                'kategori' => 'Kerja Sama',
                'ringkasan' => 'Membuka peluang riset bersama, kuliah tamu internasional, dan program beasiswa studi musim gugur di Kairo.',
                'isi' => implode("\n\n", [
                    'Universitas Islam Al-Hikmah menandatangani nota kesepahaman (MoU) kerja sama akademik dengan mitra perguruan tinggi di Kairo untuk memperkuat jejaring keilmuan global.',
                    'Ruang lingkup kerja sama meliputi pertukaran mahasiswa dan dosen, penyelenggaraan seminar internasional bersama, serta akses digital terhadap koleksi manuskrip keislaman.',
                ]),
                'gambar_sampul' => 'images/placeholder/berita-alazhar.jpg',
                'status' => 'published',
                'tanggal_terbit' => '2026-12-05',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Workshop Penulisan Jurnal Bereputasi bagi Dosen Muda',
                'slug' => 'workshop-penulisan-jurnal-bereputasi-dosen-muda',
                'kategori' => 'Riset',
                'ringkasan' => 'LPPM memfasilitasi pendampingan publikasi artikel ilmiah terindeks nasional dan internasional selama dua hari penuh.',
                'isi' => implode("\n\n", [
                    'Sebanyak 45 dosen muda mengikuti workshop intensif strategi penulisan dan publikasi jurnal ilmiah bereputasi yang diselenggarakan LPPM UIA selama dua hari.',
                    'Materi mencakup struktur artikel empiris, manajemen referensi modern, pemilihan jurnal sasaran yang kredibel, serta simulasi tanggapan terhadap catatan reviewer.',
                ]),
                'gambar_sampul' => 'images/placeholder/agenda-lokakarya.jpg',
                'status' => 'published',
                'tanggal_terbit' => '2026-11-28',
                'user_id' => $editor->id,
            ],
            [
                'judul' => 'Revitalisasi Perpustakaan Digital & Ruang Koleksi Turats',
                'slug' => 'revitalisasi-perpustakaan-digital-ruang-turats',
                'kategori' => 'Fasilitas',
                'ringkasan' => 'Draf liputan pembaruan area baca kolaboratif, akses ribuan jurnal daring, dan katalog digital kitab klasik.',
                'isi' => implode("\n\n", [
                    'Perpustakaan Terpadu UIA merampungkan revitalisasi lantai dua dengan menghadirkan ruang diskusi kelompok kedap suara serta ruang khusus koleksi kitab turats terindeks.',
                ]),
                'gambar_sampul' => 'images/placeholder/fasilitas-perpustakaan.jpg',
                'status' => 'draft',
                'tanggal_terbit' => null,
                'user_id' => $editor->id,
            ],
        ];

        foreach ($items as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
