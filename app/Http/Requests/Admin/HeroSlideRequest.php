<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'eyebrow' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['required', 'string', 'max:255'],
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
