<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_PELANGGAN], true);
    }

    public function view(User $user, Pesanan $pesanan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $pesanan->pelanggan?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === User::ROLE_PELANGGAN;
    }

    public function updateStatus(User $user, Pesanan $pesanan): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Pesanan $pesanan): bool
    {
        if ($pesanan->status !== 'menunggu') {
            return false;
        }

        return $user->isAdmin() || $pesanan->pelanggan?->user_id === $user->id;
    }
}
