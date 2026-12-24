<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingShip;
use Illuminate\View\View;

class TrainingShipController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', TrainingShip::class);

        $ships = TrainingShip::query()->orderBy('name')->paginate(10);

        return view('admin.training-ships.index', [
            'ships' => $ships,
        ]);
    }
}
