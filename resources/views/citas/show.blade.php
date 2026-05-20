@extends('layouts.main')

@section('content')

<div class="card p-4">

    <h2 class="mb-4">
        Detalle de Cita
    </h2>

    <p>
        <strong>Doctor:</strong>
        {{ $cita->doctor->user->name }}
    </p>

    <p>
        <strong>Paciente:</strong>
        {{ $cita->paciente->user->name }}
    </p>

    <p>
        <strong>Fecha:</strong>
        {{ $cita->fecha }}
    </p>

    <p>
        <strong>Hora:</strong>
        {{ $cita->hora }}
    </p>

    <p>
        <strong>Motivo:</strong>
        {{ $cita->motivo }}
    </p>

    <p>
        <strong>Estado:</strong>
        {{ $cita->estado }}
    </p>

    <a href="{{ route('citas.index') }}"
       class="btn btn-secondary">

        Volver

    </a>

</div>

@endsection