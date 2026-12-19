<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Hanya petugas yang dapat melihat daftar akun pengguna.
     */
    public function viewAny(User $actor): bool
    {
        return $actor->isPetugas();
    }

    /**
     * Hanya petugas yang dapat membuat akun pengguna baru.
     */
    public function create(User $actor): bool
    {
        return $actor->isPetugas();
    }

    /**
     * Hanya petugas yang dapat mengubah akun pengguna.
     */
    public function update(User $actor, User $target): bool
    {
        return $actor->isPetugas();
    }

    /**
     * Petugas dapat menghapus akun lain, tetapi tidak dapat menghapus akunnya sendiri.
     */
    public function delete(User $actor, User $target): bool
    {
        return $actor->isPetugas() && $actor->id !== $target->id;
    }
}
