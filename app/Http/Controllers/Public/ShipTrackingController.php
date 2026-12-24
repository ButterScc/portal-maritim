<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TrainingShip;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipTrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $ships = TrainingShip::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['slug', 'name', 'code'])
            ->map(fn (TrainingShip $ship) => [
                'slug' => $ship->slug,
                'name' => $ship->name,
                'code' => $ship->code,
            ])
            ->all();

        $selected = $request->query('kapal');
        $slugs = collect($ships)->pluck('slug')->all();
        if (! is_string($selected) || ! in_array($selected, $slugs, true)) {
            $selected = $slugs[0] ?? null;
        }

        return view('tracking.index', [
            'title' => 'Pelacakan Kapal',
            'ships' => $ships,
            'selected' => $selected,
            'latestUrl' => route('api.ships.positions.latest'),
        ]);
    }
}
