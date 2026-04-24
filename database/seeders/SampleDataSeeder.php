<?php

namespace Database\Seeders;

use App\Models\Gym;
use App\Models\User;
use App\Models\Member;
use App\Models\Plan;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\PushNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // 0. Cleanup existing data for a fresh start (Correction)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Attendance::truncate();
        Payment::truncate();
        Member::truncate();
        Plan::truncate();
        PushNotification::truncate();
        User::where('email', '!=', 'admin@fitzone.com')->where('email', '!=', 'owner@fitzone.com')->delete();
        // We keep the main Gym if it exists, or truncate all others
        Gym::where('name', '!=', 'FitZone Premium Gym')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Ensure Roles & Permissions are set up (Unified Strategy)
        $this->call(RolesAndPermissionsSeeder::class);

        // 2. Create 10 Gyms
        $primaryGym = Gym::firstOrCreate(
            ['name' => 'FitZone Premium Gym'],
            [
                'email' => 'contact@fitzone.com',
                'owner_name' => 'Alex Owner',
                'phone' => '+919876543210',
                'plan' => 'pro'
            ]
        );
        if (Gym::count() < 10) {
            Gym::factory()->count(10 - Gym::count())->create();
        }
        $gyms = Gym::all();

        // 3. Create Admin & Owner for Primary Gym
        if (!User::where('email', 'admin@fitzone.com')->exists()) {
            $admin = User::create([
                'name' => 'System Admin',
                'email' => 'admin@fitzone.com',
                'password' => Hash::make('password'),
                'gym_id' => $primaryGym->id,
            ]);
            $admin->assignRole('admin');
        }

        if (!User::where('email', 'owner@fitzone.com')->exists()) {
            $owner = User::create([
                'name' => 'Gym Owner',
                'email' => 'owner@fitzone.com',
                'password' => Hash::make('password'),
                'gym_id' => $primaryGym->id,
            ]);
            $owner->assignRole('gym_owner');
        }

        // 3b. Create Super Admin (Global Access)
        if (!User::where('email', 'superadmin@fitzone.com')->exists()) {
            $superAdminUser = User::create([
                'name' => 'Global Super Admin',
                'email' => 'superadmin@fitzone.com',
                'password' => Hash::make('password123'),
                'gym_id' => $primaryGym->id,
            ]);
            $superAdminUser->assignRole('super-admin');
        }

        // 4. Create 10 Plans for Primary Gym
        $plans = Plan::factory()->count(10)->create(['gym_id' => $primaryGym->id]);

        // 5. Create 10 Members for Primary Gym
        $members = Member::factory()->count(10)->create([
            'gym_id' => $primaryGym->id,
            'plan_id' => fn() => $plans->random()->id,
        ]);

        // 6. Create 10+ Payments (at least 1 per member, some have 2)
        foreach ($members as $index => $member) {
            Payment::factory()->count($index < 5 ? 2 : 1)->create([
                'gym_id' => $primaryGym->id,
                'member_id' => $member->id,
            ]);

            // 7. Create 10+ Attendances
            Attendance::factory()->count($index < 5 ? 3 : 1)->create([
                'gym_id' => $primaryGym->id,
                'member_id' => $member->id,
            ]);
        }

        // 8. Create 10 Push Notifications for Primary Gym
        PushNotification::factory()->count(10)->create([
            'gym_id' => $primaryGym->id,
        ]);

        $this->command->info('✅ Sample data correction completed: 10+ records for every module.');
    }
}
