<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DashboardController;

Route::resource('citas', CitaController::class);
Route::resource('especialidades', EspecialidadController::class);
Route::resource('doctores', DoctorController::class);
Route::resource('pacientes', PacienteController::class);


Route::get('/', function () {
    if(auth()->check()) {
        return redirect('/dashboard');
    }

    return view('inicio');

});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('citas', CitaController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource(
        'especialidades',
        EspecialidadController::class
    );

});

Route::middleware(['auth', 'role:doctor'])
    ->group(function () {

});

Route::middleware(['auth', 'role:paciente'])
    ->group(function () {

});


require __DIR__.'/auth.php';
