<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $shipSlug = $request->query('kapal');

        $schedules = TrainingShipSchedule::query()
            ->with(['trainingShip', 'maritimeCourse'])
            ->when(is_string($status) && $status !== '', fn ($query) => $query->where('status', $status))
            ->when(is_string($shipSlug) && $shipSlug !== '', function ($query) use ($shipSlug) {
                $query->whereHas('trainingShip', fn ($shipQuery) => $shipQuery->where('slug', $shipSlug));
            })
            ->orderBy('departure_date')
            ->paginate(8)
            ->withQueryString();

        $ships = TrainingShip::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['slug', 'name'])
            ->map(fn (TrainingShip $ship) => ['slug' => $ship->slug, 'name' => $ship->name])
            ->all();

        $statuses = [
            'terjadwal' => 'Terjadwal',
            'berlayar' => 'Berlayar',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
        ];

        return view('schedules.index', [
            'title' => 'Jadwal Kapal Latih',
            'schedules' => $schedules,
            'ships' => $ships,
            'statuses' => $statuses,
            'activeStatus' => $status,
            'activeShip' => $shipSlug,
        ]);
    }
}
