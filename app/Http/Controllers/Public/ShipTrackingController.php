<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipTrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $ships = collect(PublicData::ships())->values()->all();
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
