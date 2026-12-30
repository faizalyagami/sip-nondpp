<?php

namespace App\Policies;

use App\Models\{Tagihan, User};

class TagihanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_keuangan', 'mahasiswa']);
    }

    public function view(User $user, Tagihan $tagihan): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin_keuangan'])) return true;
        return $user->mahasiswa && $tagihan->mahasiswa_id === $user->mahasiswa->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_keuangan']);
    }

    public function update(User $user, Tagihan $tagihan): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_keuangan']);
    }

    public function delete(User $user, Tagihan $tagihan): bool
    {
        return $user->hasRole('super_admin');
    }
}
