<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctores';
    protected $fillable = [
        'nombre',
        'especialidad_id'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class);
    }
}