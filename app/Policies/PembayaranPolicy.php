<?php

namespace App\Policies;

use App\Models\{Pembayaran, User};

class PembayaranPolicy
{
    public function view(User $user, Pembayaran $pembayaran): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin_keuangan'])) return true;
        return $user->mahasiswa && $pembayaran->mahasiswa_id === $user->mahasiswa->id;
    }

    public function create(User $user, ?\App\Models\Tagihan $tagihan = null): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin_keuangan'])) return true;
        if (!$user->mahasiswa || !$tagihan) return false;
        return $tagihan->mahasiswa_id === $user->mahasiswa->id;
    }

    public function verify(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_keuangan']);
    }
}
