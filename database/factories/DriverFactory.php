<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-25 years')->format('Y-m-d'),
            'email' => fake()->unique()->safeEmail(),
            'phone' => mb_substr(fake()->phoneNumber(), 0, 40),
            'avatar' => null,
            'vehicle_id' => null,
        ];
    }
}
