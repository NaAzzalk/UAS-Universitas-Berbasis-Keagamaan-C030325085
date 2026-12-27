<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(
            ['email' => 'humas@uia.ac.id'],
            [
                'nama_institusi' => 'Universitas Islam Al-Hikmah',
                'singkatan' => 'UIA Al-Hikmah',
                'tagline' => 'Ilmu • Adab • Peradaban',
                'logo' => null,
                'alamat' => 'Jl. Pendidikan Islam No. 88, Ciputat Timur, Tangerang Selatan, Banten 15412',
                'telepon' => '(021) 7452-8810',
                'jam_layanan' => 'Senin–Jumat, 08.00–16.00 WIB',
                'facebook' => 'https://facebook.com/uialhikmah',
                'instagram' => 'https://instagram.com/uialhikmah',
                'youtube' => 'https://youtube.com/@uialhikmah',
                'teks_footer' => '© 2026 Universitas Islam Al-Hikmah. Hak cipta dilindungi.',
            ]
        );
    }
}
