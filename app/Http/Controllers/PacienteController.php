<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * CONTROLADOR RESOURCE - Pacientes (solo admin)
 * Gestiona el perfil clínico vinculado a usuarios con rol paciente.
 */
class PacienteController extends Controller
{
    public function index(): View
    {
        $pacientes = Paciente::with('user')->get();

        return view('pacientes.index', compact('pacientes'));
    }

    public function create(): View
    {
        $usuarios = User::where('role', 'paciente')
            ->whereDoesntHave('paciente')
            ->orderBy('name')
            ->get();

        $modoPorDefecto = $usuarios->isEmpty() ? 'nuevo' : old('modo', 'nuevo');

        return view('pacientes.create', compact('usuarios', 'modoPorDefecto'));
    }

    public function store(StorePacienteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            if ($validated['modo'] === 'existente') {
                $userId = $validated['user_id'];
            } else {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'paciente',
                ]);
                $userId = $user->id;
            }

            Paciente::create([
                'user_id' => $userId,
                'telefono' => $validated['telefono'],
                'direccion' => $validated['direccion'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
            ]);
        });

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente registrado correctamente.');
    }

    public function show(Paciente $paciente): View
    {
        $paciente->load(['user', 'citas.doctor.user']);

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente): View
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(UpdatePacienteRequest $request, Paciente $paciente): RedirectResponse
    {
        $paciente->update($request->validated());

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Paciente $paciente): RedirectResponse
    {
        DB::transaction(function () use ($paciente) {
            $user = $paciente->user;

            $paciente->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente eliminado correctamente.');
    }
}
