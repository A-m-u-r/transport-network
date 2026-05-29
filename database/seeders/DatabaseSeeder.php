<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Line;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Driver::truncate();
        Vehicle::truncate();
        Station::truncate();
        Line::truncate();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        User::factory()->create([
            'name' => 'Администратор',
            'gender' => 'M',
            'birth_date' => '1990-01-01',
            'email' => 'admin@example.local',
            'login' => 'admin',
            'password' => 'admin123',
        ]);

        User::factory(4)->create();

        Line::factory(6)->create()->each(function (Line $line): void {
            $stationCount = fake()->numberBetween(3, 7);

            for ($position = 1; $position <= $stationCount; $position++) {
                Station::factory()->create([
                    'line_id' => $line->id,
                    'position_station' => (string) $position,
                ]);
            }

            $vehicles = Vehicle::factory(fake()->numberBetween(2, 10))->create([
                'line_id' => $line->id,
                'type' => $line->type->value,
            ]);

            $vehicles->shuffle()
                ->take(fake()->numberBetween(1, $vehicles->count()))
                ->each(fn (Vehicle $vehicle) => Driver::factory()->create(['vehicle_id' => $vehicle->id]));
        });

        Station::factory(3)->create();
        Vehicle::factory(3)->create();
    }
}
