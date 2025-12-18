<?php

namespace App\Policies;

use App\Models\Topup;
use App\Models\User;

class TopupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('agent');
    }

    public function view(User $user, Topup $topup): bool
    {
        return $user->hasRole('admin') || ($user->hasRole('agent'));
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('agent');
    }

    public function update(User $user, Topup $topup): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Topup $topup): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
