<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * MODELO ELOQUENT - Doctor
 * Perfil profesional vinculado a un usuario con rol 'doctor'.
 */
class Doctor extends Model
{
    protected $table = 'doctores';

    protected $fillable = [
        'user_id',
        'especialidad_id',
        'telefono',
        'horario',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class);
    }

    /** Relación hasMany: un doctor tiene muchas citas */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /**
     * Relación belongsToMany (N:M) con Servicio mediante tabla pivote doctor_servicio.
     * Requisito de la rúbrica: uso de belongsToMany.
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'doctor_servicio');
    }
}
