<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaritimeCourseRequest;
use App\Models\MaritimeCourse;
use App\Support\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaritimeCourseController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.courses.index', [
            'items' => MaritimeCourse::query()->orderBy('title')->paginate(10)->withQueryString(),
            'editing' => $request->route('course'),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(MaritimeCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = StoredImage::store($request->file('image'), 'courses');

        MaritimeCourse::query()->create($data);

        return redirect()->route('admin.courses.index')->with('status', 'Pelatihan bahari berhasil ditambahkan.');
    }

    public function edit(Request $request, MaritimeCourse $course): View
    {
        return $this->index($request);
    }

    public function update(MaritimeCourseRequest $request, MaritimeCourse $course): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            StoredImage::delete($course->image);
            $data['image'] = StoredImage::store($request->file('image'), 'courses');
        } else {
            unset($data['image']);
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('status', 'Pelatihan bahari berhasil diperbarui.');
    }

    public function destroy(MaritimeCourse $course): RedirectResponse
    {
        StoredImage::delete($course->image);
        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'Pelatihan bahari berhasil dihapus.');
    }
}
