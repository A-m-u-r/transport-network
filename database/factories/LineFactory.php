<?php

namespace Database\Factories;

use App\Enums\TransportType;
use App\Models\Line;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Line>
 */
class LineFactory extends Factory
{
    public function definition(): array
    {
        $startHour = fake()->numberBetween(4, 8);
        $endHour = fake()->numberBetween(19, 23);

        return [
            'code' => fake()->unique()->bothify('??-##'),
            'start_time_operation' => sprintf('%02d:00', $startHour),
            'end_time_operation' => sprintf('%02d:00', $endHour),
            'type' => fake()->randomElement(TransportType::values()),
            'map' => null,
        ];
    }
}
