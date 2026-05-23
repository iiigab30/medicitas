<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN - Tabla citas
 * Incluye: PK, FK, restricciones (enum, cascade), timestamps (requisito rúbrica).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id(); // Clave primaria

            // Clave foránea hacia doctores con eliminación en cascada
            $table->foreignId('doctor_id')
                ->constrained('doctores')
                ->onDelete('cascade');

            $table->foreignId('paciente_id')
                ->constrained()
                ->onDelete('cascade');

            $table->date('fecha');
            $table->time('hora');
            $table->text('motivo');

            // Restricción: solo valores permitidos para el estado de la cita
            $table->enum('estado', [
                'pendiente',
                'confirmada',
                'cancelada',
                'completada',
            ])->default('pendiente');

            $table->timestamps(); // created_at y updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
