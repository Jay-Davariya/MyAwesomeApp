<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Auth\Access\HandlesAuthorization;

class PlanPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view plans');
    }

    public function view(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('view plans');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create plans');
    }

    public function update(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('edit plans');
    }

    public function delete(User $user, Plan $plan): bool
    {
        return $user->hasPermissionTo('delete plans');
    }
}
