<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.study-programs', [
            'title' => 'Program Studi',
            'programs' => PublicData::studyPrograms(),
        ]);
    }
}
