<?php

/**
 * RUTAS WEB - MediCitas
 * Define las URLs del sistema y conecta cada ruta con su Controlador (capa C del MVC).
 * Las vistas Blade se retornan desde los controladores.
 */

use App\Http\Controllers\CitaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Página principal pública (Vista: inicio.blade.php)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('inicio');
});

// Rutas protegidas: requieren iniciar sesión (middleware auth)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD de citas (recurso principal del desafío) - Controlador Resource
    Route::patch('citas/{cita}/estado', [CitaController::class, 'updateEstado'])->name('citas.estado');
    Route::resource('citas', CitaController::class);
});

// Solo el rol admin puede gestionar catálogos del sistema
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('especialidades', EspecialidadController::class)
        ->parameters(['especialidades' => 'especialidad']);

    // parameters() corrige el enlace del modelo (doctor) con la URL en español
    Route::resource('doctores', DoctorController::class)
        ->parameters(['doctores' => 'doctor']);

    Route::resource('pacientes', PacienteController::class);
});

require __DIR__.'/auth.php';
