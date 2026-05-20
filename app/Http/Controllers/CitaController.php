<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Doctor;
use App\Http\Requests\StoreCitaRequest;
use App\Http\Requests\UpdateCitaRequest;

class CitaController extends Controller
{
    public function index()
    {
        $citas = Cita::with(['paciente','doctor'])->get();
        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        $pacientes = Paciente::all();
        $doctores = Doctor::all();

        return view('citas.create', compact('pacientes','doctores'));
    }

    public function store(StoreCitaRequest $request)
    {
        Cita::create($request->validated());
        return redirect()->route('citas.index');
    }

    public function show(Cita $cita)
    {
        return view('citas.show', compact('cita'));
    }

    public function edit(Cita $cita)
    {
        $pacientes = Paciente::all();
        $doctores = Doctor::all();

        return view('citas.edit', compact('cita','pacientes','doctores'));
    }

    public function update(UpdateCitaRequest $request, Cita $cita)
    {
        $cita->update($request->validated());
        return redirect()->route('citas.index');
    }

    public function destroy(Cita $cita)
    {
        $cita->delete();
        return redirect()->route('citas.index');
    }
}