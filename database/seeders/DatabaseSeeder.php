<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Paciente;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * SEEDER - Datos de prueba para demostración y defensa
 * Ejecutar con: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $especialidad = Especialidad::create([
            'nombre' => 'Medicina General',
            'descripcion' => 'Atención primaria y consultas generales.',
        ]);

        $servicios = collect([
            ['nombre' => 'Consulta general', 'descripcion' => 'Evaluación médica inicial.'],
            ['nombre' => 'Control de presión', 'descripcion' => 'Monitoreo de hipertensión.'],
            ['nombre' => 'Certificado médico', 'descripcion' => 'Emisión de constancias médicas.'],
        ])->map(fn (array $data) => Servicio::create($data));

        // Usuario administrador (gestiona catálogos, no agenda citas)
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        $doctorUser = User::create([
            'name' => 'Dr. Juan Pérez',
            'email' => 'doctor@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'especialidad_id' => $especialidad->id,
            'telefono' => '7000-0001',
            'horario' => 'Lunes a Viernes 8:00 - 16:00',
        ]);

        $doctor->servicios()->sync($servicios->pluck('id'));

        $pacienteUser = User::create([
            'name' => 'María López',
            'email' => 'paciente@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'paciente',
        ]);

        Paciente::create([
            'user_id' => $pacienteUser->id,
            'telefono' => '7000-0002',
            'direccion' => 'San Salvador',
            'fecha_nacimiento' => '1995-06-15',
        ]);
    }
}
