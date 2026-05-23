<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN - Servicios y tabla pivote doctor_servicio
 * Implementa relación muchos a muchos (belongsToMany) entre doctores y servicios.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // Tabla pivote para relación N:M
        Schema::create('doctor_servicio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')
                ->constrained('doctores')
                ->onDelete('cascade');
            $table->foreignId('servicio_id')
                ->constrained('servicios')
                ->onDelete('cascade');
            $table->timestamps();

            $table->unique(['doctor_id', 'servicio_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_servicio');
        Schema::dropIfExists('servicios');
    }
};
