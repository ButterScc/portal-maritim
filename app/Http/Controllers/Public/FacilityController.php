<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.facilities', [
            'title' => 'Fasilitas',
            'facilities' => PublicData::facilities(),
        ]);
    }
}
