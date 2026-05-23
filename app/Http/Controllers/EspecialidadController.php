<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEspecialidadRequest;
use App\Http\Requests\UpdateEspecialidadRequest;
use App\Models\Especialidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CONTROLADOR RESOURCE - Especialidades (solo admin)
 * CRUD de catálogo con validación mediante Form Request.
 */
class EspecialidadController extends Controller
{
    public function index(): View
    {
        // withCount: consulta Eloquent que cuenta doctores por especialidad
        $especialidades = Especialidad::withCount('doctores')->get();

        return view('especialidades.index', compact('especialidades'));
    }

    public function create(): View
    {
        return view('especialidades.create');
    }

    public function store(StoreEspecialidadRequest $request): RedirectResponse
    {
        Especialidad::create($request->validated());

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Especialidad creada correctamente.');
    }

    public function show(Especialidad $especialidad): View
    {
        $especialidad->load('doctores.user');

        return view('especialidades.show', compact('especialidad'));
    }

    public function edit(Especialidad $especialidad): View
    {
        return view('especialidades.edit', compact('especialidad'));
    }

    public function update(UpdateEspecialidadRequest $request, Especialidad $especialidad): RedirectResponse
    {
        $especialidad->update($request->validated());

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Especialidad actualizada correctamente.');
    }

    public function destroy(Especialidad $especialidad): RedirectResponse
    {
        $especialidad->delete();

        return redirect()
            ->route('especialidades.index')
            ->with('success', 'Especialidad eliminada correctamente.');
    }
}
