<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredCourses = collect(PublicData::courses())
            ->where('featured', true)
            ->where('active', true)
            ->take(3)
            ->values()
            ->all();

        $today = Carbon::today();
        $upcomingSchedules = collect(PublicData::schedules())
            ->filter(fn (array $s) => Carbon::parse($s['departure_date'])->gte($today) && $s['status'] !== 'batal')
            ->sortBy('departure_date')
            ->take(5)
            ->values()
            ->all();

        $latestNews = collect(PublicData::posts())->where('category', 'Berita')->take(3)->values()->all();
        $announcements = collect(PublicData::posts())->where('category', 'Pengumuman')->take(2)->values()->all();

        return view('pages.home', [
            'title' => null,
            'slides' => PublicData::heroSlides(),
            'stats' => PublicData::stats(),
            'leader' => PublicData::leaderGreeting(),
            'news' => $latestNews,
            'announcements' => $announcements,
            'featuredCourses' => $featuredCourses,
            'upcomingSchedules' => $upcomingSchedules,
        ]);
    }
}
