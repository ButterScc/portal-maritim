<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreShipPositionRequest;
use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipPositionController extends Controller
{
    public function store(StoreShipPositionRequest $request): JsonResponse
    {
        /** @var TrainingShip $ship */
        $ship = $request->attributes->get('ship');

        $data = $request->validated();
        $position = $ship->positions()->create([
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'speed_knots' => $data['speed_knots'],
            'heading' => $data['heading'],
            'recorded_at' => $data['recorded_at'] ?? now(),
        ]);

        return response()->json([
            'message' => 'Posisi kapal berhasil dicatat.',
            'ship' => ['slug' => $ship->slug, 'name' => $ship->name, 'code' => $ship->code],
            'position' => $this->formatPosition($position),
        ], 201);
    }

    public function latest(Request $request): JsonResponse
    {
        $ships = TrainingShip::query()
            ->where('is_active', true)
            ->with(['latestPosition'])
            ->orderBy('name')
            ->get()
            ->map(function (TrainingShip $ship) {
                $latest = $ship->latestPosition;
                $track = $ship->positions()
                    ->orderByDesc('recorded_at')
                    ->orderByDesc('id')
                    ->limit(200)
                    ->get(['latitude', 'longitude'])
                    ->reverse()
                    ->map(fn (ShipPosition $position) => [(float) $position->latitude, (float) $position->longitude])
                    ->values()
                    ->all();

                return [
                    'slug' => $ship->slug,
                    'name' => $ship->name,
                    'code' => $ship->code,
                    'status' => 'aktif',
                    'position' => $latest ? $this->formatPosition($latest) : null,
                    'track' => $track,
                    'planned_route' => $ship->planned_route ?? [],
                ];
            })
            ->filter(fn (array $ship) => $ship['position'] !== null)
            ->values()
            ->all();

        $selected = $request->query('kapal');
        $slugs = collect($ships)->pluck('slug')->all();
        if (! is_string($selected) || ! in_array($selected, $slugs, true)) {
            $selected = $slugs[0] ?? null;
        }

        return response()->json([
            'selected' => $selected,
            'ships' => $ships,
        ]);
    }

    private function formatPosition(ShipPosition $position): array
    {
        return [
            'latitude' => (float) $position->latitude,
            'longitude' => (float) $position->longitude,
            'speed_knots' => (float) $position->speed_knots,
            'heading' => (int) $position->heading,
            'recorded_at' => $position->recorded_at?->format('Y-m-d H:i:s'),
            'recorded_at_label' => $position->recorded_at_label,
        ];
    }
}
