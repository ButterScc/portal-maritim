<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipTrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $ships = TrainingShip::query()
            ->where('is_active', true)
            ->with(['latestPosition'])
            ->orderBy('name')
            ->get()
            ->map(function (TrainingShip $ship) {
                $latest = $ship->latestPosition;
                $track = ShipPosition::query()
                    ->where('training_ship_id', $ship->id)
                    ->orderBy('recorded_at')
                    ->get(['latitude', 'longitude'])
                    ->map(fn (ShipPosition $position) => [(float) $position->latitude, (float) $position->longitude])
                    ->values()
                    ->all();

                return [
                    'slug' => $ship->slug,
                    'name' => $ship->name,
                    'code' => $ship->code,
                    'status' => $ship->is_active ? 'aktif' : 'nonaktif',
                    'position' => $latest ? [
                        'latitude' => (float) $latest->latitude,
                        'longitude' => (float) $latest->longitude,
                        'speed_knots' => (float) $latest->speed_knots,
                        'heading' => (int) $latest->heading,
                        'recorded_at' => $latest->recorded_at?->format('Y-m-d H:i:s'),
                        'recorded_at_label' => $latest->recorded_at_label,
                    ] : null,
                    'track' => $track,
                    'planned_route' => $ship->planned_route ?? [],
                ];
            })
            ->filter(fn (array $ship) => $ship['position'] !== null)
            ->values()
            ->all();

        $selected = $request->query('kapal');
        $slugs = collect($ships)->pluck('slug')->all();
        if (! $selected || ! in_array($selected, $slugs, true)) {
            $selected = $ships[0]['slug'] ?? null;
        }

        $payload = [
            'selected' => $selected,
            'ships' => $ships,
        ];

        return view('tracking.index', [
            'title' => 'Pelacakan Kapal',
            'ships' => $ships,
            'selected' => $selected,
            'mapPayload' => $payload,
        ]);
    }
}
