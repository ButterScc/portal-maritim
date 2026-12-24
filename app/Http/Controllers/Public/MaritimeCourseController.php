<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('kategori');

        $courses = MaritimeCourse::query()
            ->active()
            ->when(is_string($category) && $category !== '', fn ($query) => $query->where('category', $category))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $like = '%'.$search.'%';
                    $inner->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('category', 'like', $like);
                });
            })
            ->orderBy('title')
            ->paginate(6)
            ->withQueryString();

        $categories = MaritimeCourse::query()
            ->active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        return view('courses.index', [
            'title' => 'Pelatihan Bahari',
            'courses' => $courses,
            'categories' => $categories,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $course = MaritimeCourse::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = MaritimeCourse::query()
            ->active()
            ->where('slug', '!=', $slug)
            ->orderBy('title')
            ->take(3)
            ->get();

        return view('courses.show', [
            'title' => $course->title,
            'course' => $course,
            'related' => $related,
        ]);
    }
}
