<?php

use App\Http\Controllers\Api\ShipPositionController;
use Illuminate\Support\Facades\Route;

Route::get('/ships/positions/latest', [ShipPositionController::class, 'latest'])
    ->middleware('throttle:ship-positions-read')
    ->name('api.ships.positions.latest');

Route::post('/ships/{kapal}/positions', [ShipPositionController::class, 'store'])
    ->middleware(['throttle:ship-position', 'ship.token'])
    ->name('api.ships.positions.store');
