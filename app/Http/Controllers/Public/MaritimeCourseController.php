<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('kategori');

        $courses = collect(PublicData::courses())
            ->where('active', true)
            ->when($category, fn ($c) => $c->where('category', $category))
            ->when($search !== '', function ($c) use ($search) {
                $q = mb_strtolower($search);
                return $c->filter(fn ($item) =>
                    str_contains(mb_strtolower($item['title']), $q)
                    || str_contains(mb_strtolower($item['description']), $q)
                    || str_contains(mb_strtolower($item['category']), $q)
                );
            })
            ->values();

        $categories = collect(PublicData::courses())
            ->where('active', true)
            ->pluck('category')
            ->unique()
            ->values()
            ->all();

        return view('courses.index', [
            'title' => 'Pelatihan Bahari',
            'courses' => PublicData::paginate($courses, 6),
            'categories' => $categories,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $courses = collect(PublicData::courses())->where('active', true);
        $course = $courses->firstWhere('slug', $slug);
        abort_if(! $course, 404);

        $related = $courses->where('slug', '!=', $slug)->take(3)->values()->all();

        return view('courses.show', [
            'title' => $course['title'],
            'course' => $course,
            'related' => $related,
        ]);
    }
}
