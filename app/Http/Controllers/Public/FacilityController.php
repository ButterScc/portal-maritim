<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.facilities', [
            'title' => 'Fasilitas',
            'facilities' => Facility::query()->orderBy('sort_order')->get(),
        ]);
    }
}
