<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $metrics = [
            'published_posts' => Post::query()->where('tipe', 'berita')->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
            'published_announcements' => Post::query()->where('tipe', 'pengumuman')->whereNotNull('published_at')->where('published_at', '<=', now())->count(),
            'active_courses' => MaritimeCourse::query()->where('is_active', true)->count(),
            'upcoming_schedules' => TrainingShipSchedule::query()->whereDate('departure_date', '>=', now()->toDateString())->count(),
            'active_ships' => TrainingShip::query()->where('is_active', true)->count(),
            'total_users' => User::query()->count(),
        ];

        $upcomingSchedules = TrainingShipSchedule::query()
            ->with(['trainingShip', 'maritimeCourse'])
            ->whereDate('departure_date', '>=', now()->toDateString())
            ->orderBy('departure_date')
            ->limit(5)
            ->get();

       $latestPosts = Post::query()
    ->where('tipe', 'berita')
    ->whereNotNull('published_at')
    ->where('published_at', '<=', now())
    ->latest('published_at')
    ->limit(4)
    ->get();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'upcomingSchedules' => $upcomingSchedules,
            'latestPosts' => $latestPosts,
        ]);
    }
}
