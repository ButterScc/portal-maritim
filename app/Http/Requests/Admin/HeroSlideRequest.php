<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $slide = $this->route('hero_slide');
        $imageRule = $slide ? ['nullable'] : ['required'];

        return [
            'eyebrow' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => [...$imageRule, File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(2048)],
            'image_alt' => ['required', 'string', 'max:255'],
            'caption_title' => ['required', 'string', 'max:255'],
            'caption_sub' => ['required', 'string', 'max:255'],
            'primary_label' => ['required', 'string', 'max:255'],
            'primary_route' => ['required', Rule::in($this->publicRoutes())],
            'secondary_label' => ['required', 'string', 'max:255'],
            'secondary_route' => ['required', Rule::in($this->publicRoutes())],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Gambar wajib diunggah.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return list<string>
     */
    private function publicRoutes(): array
    {
        return [
            'home', 'profile', 'study-programs', 'facilities',
            'posts.index', 'courses.index', 'schedules.index', 'tracking.index',
        ];
    }
}
