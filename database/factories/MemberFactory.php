<?php

namespace Database\Factories;

use App\Models\Gym;
use App\Models\Member;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'gym_id' => null,
            'user_id' => null, // Typically handled in seeder if needed
            'name' => $this->faker->name(),
            'phone' => $this->faker->unique()->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'photo' => null,
            'plan_id' => null,
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+30 days'), // Placeholder, seeder can refine
            'status' => 'active',
            'address' => $this->faker->address(),
            'emergency_contact' => $this->faker->name() . ' (' . $this->faker->phoneNumber() . ')',
        ];
    }
}
