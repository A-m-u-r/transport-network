<?php

namespace Tests\Feature;

use App\Enums\TransportType;
use App\Models\Driver;
use App\Models\Line;
use App\Models\Station;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransportNetworkTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_by_login_field(): void
    {
        User::factory()->create([
            'login' => 'admin',
            'password' => 'secret123',
        ]);

        $this->post(route('login.store'), [
            'login' => 'admin',
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_deleting_line_keeps_stations_and_vehicles_without_binding(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Tram->value]);
        $station = Station::factory()->create(['line_id' => $line->id, 'position_station' => '1']);
        $vehicle = Vehicle::factory()->create(['line_id' => $line->id, 'type' => TransportType::Tram->value]);

        $this->delete(route('lines.destroy', $line))->assertRedirect(route('lines.index'));

        $this->assertDatabaseMissing('line', ['id' => $line->id]);
        $this->assertDatabaseHas('station', ['id' => $station->id, 'line_id' => null]);
        $this->assertDatabaseHas('vehicle', ['id' => $vehicle->id, 'line_id' => null]);
    }

    public function test_line_cannot_have_more_than_seven_stations(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Bus->value]);

        for ($position = 1; $position <= 7; $position++) {
            Station::factory()->create([
                'line_id' => $line->id,
                'position_station' => (string) $position,
            ]);
        }

        $this->post(route('stations.store'), [
            'name' => 'Лишняя остановка',
            'position_station' => '8',
            'line_id' => $line->id,
        ])->assertSessionHasErrors('line_id');
    }

    public function test_admin_can_create_station_from_line_page(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Bus->value]);

        $this->post(route('lines.stations.store', $line), [
            'name' => 'Площадь Ленина',
            'position_station' => '1',
        ])->assertRedirect(route('lines.stations.edit', $line));

        $this->assertDatabaseHas('station', [
            'name' => 'Площадь Ленина',
            'position_station' => '1',
            'line_id' => $line->id,
        ]);
    }

    public function test_admin_can_attach_free_station_to_line(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Tram->value]);
        $station = Station::factory()->create([
            'line_id' => null,
            'position_station' => null,
        ]);

        $this->post(route('lines.stations.attach', $line), [
            'station_id' => $station->id,
            'attach_position_station' => '2',
        ])->assertRedirect(route('lines.stations.edit', $line));

        $this->assertDatabaseHas('station', [
            'id' => $station->id,
            'position_station' => '2',
            'line_id' => $line->id,
        ]);
    }

    public function test_admin_cannot_attach_station_from_another_line(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Tram->value]);
        $anotherLine = Line::factory()->create(['type' => TransportType::Tram->value]);
        $station = Station::factory()->create([
            'line_id' => $anotherLine->id,
            'position_station' => '1',
        ]);

        $this->post(route('lines.stations.attach', $line), [
            'station_id' => $station->id,
            'attach_position_station' => '2',
        ])->assertSessionHasErrors('station_id');

        $this->assertDatabaseHas('station', [
            'id' => $station->id,
            'line_id' => $anotherLine->id,
        ]);
    }

    public function test_vehicle_type_must_match_line_type(): void
    {
        $this->actingAs($this->admin());

        $line = Line::factory()->create(['type' => TransportType::Bus->value]);

        $this->post(route('vehicles.store'), [
            'name' => 'Трамвай 1',
            'capacity' => 80,
            'type' => TransportType::Tram->value,
            'line_id' => $line->id,
        ])->assertSessionHasErrors('line_id');
    }

    public function test_driver_cannot_be_assigned_to_busy_vehicle(): void
    {
        $this->actingAs($this->admin());

        $vehicle = Vehicle::factory()->create(['type' => TransportType::Nightliner->value]);
        Driver::factory()->create(['vehicle_id' => $vehicle->id]);

        $this->post(route('drivers.store'), [
            'name' => 'Иван Петров',
            'birth_date' => '1985-01-01',
            'email' => 'ivan.petrov@example.test',
            'phone' => '+7 900 000-00-00',
            'vehicle_id' => $vehicle->id,
        ])->assertSessionHasErrors('vehicle_id');
    }

    private function admin(): User
    {
        return User::factory()->create([
            'login' => 'admin',
            'password' => 'admin123',
        ]);
    }
}
