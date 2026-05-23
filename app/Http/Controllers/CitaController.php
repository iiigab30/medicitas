<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaEstadoRequest;
use App\Http\Requests\UpdateCitaRequest;
use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CONTROLADOR RESOURCE - Citas (CRUD completo)
 * Capa C del MVC: recibe peticiones HTTP, aplica reglas de negocio y retorna vistas o redirecciones.
 */
class CitaController extends Controller
{
    /** READ (listado) - Consulta Eloquent con relaciones y filtro por usuario */
    public function index(): View
    {
        $citas = Cita::with(['paciente.user', 'doctor.user'])
            ->forAuthUser()
            ->latest('fecha')
            ->get();

        return view('citas.index', compact('citas'));
    }

    /** CREATE (formulario) - Solo pacientes pueden agendar */
    public function create(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->isDoctor()) {
            abort(403, 'Los doctores no pueden crear citas.');
        }

        if (! $user->paciente) {
            abort(403, 'Solo los pacientes pueden agendar citas.');
        }

        $doctores = Doctor::with('user', 'especialidad')->get();
        $pacientes = Paciente::with('user')
            ->where('id', $user->paciente->id)
            ->get();

        return view('citas.create', compact('pacientes', 'doctores'));
    }

    /** STORE - Validación con Form Request + persistencia Eloquent */
    public function store(StoreCitaRequest $request): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->paciente) {
            abort(403, 'Solo los pacientes pueden agendar citas.');
        }

        $data = $request->validated();
        $data['estado'] = 'pendiente';
        $data['paciente_id'] = $user->paciente->id;

        Cita::create($data);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita registrada correctamente.');
    }

    /** SHOW (detalle) */
    public function show(Cita $cita): View
    {
        $this->authorizeCita($cita);

        $cita->load(['paciente.user', 'doctor.user', 'doctor.especialidad']);

        return view('citas.show', compact('cita'));
    }

    /** EDIT (formulario de edición) */
    public function edit(Cita $cita): View
    {
        $this->authorizeCita($cita);

        $doctores = Doctor::with('user', 'especialidad')->get();
        $pacientes = Paciente::with('user')
            ->where('id', $cita->paciente_id)
            ->get();

        return view('citas.edit', compact('cita', 'pacientes', 'doctores'));
    }

    /** UPDATE - Reglas distintas según rol en UpdateCitaRequest */
    public function update(UpdateCitaRequest $request, Cita $cita): RedirectResponse
    {
        $this->authorizeCita($cita);

        $data = $request->validated();

        if (auth()->user()->isPaciente() || auth()->user()->isDoctor()) {
            $data['paciente_id'] = $cita->paciente_id;
            $data['doctor_id'] = $cita->doctor_id;
        }

        $cita->update($data);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita actualizada correctamente.');
    }

    /** Acción extra: paciente confirma o cancela cita rápidamente */
    public function updateEstado(UpdateCitaEstadoRequest $request, Cita $cita): RedirectResponse
    {
        $this->authorizeCita($cita);

        $cita->update(['estado' => $request->validated('estado')]);

        return redirect()
            ->route('citas.index')
            ->with('success', 'Estado de la cita actualizado correctamente.');
    }

    /** DELETE - Solo el paciente dueño puede eliminar */
    public function destroy(Cita $cita): RedirectResponse
    {
        $this->authorizeCita($cita);

        if (! auth()->user()->isPaciente()) {
            abort(403, 'Solo los pacientes pueden eliminar sus citas.');
        }

        $cita->delete();

        return redirect()
            ->route('citas.index')
            ->with('success', 'Cita eliminada correctamente.');
    }

    /** Seguridad: impide ver/editar citas de otros usuarios */
    private function authorizeCita(Cita $cita): void
    {
        if (! auth()->user()->ownsCita($cita)) {
            abort(403, 'No tienes permisos para acceder a esta cita.');
        }
    }
}
