<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TrainingShipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $shipId = $this->route('training_ship')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('training_ships', 'slug')->ignore($shipId)],
            'code' => ['required', 'string', 'max:50'],
            'is_active' => ['boolean'],
            'planned_route' => ['required', 'array', 'min:2'],
            'planned_route.*' => ['array', 'size:2'],
            'planned_route.*.0' => ['required', 'numeric', 'between:-90,90'],
            'planned_route.*.1' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug kapal latih sudah digunakan.',
            'planned_route.min' => 'Rencana rute minimal memiliki 2 titik koordinat.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name', ''));
        $slug = trim((string) $this->input('slug', ''));
        $routeText = trim((string) $this->input('planned_route_text', ''));

        $coordinates = [];
        if ($routeText !== '') {
            foreach (preg_split('/\r?\n/', $routeText) ?: [] as $line) {
                $parts = array_map('trim', explode(',', $line));
                if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                    $coordinates[] = [(float) $parts[0], (float) $parts[1]];
                }
            }
        }

        $this->merge([
            'slug' => $slug !== '' ? $slug : Str::slug($name),
            'is_active' => $this->boolean('is_active'),
            'planned_route' => is_array($this->input('planned_route')) ? $this->input('planned_route') : $coordinates,
        ]);
    }
}
