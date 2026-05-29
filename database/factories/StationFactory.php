<?php

namespace Database\Factories;

use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Station>
 */
class StationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->streetName().' остановка',
            'position_station' => (string) fake()->numberBetween(1, 7),
            'line_id' => null,
        ];
    }
}
