<?php

namespace App\Policies;

use App\Models\Agenda;
use App\Models\User;

class AgendaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('agenda.lihat');
    }

    public function view(User $user, Agenda $agenda): bool
    {
        if (! $user->can('agenda.lihat')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor') && (int) $agenda->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('agenda.tambah');
    }

    /**
     * Editor hanya boleh mengubah agenda milik sendiri yang masih berstatus Draft.
     */
    public function update(User $user, Agenda $agenda): bool
    {
        if (! $user->can('agenda.ubah')) {
            return false;
        }

        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('editor')
            && (int) $agenda->user_id === (int) $user->id
            && strtolower((string) $agenda->publikasi) === 'draft';
    }

    public function delete(User $user, Agenda $agenda): bool
    {
        return $user->can('agenda.hapus');
    }

    public function publish(User $user, Agenda $agenda): bool
    {
        return $user->can('agenda.terbitkan');
    }
}
