<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LeaderMessage extends Model
{
    protected $fillable = [
        'nama_pimpinan',
        'jabatan',
        'judul',
        'kutipan',
        'foto',
        'isi_sambutan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
