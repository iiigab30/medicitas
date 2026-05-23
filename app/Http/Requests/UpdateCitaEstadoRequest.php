<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FORM REQUEST - Cambio rápido de estado por el paciente (confirmar/cancelar)
 */
class UpdateCitaEstadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPaciente();
    }

    public function rules(): array
    {
        return [
            'estado' => ['required', 'in:confirmada,cancelada'],
        ];
    }
}
