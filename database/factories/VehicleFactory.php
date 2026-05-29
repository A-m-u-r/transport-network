<?php

namespace Database\Factories;

use App\Enums\TransportType;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('ТС-###'),
            'capacity' => fake()->numberBetween(12, 120),
            'type' => fake()->randomElement(TransportType::values()),
            'line_id' => null,
        ];
    }
}
