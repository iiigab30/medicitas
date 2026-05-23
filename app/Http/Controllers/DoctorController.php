<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * CONTROLADOR RESOURCE - Doctores (solo admin)
 * Permite crear usuario + perfil doctor, o vincular usuario existente.
 */
class DoctorController extends Controller
{
    public function index(): View
    {
        $doctores = Doctor::with(['user', 'especialidad', 'servicios'])->get();

        return view('doctores.index', compact('doctores'));
    }

    public function create(): View
    {
        $usuarios = User::where('role', 'doctor')
            ->whereDoesntHave('doctor')
            ->orderBy('name')
            ->get();

        $especialidades = Especialidad::orderBy('nombre')->get();
        $servicios = Servicio::orderBy('nombre')->get();
        $modoPorDefecto = $usuarios->isEmpty() ? 'nuevo' : old('modo', 'nuevo');

        return view('doctores.create', compact(
            'usuarios',
            'especialidades',
            'servicios',
            'modoPorDefecto'
        ));
    }

    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $servicios = $validated['servicios'] ?? [];

        DB::transaction(function () use ($validated, $servicios) {
            if ($validated['modo'] === 'existente') {
                $userId = $validated['user_id'];
            } else {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'doctor',
                ]);
                $userId = $user->id;
            }

            $doctor = Doctor::create([
                'user_id' => $userId,
                'especialidad_id' => $validated['especialidad_id'],
                'telefono' => $validated['telefono'],
                'horario' => $validated['horario'],
            ]);

            // Sincroniza relación N:M en tabla pivote doctor_servicio
            $doctor->servicios()->sync($servicios);
        });

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Doctor registrado correctamente.');
    }

    public function show(Doctor $doctor): View
    {
        $doctor->load(['user', 'especialidad', 'servicios', 'citas.paciente.user']);

        return view('doctores.show', compact('doctor'));
    }

    public function edit(Doctor $doctor): View
    {
        $doctor->load(['user', 'especialidad', 'servicios']);

        $especialidades = Especialidad::orderBy('nombre')->get();
        $servicios = Servicio::orderBy('nombre')->get();

        return view('doctores.edit', compact('doctor', 'especialidades', 'servicios'));
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validated();
        $servicios = $validated['servicios'] ?? [];
        unset($validated['servicios']);

        $doctor->update($validated);
        $doctor->servicios()->sync($servicios);

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Doctor actualizado correctamente.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        DB::transaction(function () use ($doctor) {
            $user = $doctor->user;

            $doctor->servicios()->detach();
            $doctor->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('doctores.index')
            ->with('success', 'Doctor eliminado correctamente.');
    }
}
