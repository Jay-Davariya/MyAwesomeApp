<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttendancePolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view attendances');
    }

    public function view(User $user, Attendance $attendance): bool
    {
        return $user->hasPermissionTo('view attendances');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('mark attendances');
    }

    public function update(User $user, Attendance $attendance): bool
    {
        return $user->hasPermissionTo('mark attendances');
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->hasPermissionTo('view attendances');
    }
}
