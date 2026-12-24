<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.facilities.index', [
            'items' => Facility::query()->orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString(),
            'editing' => $request->route('facility'),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Facility::query()->create($request->validated());

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        return $this->index($request);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $facility->update($request->validated());

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
