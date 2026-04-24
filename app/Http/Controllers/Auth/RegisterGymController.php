<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterGymController extends Controller
{
    /**
     * Display the gym registration view.
     */
    public function create()
    {
        return view('auth.register-gym');
    }

    /**
     * Handle an incoming gym registration request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'gym_name'   => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'      => ['required', 'string', 'max:20'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Create Gym
            $gym = Gym::create([
                'name'                 => $request->gym_name,
                'owner_name'           => $request->owner_name,
                'email'                => $request->email,
                'phone'                => $request->phone,
                'subscription_ends_at' => now()->addDays(14), // 14-day trial
                'plan'                 => 'trial',
            ]);

            // 2. Create Owner User
            $user = User::create([
                'gym_id'   => $gym->id,
                'name'     => $request->owner_name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3. Assign Admin Role
            $user->assignRole('admin');

            Auth::login($user);

            return redirect()->route('admin.dashboard');
        });
    }
}
