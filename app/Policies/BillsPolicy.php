<?php

namespace App\Policies;

use App\Models\Bill;
use App\Models\User;

class BillsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function view(User $user, Bill $bill): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Bill $bill): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function delete(User $user, Bill $bill): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
