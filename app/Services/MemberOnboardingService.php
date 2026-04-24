<?php

namespace App\Services;

use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class MemberOnboardingService
{
    /**
     * Activate app access for a member by creating a corresponding User record.
     * Returns the plain-text password for notification/email purposes.
     */
    public function onboard(Member $member): string
    {
        // 1. Check if member already has a user link
        if ($member->user_id) {
            return ''; // Already onboarded
        }

        // 2. See if a user with this email already exists
        $user = User::where('email', $member->email)->first();

        $password = Str::random(12);

        if (!$user) {
            // 3. Create a new user
            $user = User::create([
                'gym_id'   => $member->gym_id,
                'name'     => $member->name,
                'email'    => $member->email,
                'password' => Hash::make($password),
            ]);
        }

        // 4. Ensure "member" role exists and is assigned
        $role = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        $user->assignRole($role);

        // 5. Link member to user
        $member->update(['user_id' => $user->id]);

        return $password;
    }
}
