<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        $postId = $this->route('post')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($postId)],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'array', 'min:1'],
            'body.*' => ['required', 'string', 'max:10000'],
            'image' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug sudah digunakan oleh berita atau pengumuman lain.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'body.required' => 'Isi berita wajib diisi.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $title = trim((string) $this->input('title', ''));
        $slug = trim((string) $this->input('slug', ''));

        if ($slug === '' && $title !== '') {
            $slug = Str::slug($title);
        }

        $bodyText = trim((string) $this->input('body_text', ''));
        $paragraphs = array_values(array_filter(
            preg_split('/\r?\n\s*\r?\n|\r?\n/', $bodyText) ?: [],
            fn ($part) => trim($part) !== ''
        ));

        $this->merge([
            'slug' => $slug,
            'body' => $this->has('body') && is_array($this->input('body')) ? $this->input('body') : $paragraphs,
            'published_at' => $this->input('published_at') ?: null,
        ]);
    }
}
