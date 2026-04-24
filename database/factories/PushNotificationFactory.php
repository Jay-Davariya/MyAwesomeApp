<?php

namespace Database\Factories;

use App\Models\PushNotification;
use App\Models\Gym;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PushNotification>
 */
class PushNotificationFactory extends Factory
{
    protected $model = PushNotification::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gym_id'    => Gym::factory(),
            'title'     => $this->faker->sentence(4),
            'message'   => $this->faker->paragraph(),
            'type'      => $this->faker->randomElement([
                PushNotification::TYPE_GENERAL,
                PushNotification::TYPE_PROMOTIONAL,
                PushNotification::TYPE_ALERT
            ]),
            'status'    => PushNotification::STATUS_PENDING,
            'target'    => 'all',
            'sent_at'   => null,
        ];
    }
}
