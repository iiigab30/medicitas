<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';
    protected $fillable = [
        'nombre',
        'correo',
        'telefono'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}