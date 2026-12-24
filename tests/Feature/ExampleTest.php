<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed([
            \Database\Seeders\HeroSlideSeeder::class,
            \Database\Seeders\PageSeeder::class,
            \Database\Seeders\PostSeeder::class,
            \Database\Seeders\StudyProgramSeeder::class,
            \Database\Seeders\FacilitySeeder::class,
            \Database\Seeders\MaritimeCourseSeeder::class,
            \Database\Seeders\TrainingShipSeeder::class,
            \Database\Seeders\TrainingShipScheduleSeeder::class,
            \Database\Seeders\ShipPositionSeeder::class,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
