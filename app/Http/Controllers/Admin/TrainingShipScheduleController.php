<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingShipScheduleRequest;
use App\Models\MaritimeCourse;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingShipScheduleController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.schedules.index', [
            'items' => TrainingShipSchedule::query()
                ->with(['trainingShip', 'maritimeCourse'])
                ->orderBy('departure_date')
                ->orderBy('id')
                ->paginate(10)
                ->withQueryString(),
            'editing' => $request->route('schedule'),
            'ships' => TrainingShip::query()->orderBy('name')->pluck('name', 'id')->all(),
            'courses' => MaritimeCourse::query()->orderBy('title')->pluck('title', 'id')->all(),
            'statuses' => [
                'terjadwal' => 'Terjadwal',
                'berlayar' => 'Berlayar',
                'selesai' => 'Selesai',
                'batal' => 'Batal',
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(TrainingShipScheduleRequest $request): RedirectResponse
    {
        TrainingShipSchedule::query()->create($request->validated());

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal kapal latih berhasil ditambahkan.');
    }

    public function edit(Request $request, TrainingShipSchedule $schedule): View
    {
        return $this->index($request);
    }

    public function update(TrainingShipScheduleRequest $request, TrainingShipSchedule $schedule): RedirectResponse
    {
        $schedule->update($request->validated());

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal kapal latih berhasil diperbarui.');
    }

    public function destroy(TrainingShipSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('status', 'Jadwal kapal latih berhasil dihapus.');
    }
}
