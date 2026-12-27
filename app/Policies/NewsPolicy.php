<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    /**
     * Izinkan melihat daftar berita (super_admin semua, editor hanya miliknya di controller).
     */
    public function viewAny(User $user): bool
    {
        return $user->can('berita.lihat');
    }

    /**
     * Izinkan melihat detail berita.
     * Editor hanya boleh melihat berita milik sendiri.
     */
    public function view(User $user, News $news): bool
    {
        if (! $user->can('berita.lihat')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor') && (int) $news->user_id === (int) $user->id;
    }

    /**
     * Izinkan menambah berita baru.
     */
    public function create(User $user): bool
    {
        return $user->can('berita.tambah');
    }

    /**
     * Izinkan mengubah berita.
     * Editor hanya boleh mengubah berita milik sendiri yang masih berstatus draft.
     */
    public function update(User $user, News $news): bool
    {
        if (! $user->can('berita.ubah')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor')
            && (int) $news->user_id === (int) $user->id
            && strtolower((string) $news->status) === 'draft';
    }

    /**
     * Hanya role dengan izin berita.hapus (super_admin) yang dapat menghapus berita.
     */
    public function delete(User $user, News $news): bool
    {
        return $user->can('berita.hapus');
    }

    /**
     * Hanya role dengan izin berita.terbitkan (super_admin) yang dapat menerbitkan berita.
     */
    public function publish(User $user, News $news): bool
    {
        return $user->can('berita.terbitkan');
    }
}
