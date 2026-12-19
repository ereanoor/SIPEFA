<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    /**
     * Kedua peran dapat membuka daftar laporan (petugas melihat semua, pelapor hanya miliknya).
     */
    public function viewAny(User $user): bool
    {
        return $user->isPetugas() || $user->isPelapor();
    }

    /**
     * Petugas dapat melihat semua laporan; pelapor hanya boleh melihat laporan miliknya sendiri.
     */
    public function view(User $user, Report $report): bool
    {
        return $user->isPetugas() || $report->user_id === $user->id;
    }

    /**
     * Hanya pelapor yang membuat laporan baru.
     */
    public function create(User $user): bool
    {
        return $user->isPelapor();
    }

    /**
     * Pelapor hanya boleh mengedit laporannya sendiri selama status masih "baru".
     */
    public function update(User $user, Report $report): bool
    {
        return $user->isPelapor()
            && $report->user_id === $user->id
            && $report->isEditableByPelapor();
    }

    /**
     * Pelapor hanya boleh membatalkan laporannya sendiri selama status masih "baru".
     */
    public function delete(User $user, Report $report): bool
    {
        return $user->isPelapor()
            && $report->user_id === $user->id
            && $report->isEditableByPelapor();
    }

    /**
     * Hanya petugas yang dapat mengubah status, prioritas, dan catatan tindak lanjut.
     */
    public function updateStatus(User $user, Report $report): bool
    {
        return $user->isPetugas();
    }

    /**
     * Hanya petugas yang dapat menandai laporan sebagai duplikat.
     */
    public function markDuplicate(User $user, Report $report): bool
    {
        return $user->isPetugas();
    }
}
