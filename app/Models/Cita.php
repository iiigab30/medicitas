<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MODELO ELOQUENT - Cita (recurso principal del CRUD)
 * Representa la tabla 'citas' y sus relaciones con paciente y doctor.
 */
class Cita extends Model
{
    protected $table = 'citas';

    // Mass assignment: campos permitidos al crear/actualizar con ::create() o ::update()
    protected $fillable = [
        'paciente_id',
        'doctor_id',
        'fecha',
        'hora',
        'motivo',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    /** Relación belongsTo: cada cita pertenece a un paciente */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    /** Relación belongsTo: cada cita pertenece a un doctor */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Scope Eloquent: filtra citas según el usuario en sesión.
     * Cada rol solo ve sus propias citas (doctor o paciente).
     */
    public function scopeForAuthUser(Builder $query): Builder
    {
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('0 = 1');
        }

        if ($user->isDoctor() && $user->doctor) {
            return $query->where('doctor_id', $user->doctor->id);
        }

        if ($user->isPaciente() && $user->paciente) {
            return $query->where('paciente_id', $user->paciente->id);
        }

        return $query->whereRaw('0 = 1');
    }
}
