<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $key = (string) ($this->route('key') ?: $this->input('key', ''));

        return [
            'key' => ['required', Rule::in(['sambutan-pimpinan', 'profil-visi-misi'])],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'array'],
            ...($key === 'profil-visi-misi' ? [
                'content.about' => ['required', 'string', 'max:5000'],
                'content.vision' => ['required', 'string', 'max:2000'],
                'content.missions' => ['required', 'array', 'min:1'],
                'content.missions.*' => ['required', 'string', 'max:1000'],
                'content.values' => ['required', 'array', 'min:1'],
                'content.values.*.title' => ['required', 'string', 'max:255'],
                'content.values.*.description' => ['required', 'string', 'max:1000'],
            ] : [
                'content.name' => ['required', 'string', 'max:255'],
                'content.role' => ['required', 'string', 'max:255'],
                'content.photo' => ['required', 'string', 'max:255'],
                'content.quote' => ['required', 'string', 'max:3000'],
                'content.message' => ['required', 'string', 'max:5000'],
            ]),
        ];
    }

    public function messages(): array
    {
        return [
            'content.missions.required' => 'Misi wajib diisi minimal satu baris.',
            'content.values.required' => 'Nilai wajib diisi minimal satu baris.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $content = (array) $this->input('content', []);
        $missionsText = trim((string) $this->input('missions_text', ''));
        $valuesText = trim((string) $this->input('values_text', ''));

        if ($missionsText !== '') {
            $content['missions'] = array_values(array_filter(
                array_map('trim', preg_split('/\r?\n/', $missionsText) ?: []),
                fn (string $line) => $line !== ''
            ));
        } elseif (isset($content['missions']) && is_array($content['missions'])) {
            $content['missions'] = array_values(array_filter(
                $content['missions'],
                fn ($value) => is_string($value) && trim($value) !== ''
            ));
        }

        if ($valuesText !== '') {
            $values = [];
            foreach (preg_split('/\r?\n/', $valuesText) ?: [] as $line) {
                $parts = array_map('trim', explode('|', $line, 2));
                if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
                    $values[] = ['title' => $parts[0], 'description' => $parts[1]];
                }
            }
            $content['values'] = $values;
        } elseif (isset($content['values']) && is_array($content['values'])) {
            $content['values'] = array_values(array_filter(
                $content['values'],
                fn ($value) => is_array($value) && trim((string) ($value['title'] ?? '')) !== ''
            ));
        }

        $this->merge(['content' => $content]);
    }
}
