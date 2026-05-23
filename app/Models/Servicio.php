<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * MODELO ELOQUENT - Servicio médico
 * Permite relación muchos a muchos con doctores (tabla pivote doctor_servicio).
 */
class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function doctores(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'doctor_servicio');
    }
}
