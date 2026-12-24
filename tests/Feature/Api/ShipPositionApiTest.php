<?php

namespace Tests\Feature\Api;

use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipPositionApiTest extends TestCase
{
    use RefreshDatabase;

    private function createShip(): array
    {
        $plainToken = 'token-rahasia-untuk-perangkat-gps-1234567890';
        $ship = TrainingShip::query()->create([
            'name' => 'KM Nusantara Jaya',
            'slug' => 'km-nusantara-jaya',
            'code' => 'KM-NJ-01',
            'token_hash' => hash('sha256', $plainToken),
            'is_active' => true,
            'planned_route' => [[-6.1025, 105.8850], [-5.8500, 106.2000]],
        ]);

        return [$ship, $plainToken];
    }

    public function test_post_position_without_token_returns_401(): void
    {
        [$ship] = $this->createShip();

        $this->postJson(route('api.ships.positions.store', $ship->slug), [
            'latitude' => -6.1, 'longitude' => 106.0, 'speed_knots' => 10, 'heading' => 45,
        ])->assertUnauthorized();
    }

    public function test_post_position_with_wrong_token_returns_401(): void
    {
        [$ship] = $this->createShip();

        $this->withHeader('Authorization', 'Bearer token-salah')
            ->postJson(route('api.ships.positions.store', $ship->slug), [
                'latitude' => -6.1, 'longitude' => 106.0, 'speed_knots' => 10, 'heading' => 45,
            ])->assertUnauthorized();
    }

    public function test_post_position_validates_coordinates_speed_and_heading(): void
    {
        [$ship, $token] = $this->createShip();

        $this->withHeader('X-Ship-Token', $token)
            ->postJson(route('api.ships.positions.store', $ship->slug), [
                'latitude' => 95, 'longitude' => -200, 'speed_knots' => -2, 'heading' => 400,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'longitude', 'speed_knots', 'heading']);
    }

    public function test_valid_position_is_saved_and_returned_by_latest_endpoint(): void
    {
        [$ship, $token] = $this->createShip();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson(route('api.ships.positions.store', $ship->slug), [
                'latitude' => -6.1234567,
                'longitude' => 106.0123456,
                'speed_knots' => 12.5,
                'heading' => 90,
            ])
            ->assertCreated()
            ->assertJsonPath('ship.slug', $ship->slug)
            ->assertJsonPath('position.latitude', -6.1234567)
            ->assertJsonPath('position.speed_knots', 12.5);

        $this->assertDatabaseHas('ship_positions', [
            'training_ship_id' => $ship->id,
            'latitude' => -6.1234567,
            'longitude' => 106.0123456,
            'speed_knots' => 12.5,
            'heading' => 90,
        ]);

        $this->getJson(route('api.ships.positions.latest'))
            ->assertOk()
            ->assertJsonPath('selected', $ship->slug)
            ->assertJsonCount(1, 'ships')
            ->assertJsonPath('ships.0.position.speed_knots', 12.5)
            ->assertJsonPath('ships.0.planned_route.0.0', -6.1025);
    }

    public function test_position_endpoint_is_rate_limited(): void
    {
        [$ship, $token] = $this->createShip();
        $payload = ['latitude' => -6.1, 'longitude' => 106.0, 'speed_knots' => 5, 'heading' => 45];

        for ($i = 0; $i < 30; $i++) {
            $this->withHeader('X-Ship-Token', $token)
                ->postJson(route('api.ships.positions.store', $ship->slug), $payload)
                ->assertCreated();
        }

        $this->withHeader('X-Ship-Token', $token)
            ->postJson(route('api.ships.positions.store', $ship->slug), $payload)
            ->assertStatus(429);

        $this->assertSame(30, ShipPosition::query()->count());
    }
}
