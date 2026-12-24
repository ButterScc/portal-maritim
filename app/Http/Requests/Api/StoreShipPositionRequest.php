<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class StoreShipPositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'speed_knots' => ['required', 'numeric', 'min:0'],
            'heading' => ['required', 'integer', 'between:0,360'],
            'recorded_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.between' => 'Latitude harus berada di antara -90 dan 90.',
            'longitude.between' => 'Longitude harus berada di antara -180 dan 180.',
            'speed_knots.min' => 'Kecepatan tidak boleh negatif.',
            'heading.between' => 'Arah harus berada di antara 0 dan 360 derajat.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'speed_knots' => $this->input('speed_knots', $this->input('speed')),
            'heading' => $this->input('heading', $this->input('direction', $this->input('course'))),
        ]);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, response()->json([
            'message' => 'Data posisi tidak valid.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
