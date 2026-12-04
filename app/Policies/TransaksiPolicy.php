<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

class TransaksiPolicy
{
    public function pay(User $user, Transaksi $transaksi): bool
    {
        return in_array($user->role, ['penyewa', 'user'], true)
            && $transaksi->user_id === $user->id;
    }

    public function process(User $user, Transaksi $transaksi): bool
    {
        return in_array($user->role, ['admin', 'petugas'], true);
    }
}
