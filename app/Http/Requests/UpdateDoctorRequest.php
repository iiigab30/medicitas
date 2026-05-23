<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'telefono' => ['required', 'string', 'max:20'],
            'horario' => ['required', 'string', 'max:255'],
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['exists:servicios,id'],
        ];
    }
}
