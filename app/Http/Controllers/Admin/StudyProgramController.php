<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.study-programs.index', [
            'items' => StudyProgram::query()->orderBy('sort_order')->orderBy('id')->paginate(10)->withQueryString(),
            'editing' => $request->route('study_program'),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($request->validated());

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Request $request, StudyProgram $study_program): View
    {
        return $this->index($request);
    }

    public function update(StudyProgramRequest $request, StudyProgram $study_program): RedirectResponse
    {
        $study_program->update($request->validated());

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $study_program): RedirectResponse
    {
        $study_program->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
