<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $ship = $request->query('kapal');

        $schedules = collect(PublicData::schedules())
            ->when($status, fn ($c) => $c->where('status', $status))
            ->when($ship, fn ($c) => $c->where('ship_slug', $ship))
            ->sortBy([
                ['departure_date', 'asc'],
            ])
            ->values();

        $ships = collect(PublicData::ships())
            ->map(fn ($s) => ['slug' => $s['slug'], 'name' => $s['name']])
            ->values()
            ->all();

        $statuses = [
            'terjadwal' => 'Terjadwal',
            'berlayar' => 'Berlayar',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
        ];

        return view('schedules.index', [
            'title' => 'Jadwal Kapal Latih',
            'schedules' => PublicData::paginate($schedules, 8),
            'ships' => $ships,
            'statuses' => $statuses,
            'activeStatus' => $status,
            'activeShip' => $ship,
        ]);
    }
}
