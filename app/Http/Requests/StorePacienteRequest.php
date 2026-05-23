<?php

namespace App\Http\Requests;

/**
 * FORM REQUEST - Registro de paciente por el administrador
 */

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StorePacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'modo' => ['required', 'in:nuevo,existente'],
            'telefono' => ['required', 'string', 'max:20'],
            'direccion' => ['required', 'string', 'max:255'],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
        ];

        if ($this->input('modo') === 'existente') {
            $rules['user_id'] = [
                'required',
                'exists:users,id',
                Rule::exists('users', 'id')->where('role', 'paciente'),
                'unique:pacientes,user_id',
            ];
        } else {
            $rules['name'] = ['required', 'string', 'max:255'];
            $rules['email'] = ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class];
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Selecciona un usuario paciente sin perfil o crea uno nuevo.',
            'user_id.unique' => 'Ese usuario ya tiene un perfil de paciente registrado.',
        ];
    }
}
