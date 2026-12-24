<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $tipe = $this->tipe($request);

        $items = Post::query()
            ->where('tipe', $tipe)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $editing = $request->route('post');

        return view('admin.posts.index', [
            'items' => $items,
            'editing' => $editing,
            'tipe' => $tipe,
            'indexRoute' => $tipe === 'pengumuman' ? 'admin.announcements.index' : 'admin.posts.index',
            'storeRoute' => $tipe === 'pengumuman' ? 'admin.announcements.store' : 'admin.posts.store',
            'updateRoute' => $tipe === 'pengumuman' ? 'admin.announcements.update' : 'admin.posts.update',
            'editRoute' => $tipe === 'pengumuman' ? 'admin.announcements.edit' : 'admin.posts.edit',
            'destroyRoute' => $tipe === 'pengumuman' ? 'admin.announcements.destroy' : 'admin.posts.destroy',
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tipe'] = $this->tipe($request);
        $data['image'] = StoredImage::store($request->file('image'), 'posts');

        Post::query()->create($data);

        $label = $data['tipe'] === 'pengumuman' ? 'Pengumuman' : 'Berita';

        return redirect()->route($data['tipe'] === 'pengumuman' ? 'admin.announcements.index' : 'admin.posts.index')
            ->with('status', $label.' berhasil ditambahkan.');
    }

    public function edit(Request $request, Post $post): View
    {
        abort_unless($post->tipe === $this->tipe($request), 404);

        return $this->index($request);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $tipe = $this->tipe($request);
        abort_unless($post->tipe === $tipe, 404);

        $data = $request->validated();
        if ($request->hasFile('image')) {
            StoredImage::delete($post->image);
            $data['image'] = StoredImage::store($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }

        $post->update($data);

        return redirect()->route($tipe === 'pengumuman' ? 'admin.announcements.index' : 'admin.posts.index')
            ->with('status', ($tipe === 'pengumuman' ? 'Pengumuman' : 'Berita').' berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $tipe = $this->tipe($request);
        abort_unless($post->tipe === $tipe, 404);

        StoredImage::delete($post->image);
        $post->delete();

        return redirect()->route($tipe === 'pengumuman' ? 'admin.announcements.index' : 'admin.posts.index')
            ->with('status', ($tipe === 'pengumuman' ? 'Pengumuman' : 'Berita').' berhasil dihapus.');
    }

    private function tipe(Request $request): string
    {
        return $request->routeIs('admin.announcements.*') ? 'pengumuman' : 'berita';
    }
}
