<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Member;
use Illuminate\Auth\Access\HandlesAuthorization;

class MemberPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view members');
    }

    public function view(User $user, Member $member): bool
    {
        return $user->hasPermissionTo('view members');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create members');
    }

    public function update(User $user, Member $member): bool
    {
        return $user->hasPermissionTo('edit members');
    }

    public function delete(User $user, Member $member): bool
    {
        return $user->hasPermissionTo('delete members');
    }
}
