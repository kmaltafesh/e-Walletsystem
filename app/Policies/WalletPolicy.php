<?php

namespace App\Policies;

use App\Models\Wallet;
use App\Models\User;

class WalletPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function view(User $user, Wallet $wallet): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Wallet $wallet): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function delete(User $user, Wallet $wallet): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
