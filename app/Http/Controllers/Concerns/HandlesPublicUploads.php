<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper terpusat untuk unggah, penggantian, penghapusan, dan resolusi URL berkas publik.
 */
trait HandlesPublicUploads
{
    /**
     * Menyimpan berkas unggahan ke disk public dan menghapus berkas lama bila ada.
     */
    protected function storePublicFile(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $newPath = $file->store(trim($directory, '/'), 'public');

        if ($oldPath) {
            $this->deletePublicFile($oldPath);
        }

        return $newPath;
    }

    /**
     * Menghapus berkas dari disk public (mengabaikan aset statis bawaan & URL eksternal).
     */
    protected function deletePublicFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (
            str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, 'images/placeholder/')
            || str_starts_with($path, 'images/demo/')
            || str_starts_with($path, 'dokumen/')
        ) {
            return;
        }

        $normalized = ltrim($path, '/');
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }

    /**
     * Menghasilkan URL publik penuh untuk aset placeholder/statis maupun file storage/app/public.
     */
    protected function resolvePublicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (
            str_starts_with($normalized, 'images/')
            || str_starts_with($normalized, 'dokumen/')
        ) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    }

    /**
     * Membuat slug unik untuk model Eloquent (dengan suffix angka bila terjadi duplikasi).
     */
    protected function generateUniqueSlug(string $modelClass, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
