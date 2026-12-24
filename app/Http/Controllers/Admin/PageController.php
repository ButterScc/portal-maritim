<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'leader' => Page::query()->where('key', 'sambutan-pimpinan')->first(),
            'profile' => Page::query()->where('key', 'profil-visi-misi')->first(),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $content = $this->resolveContent($request, $data, null);

        Page::query()->updateOrCreate(['key' => $data['key']], [
            'title' => $data['title'],
            'content' => $content,
        ]);

        return redirect()->route('admin.pages.index')->with('status', 'Konten halaman berhasil disimpan.');
    }

    public function update(PageRequest $request, string $key): RedirectResponse
    {
        $page = Page::query()->where('key', $key)->firstOrFail();
        $data = $request->validated();
        $content = $this->resolveContent($request, $data, $page);

        $page->update([
            'title' => $data['title'],
            'content' => $content,
        ]);

        return redirect()->route('admin.pages.index')->with('status', 'Konten halaman berhasil diperbarui.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function resolveContent(PageRequest $request, array $data, ?Page $page): array
    {
        $content = (array) $data['content'];

        if (($data['key'] ?? null) !== 'sambutan-pimpinan') {
            return $content;
        }

        $existingPhoto = is_array($page?->content) ? ($page->content['photo'] ?? null) : null;
        $existingPhoto = is_string($existingPhoto) ? $existingPhoto : null;

        if ($request->hasFile('content.photo')) {
            StoredImage::delete($existingPhoto);
            $content['photo'] = StoredImage::store($request->file('content.photo'), 'pages');
        } else {
            $content['photo'] = $existingPhoto;
        }

        return $content;
    }
}
