<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.profile', [
            'title' => 'Profil & Visi Misi',
            'profile' => PublicData::profile(),
            'leader' => PublicData::leaderGreeting(),
        ]);
    }
}
