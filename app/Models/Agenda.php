<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Agenda extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'jenis',
        'kategori',
        'pemateri',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'link',
        'gambar',
        'status_acara',
        'publikasi',
        'is_active',
        'is_featured',
        'urutan',
        'deskripsi',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'kuota' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('publikasi', 'Published');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('tanggal_mulai')->orderBy('jam_mulai');
    }

    /**
     * Agenda yang boleh tampil di halaman publik.
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->active()->published();
    }

    public function scopeOfJenis(Builder $query, string $jenis): Builder
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeOfKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori);
    }

    public function scopeOfStatus(Builder $query, string $status): Builder
    {
        return $query->where('status_acara', $status);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status_acara', 'Akan Datang')
            ->orderBy('tanggal_mulai')
            ->orderBy('jam_mulai');
    }

    /**
     * Filter agenda dalam satu bulan kalender (portabel lintas MySQL & PostgreSQL).
     */
    public function scopeInMonth(Builder $query, int $year, int $month): Builder
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $end = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return $query->whereBetween('tanggal_mulai', [$start, $end]);
    }
}
