<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PushNotification;
use Illuminate\Auth\Access\HandlesAuthorization;

class PushNotificationPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        return $user->hasRole('super-admin') ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view push_notifications');
    }

    public function view(User $user, PushNotification $pushNotification): bool
    {
        return $user->hasPermissionTo('view push_notifications');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create push_notifications');
    }

    public function update(User $user, PushNotification $pushNotification): bool
    {
        // Sent notifications cannot be edited
        if ($pushNotification->status === PushNotification::STATUS_SENT) {
            return false;
        }

        return $user->hasPermissionTo('create push_notifications');
    }

    public function delete(User $user, PushNotification $pushNotification): bool
    {
        return $user->hasPermissionTo('delete push_notifications');
    }

    public function resend(User $user, PushNotification $pushNotification): bool
    {
        return $user->hasPermissionTo('resend push_notifications');
    }
}
