<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori');
        $posts = collect(PublicData::posts())
            ->when($category, fn ($c) => $c->where('category', $category))
            ->sortByDesc('date_iso')
            ->values();

        return view('posts.index', [
            'title' => 'Berita & Pengumuman',
            'posts' => PublicData::paginate($posts, 6),
            'activeCategory' => $category,
            'categories' => ['Berita', 'Pengumuman'],
        ]);
    }

    public function show(string $slug): View
    {
        $posts = collect(PublicData::posts());
        $post = $posts->firstWhere('slug', $slug);
        abort_if(! $post, 404);

        $related = $posts->where('slug', '!=', $slug)->take(3)->values()->all();

        return view('posts.show', [
            'title' => $post['title'],
            'post' => $post,
            'related' => $related,
        ]);
    }
}
