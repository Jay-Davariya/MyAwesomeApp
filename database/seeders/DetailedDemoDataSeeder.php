<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Gym;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DetailedDemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 5 Different Gyms
        $gymConfigs = [
            ['name' => 'FitZone Elite', 'email' => 'contact@fitzone.com'],
            ['name' => 'PowerHouse Gym', 'email' => 'info@powerhouse.com'],
            ['name' => 'Urban Yoga Studio', 'email' => 'hello@urbanyoga.com'],
            ['name' => 'Iron Temple Athletics', 'email' => 'support@irontemple.com'],
            ['name' => 'CrossFit Kings', 'email' => 'admin@cfkings.com'],
        ];

        foreach ($gymConfigs as $index => $config) {
            // 1. Create Gym
            $gym = Gym::factory()->create([
                'name' => $config['name'],
                'email' => $config['email'],
            ]);

            // 2. Create Owner User for this Gym
            $owner = User::factory()->create([
                'name' => $gym->owner_name,
                'email' => "owner" . ($index + 1) . "@example.com",
                'password' => Hash::make('password'),
                'gym_id' => $gym->id,
            ]);
            $owner->assignRole('gym_owner');

            // 3. Create Plans for this Gym
            $plans = [
                Plan::factory()->create(['gym_id' => $gym->id, 'name' => 'Basic Monthly', 'price' => 1200, 'duration_days' => 30]),
                Plan::factory()->create(['gym_id' => $gym->id, 'name' => 'Pro Quarterly', 'price' => 3000, 'duration_days' => 90]),
                Plan::factory()->create(['gym_id' => $gym->id, 'name' => 'Elite Annual', 'price' => 10000, 'duration_days' => 365]),
            ];

            // 4. Create Members for this Gym
            Member::factory()->count(15)->make([
                'gym_id' => $gym->id,
            ])->each(function ($member) use ($gym, $plans) {
                // Randomly assign one of the gym's plans
                $plan = collect($plans)->random();
                $member->plan_id = $plan->id;
                $member->start_date = now()->subDays(rand(1, 60));
                $member->calculateEndDate();
                $member->save();

                // 5. Create 1-2 Payments per Member
                Payment::factory()->count(rand(1, 2))->create([
                    'gym_id' => $gym->id,
                    'member_id' => $member->id,
                    'amount' => $plan->price,
                    'status' => 'paid',
                ]);

                // 6. Create Attendance logs (last 15 days)
                for ($i = 0; $i < 15; $i++) {
                    if (rand(0, 1)) { // 50% chance of being present
                        Attendance::factory()->create([
                            'gym_id' => $gym->id,
                            'member_id' => $member->id,
                            'date' => now()->subDays($i)->toDateString(),
                            'status' => 'present',
                        ]);
                    }
                }
            });
        }
    }
}
