<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

/**
 * FORM REQUEST - Registro público (paciente o doctor)
 * Valida campos comunes y condicionales según el rol seleccionado.
 */
class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:paciente,doctor'],
            'telefono' => ['required', 'string', 'max:20'],
        ];

        if ($this->input('role') === 'paciente') {
            $rules['direccion'] = ['required', 'string', 'max:255'];
            $rules['fecha_nacimiento'] = ['required', 'date', 'before:today'];
        }

        if ($this->input('role') === 'doctor') {
            $rules['especialidad_id'] = ['required', 'exists:especialidades,id'];
            $rules['horario'] = ['required', 'string', 'max:255'];
            $rules['servicios'] = ['nullable', 'array'];
            $rules['servicios.*'] = ['exists:servicios,id'];
        }

        return $rules;
    }
}
