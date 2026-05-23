<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST - Validación al crear una cita
 * Requisito rúbrica: validaciones en Form Request, no en el controlador.
 */
class StoreCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paciente_id' => ['required', 'exists:pacientes,id'],
            'doctor_id' => ['required', 'exists:doctores,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required'],
            'motivo' => ['required', 'string', 'max:1000'],
            'estado' => ['nullable', 'in:pendiente,confirmada,cancelada,completada'],
        ];
    }
}
