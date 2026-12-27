<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'lampiran',
        'tanggal_terbit',
        'tanggal_berakhir',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Pengumuman yang belum melewati tanggal berakhir (atau tanpa batas akhir).
     */
    public function scopeNotExpired(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where(function (Builder $sub) use ($today) {
            $sub->whereNull('tanggal_berakhir')
                ->orWhere('tanggal_berakhir', '>=', $today);
        });
    }
}
