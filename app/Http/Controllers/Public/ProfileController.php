<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        $leader = Page::query()->where('key', 'sambutan-pimpinan')->firstOrFail()->content;
        $profile = Page::query()->where('key', 'profil-visi-misi')->firstOrFail()->content;

        return view('pages.profile', [
            'title' => 'Profil & Visi Misi',
            'profile' => $profile,
            'leader' => $leader,
        ]);
    }
}
