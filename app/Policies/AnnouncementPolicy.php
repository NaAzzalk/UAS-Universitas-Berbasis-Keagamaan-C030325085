<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    /**
     * Izinkan melihat daftar pengumuman (super_admin semua, editor hanya miliknya di controller).
     */
    public function viewAny(User $user): bool
    {
        return $user->can('pengumuman.lihat');
    }

    /**
     * Izinkan melihat detail pengumuman.
     * Editor hanya boleh melihat pengumuman milik sendiri.
     */
    public function view(User $user, Announcement $announcement): bool
    {
        if (! $user->can('pengumuman.lihat')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor') && (int) $announcement->user_id === (int) $user->id;
    }

    /**
     * Izinkan menambah pengumuman baru.
     */
    public function create(User $user): bool
    {
        return $user->can('pengumuman.tambah');
    }

    /**
     * Izinkan mengubah pengumuman.
     * Editor hanya boleh mengubah pengumuman milik sendiri yang masih berstatus draft.
     */
    public function update(User $user, Announcement $announcement): bool
    {
        if (! $user->can('pengumuman.ubah')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor')
            && (int) $announcement->user_id === (int) $user->id
            && strtolower((string) $announcement->status) === 'draft';
    }

    /**
     * Hanya role dengan izin pengumuman.hapus (super_admin) yang dapat menghapus pengumuman.
     */
    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.hapus');
    }

    /**
     * Hanya role dengan izin pengumuman.terbitkan (super_admin) yang dapat menerbitkan pengumuman.
     */
    public function publish(User $user, Announcement $announcement): bool
    {
        return $user->can('pengumuman.terbitkan');
    }
}
