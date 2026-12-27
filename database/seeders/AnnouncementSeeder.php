<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'superadmin@uia.ac.id')->first() ?? User::query()->first();

        $items = [
            [
                'judul' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'isi' => "Diberitahukan kepada seluruh mahasiswa aktif Universitas Islam Al-Hikmah bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap Tahun Akademik 2026/2027 dilaksanakan pada tanggal 11 hingga 22 Januari 2027.\n\nMahasiswa wajib berkonsultasi dengan Dosen Pembimbing Akademik sebelum melakukan validasi mata kuliah.",
                'lampiran' => 'dokumen/jadwal-krs-genap-2026-2027.pdf',
                'tanggal_terbit' => '2026-12-24',
                'tanggal_berakhir' => '2027-01-25',
                'status' => 'published',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Pembukaan Beasiswa Tahfidz & Prestasi Akademik',
                'slug' => 'pembukaan-beasiswa-tahfidz-dan-prestasi-akademik',
                'isi' => "Universitas Islam Al-Hikmah membuka pendaftaran Beasiswa Tahfidz Al-Qur'an (minimal hafalan 10 juz) dan Beasiswa Prestasi Akademik untuk semester genap 2026/2027.\n\nBerkas persyaratan dikumpulkan melalui bagian kemahasiswaan paling lambat 18 Januari 2027.",
                'lampiran' => 'dokumen/panduan-uas-ganjil-cbt.pdf',
                'tanggal_terbit' => '2026-12-20',
                'tanggal_berakhir' => '2027-01-20',
                'status' => 'published',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Panduan Pelaksanaan UAS Ganjil Berbasis CBT',
                'slug' => 'panduan-pelaksanaan-uas-ganjil-berbasis-cbt',
                'isi' => "Seluruh peserta Ujian Akhir Semester (UAS) Ganjil dimohon membaca panduan tata tertib ujian berbasis Computer Based Test (CBT) yang terlampir.\n\nPeserta diharapkan hadir minimal 20 menit sebelum jadwal ujian dimulai.",
                'lampiran' => 'dokumen/panduan-uas-ganjil-cbt.pdf',
                'tanggal_terbit' => '2026-12-15',
                'tanggal_berakhir' => '2027-01-10',
                'status' => 'published',
                'user_id' => $admin->id,
            ],
            [
                'judul' => 'Edaran Libur Akhir Tahun & Layanan Administrasi',
                'slug' => 'edaran-libur-akhir-tahun-layanan-administrasi',
                'isi' => "Layanan administrasi tatap muka di kampus tutup sementara pada tanggal 31 Desember 2026 hingga 1 Januari 2027 dan kembali beroperasi normal pada Senin, 4 Januari 2027.",
                'lampiran' => 'dokumen/edaran-libur-akhir-tahun.pdf',
                'tanggal_terbit' => '2026-12-09',
                'tanggal_berakhir' => '2027-01-05',
                'status' => 'published',
                'user_id' => $admin->id,
            ],
        ];

        foreach ($items as $item) {
            Announcement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
