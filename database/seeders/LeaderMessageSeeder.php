<?php

namespace Database\Seeders;

use App\Models\LeaderMessage;
use Illuminate\Database\Seeder;

class LeaderMessageSeeder extends Seeder
{
    public function run(): void
    {
        LeaderMessage::query()->updateOrCreate(
            ['nama_pimpinan' => 'Prof. Dr. H. Ahmad Fauzi, M.Ag.'],
            [
                'jabatan' => 'Rektor Universitas Islam Al-Hikmah',
                'judul' => 'Membangun Generasi Berilmu dan Berakhlak',
                'kutipan' => 'Pendidikan tinggi Islam harus menjadi oase keteladanan intelektual dan moral. Di UIA, setiap mahasiswa dibimbing untuk menguasai disiplin ilmunya secara mendalam sekaligus merawat adab sebagai fondasi pengabdian kepada umat dan bangsa.',
                'foto' => 'images/placeholder/rektor.jpg',
                'isi_sambutan' => implode("\n\n", [
                    'Assalamu\'alaikum warahmatullahi wabarakatuh.',
                    'Selamat datang di Portal Resmi Universitas Islam Al-Hikmah (UIA). Di tengah percepatan perubahan sosial dan teknologi, perguruan tinggi memiliki tanggung jawab besar bukan hanya menghasilkan lulusan yang cakap secara profesional, tetapi juga kokoh dalam integritas moral, moderasi beragama, serta kepedulian sosial.',
                    'Melalui integrasi khazanah keilmuan Islam dengan sains dan teknologi modern, UIA terus menghadirkan kurikulum adaptif, riset terapan yang berdampak, serta tradisi kajian ilmiah rutin yang menghidupkan atmosfer akademik di seluruh lingkungan kampus.',
                    'Semoga portal ini menjadi jendela informasi yang bermanfaat bagi calon mahasiswa, orang tua, mitra, alumni, dan masyarakat luas dalam mengenal serta berkolaborasi bersama Universitas Islam Al-Hikmah.',
                    'Wassalamu\'alaikum warahmatullahi wabarakatuh.',
                ]),
                'is_active' => true,
            ]
        );
    }
}
