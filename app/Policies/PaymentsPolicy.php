<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->hasRole(['admin', 'agent']);
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
