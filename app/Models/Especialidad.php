<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * MODELO ELOQUENT - Especialidad médica
 * Catálogo administrado solo por el rol admin.
 */
class Especialidad extends Model
{
    protected $table = 'especialidades';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    public function doctores(): HasMany
    {
        return $this->hasMany(Doctor::class);
    }
}
