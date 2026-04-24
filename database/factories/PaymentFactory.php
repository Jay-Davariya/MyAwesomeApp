<?php

namespace Database\Factories;

use App\Models\Gym;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gym_id' => null,
            'member_id' => null,
            'amount' => $this->faker->randomElement([500, 1000, 1500, 2000, 5000]),
            'paid_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'payment_method' => $this->faker->randomElement(['cash', 'online', 'card', 'upi']),
            'transaction_id' => $this->faker->optional()->bothify('TXN-#####-??????'),
            'status' => 'paid',
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
