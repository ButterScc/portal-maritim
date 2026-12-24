<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TrainingShipRequest;
use App\Models\TrainingShip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainingShipController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', TrainingShip::class);

        return view('admin.training-ships.index', [
            'items' => TrainingShip::query()->orderBy('name')->paginate(10)->withQueryString(),
            'editing' => $request->route('training_ship'),
            'plainToken' => $request->session()->pull('plain_token'),
            'tokenShipName' => $request->session()->pull('token_ship'),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(TrainingShipRequest $request): RedirectResponse
    {
        $this->authorize('create', TrainingShip::class);

        $plainToken = Str::random(64);
        $data = $request->validated();
        $data['token_hash'] = $this->hashToken($plainToken);

        $ship = TrainingShip::query()->create($data);

        return redirect()->route('admin.training-ships.index')
            ->with('status', 'Kapal latih '.$ship->name.' berhasil ditambahkan.')
            ->with('plain_token', $plainToken)
            ->with('token_ship', $ship->name);
    }

    public function edit(Request $request, TrainingShip $training_ship): View
    {
        $this->authorize('update', $training_ship);

        return $this->index($request);
    }

    public function update(TrainingShipRequest $request, TrainingShip $training_ship): RedirectResponse
    {
        $this->authorize('update', $training_ship);

        $training_ship->update($request->validated());

        return redirect()->route('admin.training-ships.index')->with('status', 'Kapal latih berhasil diperbarui.');
    }

    public function regenerateToken(TrainingShip $training_ship): RedirectResponse
    {
        $this->authorize('update', $training_ship);

        $plainToken = Str::random(64);
        $training_ship->update(['token_hash' => $this->hashToken($plainToken)]);

        return redirect()->route('admin.training-ships.index')
            ->with('status', 'Token API '.$training_ship->name.' berhasil dibuat ulang.')
            ->with('plain_token', $plainToken)
            ->with('token_ship', $training_ship->name);
    }

    public function destroy(TrainingShip $training_ship): RedirectResponse
    {
        $this->authorize('delete', $training_ship);

        if ($training_ship->schedules()->exists()) {
            return redirect()->route('admin.training-ships.index')
                ->withErrors(['training_ship' => 'Kapal masih memiliki jadwal pelayaran dan tidak dapat dihapus.']);
        }

        $training_ship->delete();

        return redirect()->route('admin.training-ships.index')->with('status', 'Kapal latih berhasil dihapus.');
    }

    private function hashToken(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }
}
