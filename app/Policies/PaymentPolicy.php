<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payment;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view payments');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->hasPermissionTo('view payments');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create payments');
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->hasPermissionTo('edit payments');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->hasPermissionTo('delete payments');
    }
}
