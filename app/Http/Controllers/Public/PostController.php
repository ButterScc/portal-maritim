<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('kategori');
        $type = match ($category) {
            'Pengumuman' => 'pengumuman',
            'Berita' => 'berita',
            default => null,
        };

        $posts = Post::query()
            ->published()
            ->when($type, fn ($query) => $query->where('tipe', $type))
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';

                $query->where(function ($inner) use ($like) {
                    $inner->whereLike('title', $like, caseSensitive: false)
                        ->orWhereLike('excerpt', $like, caseSensitive: false);
                });
            })
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('posts.index', [
            'title' => 'Berita & Pengumuman',
            'posts' => $posts,
            'activeCategory' => in_array($category, ['Berita', 'Pengumuman'], true) ? $category : null,
            'categories' => ['Berita', 'Pengumuman'],
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('posts.show', [
            'title' => $post->title,
            'post' => $post,
            'related' => $related,
        ]);
    }
}
