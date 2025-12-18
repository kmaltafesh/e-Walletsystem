<?php

namespace App\Policies;

use App\Models\RechargeTransaction;
use App\Models\User;

class RechargeTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function view(User $user, RechargeTransaction $rt): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, RechargeTransaction $rt): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function delete(User $user, RechargeTransaction $rt): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
