<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'nama_institusi',
        'singkatan',
        'tagline',
        'logo',
        'alamat',
        'telepon',
        'email',
        'jam_layanan',
        'facebook',
        'instagram',
        'youtube',
        'teks_footer',
    ];

    /**
     * Mengambil satu baris pengaturan identitas situs saat ini.
     */
    public static function current(): ?self
    {
        return static::query()->first();
    }
}
