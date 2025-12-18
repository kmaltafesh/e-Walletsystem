<?php

namespace App\Policies;

use App\Models\RechargePoint;
use App\Models\User;

class RechargePointPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function view(User $user, RechargePoint $rp): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, RechargePoint $rp): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function delete(User $user, RechargePoint $rp): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
