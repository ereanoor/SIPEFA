<?php

namespace App\Policies;

use App\Models\Location;
use App\Models\User;

class LocationPolicy
{
    /**
     * Hanya petugas yang dapat melihat daftar master lokasi.
     */
    public function viewAny(User $user): bool
    {
        return $user->isPetugas();
    }

    /**
     * Hanya petugas yang dapat melihat detail lokasi.
     */
    public function view(User $user, Location $location): bool
    {
        return $user->isPetugas();
    }

    /**
     * Hanya petugas yang dapat menambah data lokasi.
     */
    public function create(User $user): bool
    {
        return $user->isPetugas();
    }

    /**
     * Hanya petugas yang dapat mengubah data lokasi.
     */
    public function update(User $user, Location $location): bool
    {
        return $user->isPetugas();
    }

    /**
     * Hanya petugas yang dapat menghapus data lokasi.
     */
    public function delete(User $user, Location $location): bool
    {
        return $user->isPetugas();
    }
}
