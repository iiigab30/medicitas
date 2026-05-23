<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST - Validación al editar una cita
 * Las reglas de 'estado' cambian según el rol del usuario autenticado.
 */
class UpdateCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'paciente_id' => ['required', 'exists:pacientes,id'],
            'doctor_id' => ['required', 'exists:doctores,id'],
            'fecha' => ['required', 'date'],
            'hora' => ['required'],
            'motivo' => ['required', 'string', 'max:1000'],
        ];

        if ($this->user()->isPaciente()) {
            $rules['estado'] = ['required', 'in:confirmada,cancelada'];
        } else {
            $rules['estado'] = ['required', 'in:pendiente,confirmada,cancelada,completada'];
        }

        return $rules;
    }
}
