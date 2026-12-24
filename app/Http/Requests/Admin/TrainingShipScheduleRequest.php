<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrainingShipScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && in_array($this->user()->role, ['admin', 'editor'], true);
    }

    public function rules(): array
    {
        return [
            'training_ship_id' => ['required', 'integer', 'exists:training_ships,id'],
            'maritime_course_id' => ['required', 'integer', 'exists:maritime_courses,id'],
            'departure_port' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'departure_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:departure_date'],
            'quota' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(['terjadwal', 'berlayar', 'selesai', 'batal'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'return_date.after_or_equal' => 'Tanggal kembali tidak boleh lebih awal dari tanggal berangkat.',
            'quota.min' => 'Kuota harus lebih dari 0.',
        ];
    }
}
