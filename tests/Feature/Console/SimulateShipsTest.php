<?php

namespace Tests\Feature\Console;

use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimulateShipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_simulate_command_creates_positions_along_planned_route(): void
    {
        $ship = TrainingShip::query()->create([
            'name' => 'KM Simulasi', 'slug' => 'km-simulasi', 'code' => 'SIM-01',
            'is_active' => true,
            'planned_route' => [[-6.10, 106.00], [-6.00, 106.10]],
        ]);

        $this->artisan('ships:simulate', ['--ship' => 'km-simulasi', '--steps' => 3])
            ->assertSuccessful();

        $positions = ShipPosition::query()->where('training_ship_id', $ship->id)
            ->orderBy('recorded_at')->get();

        $this->assertCount(3, $positions);
        $this->assertEqualsWithDelta(-6.08586, $positions[0]->latitude, 0.001);
        $this->assertGreaterThan($positions[0]->latitude, $positions[1]->latitude);
        $this->assertGreaterThan($positions[1]->latitude, $positions[2]->latitude);
        $this->assertGreaterThan($positions[0]->longitude, $positions[2]->longitude);
        $this->assertGreaterThanOrEqual(0, $positions[0]->heading);
        $this->assertLessThanOrEqual(360, $positions[0]->heading);
    }
}
