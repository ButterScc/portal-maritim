<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class MaritimeCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id;
        $course = $this->route('course');
        $imageRule = $course ? ['nullable'] : ['required'];

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('maritime_courses', 'slug')->ignore($courseId)],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'requirements' => ['required', 'string', 'max:3000'],
            'image' => [...$imageRule, File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(2048)],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug pelatihan sudah digunakan.',
            'image.required' => 'Gambar wajib diunggah.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $title = trim((string) $this->input('title', ''));
        $slug = trim((string) $this->input('slug', ''));

        $this->merge([
            'slug' => $slug !== '' ? $slug : Str::slug($title),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
