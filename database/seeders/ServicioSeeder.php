<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'Consulta general', 'descripcion' => 'Evaluación médica inicial.'],
            ['nombre' => 'Control de presión', 'descripcion' => 'Monitoreo de hipertensión.'],
            ['nombre' => 'Certificado médico', 'descripcion' => 'Emisión de constancias médicas.'],
        ];

        $ids = [];

        foreach ($servicios as $data) {
            $servicio = Servicio::firstOrCreate(
                ['nombre' => $data['nombre']],
                ['descripcion' => $data['descripcion']]
            );
            $ids[] = $servicio->id;
        }

        Doctor::all()->each(fn (Doctor $doctor) => $doctor->servicios()->syncWithoutDetaching($ids));
    }
}
