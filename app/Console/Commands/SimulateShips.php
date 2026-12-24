<?php

namespace App\Console\Commands;

use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Illuminate\Console\Command;

class SimulateShips extends Command
{
    protected $signature = 'ships:simulate
        {--ship= : Slug kapal latih tertentu yang disimulasikan}
        {--steps=1 : Jumlah titik posisi baru untuk setiap kapal}';

    protected $description = 'Menggerakkan kapal latih sepanjang rute pelabuhan sebagai simulator demo';

    public function handle(): int
    {
        $steps = (int) $this->option('steps');
        if ($steps < 1) {
            $this->error('Jumlah langkah minimal 1.');

            return self::FAILURE;
        }

        $slug = $this->option('ship');
        $ships = TrainingShip::query()
            ->where('is_active', true)
            ->when(is_string($slug) && $slug !== '', fn ($query) => $query->where('slug', $slug))
            ->orderBy('name')
            ->get();

        if ($ships->isEmpty()) {
            $this->error('Tidak ada kapal latih aktif yang dapat disimulasikan.');

            return self::FAILURE;
        }

        foreach ($ships as $ship) {
            $route = $this->normalizeRoute($ship->planned_route);

            if (count($route) < 2) {
                $this->warn('Rencana rute '.$ship->name.' kurang dari 2 titik; dilewati.');

                continue;
            }

            $last = $ship->positions()->orderByDesc('recorded_at')->orderByDesc('id')->first();
            $lat = $last ? (float) $last->latitude : $route[0][0];
            $lng = $last ? (float) $last->longitude : $route[0][1];
            $targetIndex = $last ? ($this->nearestWaypoint($route, $lat, $lng) + 1) % count($route) : 1;
            $created = 0;

            for ($step = 1; $step <= $steps; $step++) {
                $previousLat = $lat;
                $previousLng = $lng;
                $target = $route[$targetIndex];
                $deltaLat = $target[0] - $lat;
                $deltaLng = $target[1] - $lng;
                $distance = hypot($deltaLat, $deltaLng);
                $stepDistance = min(0.02, max($distance, 0.005));

                if ($distance <= $stepDistance || $distance < 0.00001) {
                    $lat = $target[0];
                    $lng = $target[1];
                    $targetIndex = ($targetIndex + 1) % count($route);
                } else {
                    $ratio = $stepDistance / $distance;
                    $lat += $deltaLat * $ratio;
                    $lng += $deltaLng * $ratio;
                }

                ShipPosition::query()->create([
                    'training_ship_id' => $ship->id,
                    'latitude' => round($lat, 7),
                    'longitude' => round($lng, 7),
                    'speed_knots' => 10.00,
                    'heading' => $this->bearing($previousLat, $previousLng, $lat, $lng),
                    'recorded_at' => now()->addSeconds($step),
                ]);

                $created++;
            }

            $this->line(sprintf(
                '%s: %d posisi baru ditambahkan (terakhir: %.4f, %.4f)',
                $ship->name,
                $created,
                $lat,
                $lng
            ));
        }

        $this->info('Simulasi pelayaran selesai.');

        return self::SUCCESS;
    }

    /**
     * @param  mixed  $route
     * @return list<array{0: float, 1: float}>
     */
    private function normalizeRoute(mixed $route): array
    {
        if (! is_array($route)) {
            return [];
        }

        $points = [];
        foreach ($route as $point) {
            if (is_array($point) && count($point) >= 2 && is_numeric($point[0]) && is_numeric($point[1])) {
                $points[] = [(float) $point[0], (float) $point[1]];
            }
        }

        return $points;
    }

    /**
     * @param  list<array{0: float, 1: float}>  $route
     */
    private function nearestWaypoint(array $route, float $lat, float $lng): int
    {
        $bestIndex = 0;
        $bestDistance = INF;

        foreach ($route as $index => $point) {
            $distance = hypot($point[0] - $lat, $point[1] - $lng);
            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestIndex = $index;
            }
        }

        return $bestIndex;
    }

    private function bearing(float $fromLat, float $fromLng, float $toLat, float $toLng): int
    {
        $y = sin(deg2rad($toLng - $fromLng)) * cos(deg2rad($toLat));
        $x = cos(deg2rad($fromLat)) * sin(deg2rad($toLat))
            - sin(deg2rad($fromLat)) * cos(deg2rad($toLat)) * cos(deg2rad($toLng - $fromLng));

        return (int) round((rad2deg(atan2($y, $x)) + 360) % 360);
    }
}
