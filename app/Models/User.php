<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * MODELO ELOQUENT - User (autenticación Laravel)
 * Tabla central de login. El campo 'role' define permisos en la aplicación.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Encriptación automática de contraseña
        ];
    }

    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class);
    }

    public function paciente(): HasOne
    {
        return $this->hasOne(Paciente::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDoctor(): bool
    {
        return $this->role === 'doctor';
    }

    public function isPaciente(): bool
    {
        return $this->role === 'paciente';
    }

    /**
     * Regla de negocio: verifica si la cita pertenece al usuario en sesión.
     */
    public function ownsCita(Cita $cita): bool
    {
        if ($this->doctor && $cita->doctor_id === $this->doctor->id) {
            return true;
        }

        if ($this->paciente && $cita->paciente_id === $this->paciente->id) {
            return true;
        }

        return false;
    }
}
