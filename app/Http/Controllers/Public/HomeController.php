<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\MaritimeCourse;
use App\Models\Page;
use App\Models\Post;
use App\Models\TrainingShipSchedule;
use Carbon\Carbon;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredCourses = MaritimeCourse::query()
            ->active()
            ->featured()
            ->orderBy('title')
            ->take(3)
            ->get();

        $today = Carbon::today();
        $upcomingSchedules = TrainingShipSchedule::query()
            ->with(['trainingShip', 'maritimeCourse'])
            ->whereDate('departure_date', '>=', $today)
            ->where('status', '!=', 'batal')
            ->orderBy('departure_date')
            ->take(5)
            ->get();

        $latestNews = Post::query()
            ->published()
            ->where('tipe', 'berita')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $announcements = Post::query()
            ->published()
            ->where('tipe', 'pengumuman')
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        $leaderPage = Page::query()->where('key', 'sambutan-pimpinan')->firstOrFail();
        $leader = array_merge($leaderPage->content ?? [], [
            'photo_url' => $leaderPage->photo_url,
        ]);

        $slides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'eyebrow' => $slide->eyebrow,
                'title' => $slide->title,
                'description' => $slide->description,
                'image_url' => $slide->image_url,
                'image_alt' => $slide->image_alt,
                'caption_title' => $slide->caption_title,
                'caption_sub' => $slide->caption_sub,
                'primary_label' => $slide->primary_label,
                'primary_route' => $slide->primary_route,
                'secondary_label' => $slide->secondary_label,
                'secondary_route' => $slide->secondary_route,
            ])
            ->all();

        $stats = [
            ['value' => '4.850+', 'label' => 'Taruna Aktif', 'icon' => 'academic'],
            ['value' => \App\Models\TrainingShip::query()->where('is_active', true)->count().' Kapal', 'label' => 'Armada Latih', 'icon' => 'ship'],
            ['value' => '96%', 'label' => 'Serapan Pelayaran', 'icon' => 'badge'],
        ];

        return view('pages.home', [
            'title' => null,
            'slides' => $slides,
            'stats' => $stats,
            'leader' => $leader,
            'news' => $latestNews,
            'announcements' => $announcements,
            'featuredCourses' => $featuredCourses,
            'upcomingSchedules' => $upcomingSchedules,
        ]);
    }
}
