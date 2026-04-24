<?php

namespace Database\Seeders;

use App\Models\DeviceToken;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DeviceTokenSeeder extends Seeder
{
    public function run(): void
    {
        // Get all members who have an associated user account
        $members = Member::whereNotNull('user_id')->get();

        foreach ($members as $member) {
            // Create a dummy token for each member's user
            DeviceToken::updateOrCreate(
                ['user_id' => $member->user_id],
                [
                    'gym_id'      => $member->gym_id,
                    'fcm_token'   => 'SIMULATED_TOKEN_' . strtoupper(Str::random(16)),
                    'device_type' => 'android',
                    'device_name' => 'Nexus 5X (Simulated)',
                    'app_version' => '1.0.0',
                    'is_active'   => true,
                    'last_used_at' => now(),
                ]
            );
        }

        $this->command->info("✅ Generated dummy device tokens for " . $members->count() . " members.");
    }
}
