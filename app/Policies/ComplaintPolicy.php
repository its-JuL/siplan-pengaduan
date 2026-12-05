<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

/**
 * Otorisasi tingkat data untuk pengaduan.
 * Didaftarkan otomatis oleh Laravel (konvensi nama Model -> Policy).
 * Dipakai di controller via $this->authorize() / Gate::authorize() dan di Blade via @can.
 */
class ComplaintPolicy
{
    /** Melihat detail pengaduan. */
    public function view(User $user, Complaint $complaint): bool
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return true;
        }

        return $user->isPelapor() && $complaint->user_id === $user->id;
    }

    /** Membuat pengaduan baru (hanya pelapor). */
    public function create(User $user): bool
    {
        return $user->isPelapor();
    }

    /**
     * Mengubah status / menambah tindak lanjut.
     * Hanya petugas, untuk laporan yang belum ditugaskan atau ditugaskan kepadanya,
     * dan selama laporan belum berstatus final (Selesai/Ditolak).
     */
    public function process(User $user, Complaint $complaint): bool
    {
        if (! $user->isPetugas() || $complaint->status->isFinal()) {
            return false;
        }

        return $complaint->assigned_to === null || $complaint->assigned_to === $user->id;
    }

    /** Menugaskan petugas (hanya administrator). */
    public function assign(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin() && ! $complaint->status->isFinal();
    }
}
