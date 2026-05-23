<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Models\Doctor;
use App\Models\Especialidad;
use App\Models\Paciente;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * CONTROLADOR - Registro público de usuarios
 * Crea User + perfil (Paciente o Doctor) en una transacción según el rol elegido.
 */
class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $especialidades = Especialidad::orderBy('nombre')->get();
        $servicios = Servicio::orderBy('nombre')->get();

        return view('auth.register', compact('especialidades', 'servicios'));
    }

    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $servicios = $validated['servicios'] ?? [];
        unset($validated['servicios'], $validated['password_confirmation']);

        $user = DB::transaction(function () use ($validated, $servicios) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === 'paciente') {
                Paciente::create([
                    'user_id' => $user->id,
                    'telefono' => $validated['telefono'],
                    'direccion' => $validated['direccion'],
                    'fecha_nacimiento' => $validated['fecha_nacimiento'],
                ]);
            }

            if ($validated['role'] === 'doctor') {
                $doctor = Doctor::create([
                    'user_id' => $user->id,
                    'especialidad_id' => $validated['especialidad_id'],
                    'telefono' => $validated['telefono'],
                    'horario' => $validated['horario'],
                ]);

                $doctor->servicios()->sync($servicios);
            }

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard', absolute: false))
            ->with('success', 'Registro completado correctamente.');
    }
}
