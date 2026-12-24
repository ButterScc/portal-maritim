<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $items = HeroSlide::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'items' => $items,
            'editing' => $request->route('hero_slide'),
            'publicRoutes' => [
                'home' => 'Beranda',
                'profile' => 'Profil & Visi Misi',
                'study-programs' => 'Program Studi',
                'facilities' => 'Fasilitas',
                'posts.index' => 'Berita & Pengumuman',
                'courses.index' => 'Pelatihan Bahari',
                'schedules.index' => 'Jadwal Kapal Latih',
                'tracking.index' => 'Pelacakan Kapal',
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = StoredImage::store($request->file('image'), 'hero-slides');

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil ditambahkan.');
    }

    public function edit(Request $request, HeroSlide $hero_slide): View
    {
        return $this->index($request);
    }

    public function update(HeroSlideRequest $request, HeroSlide $hero_slide): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            StoredImage::delete($hero_slide->image);
            $data['image'] = StoredImage::store($request->file('image'), 'hero-slides');
        } else {
            unset($data['image']);
        }

        $hero_slide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero_slide): RedirectResponse
    {
        StoredImage::delete($hero_slide->image);
        $hero_slide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Slide hero berhasil dihapus.');
    }
}
