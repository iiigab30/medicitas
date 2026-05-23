<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * FORM REQUEST - Registro de doctor por el administrador
 * Soporta modo 'nuevo' (crea User) o 'existente' (vincula User ya creado).
 */
class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'modo' => ['required', 'in:nuevo,existente'],
            'especialidad_id' => ['required', 'exists:especialidades,id'],
            'telefono' => ['required', 'string', 'max:20'],
            'horario' => ['required', 'string', 'max:255'],
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['exists:servicios,id'],
        ];

        if ($this->input('modo') === 'existente') {
            $rules['user_id'] = [
                'required',
                'exists:users,id',
                Rule::exists('users', 'id')->where('role', 'doctor'),
                'unique:doctores,user_id',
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
            'user_id.required' => 'Selecciona un usuario doctor sin perfil o crea uno nuevo.',
            'user_id.unique' => 'Ese usuario ya tiene un perfil de doctor registrado.',
        ];
    }
}
