<?php

namespace Database\Factories;

use App\Models\Gym;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gym_id' => null,
            'name' => $this->faker->randomElement(['Basic Plan', 'Premium Plan', 'Elite Plan', 'Student Special', 'Couple Plan']),
            'price' => $this->faker->randomElement([500, 1000, 1500, 2500, 5000]),
            'duration_days' => $this->faker->randomElement([30, 90, 180, 365]),
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
