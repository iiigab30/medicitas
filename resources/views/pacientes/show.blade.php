@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">{{ $paciente->user->name }}</h2>
    <p><strong>Correo:</strong> {{ $paciente->user->email }}</p>
    <p><strong>Teléfono:</strong> {{ $paciente->telefono }}</p>
    <p><strong>Dirección:</strong> {{ $paciente->direccion }}</p>
    <p><strong>Fecha de nacimiento:</strong> {{ $paciente->fecha_nacimiento?->format('d/m/Y') }}</p>

    <h5 class="mt-4">Historial de citas</h5>
    <ul>
        @forelse($paciente->citas as $cita)
            <li>{{ $cita->fecha?->format('d/m/Y') }} {{ $cita->hora }} — Dr. {{ $cita->doctor->user->name }} ({{ $cita->estado }})</li>
        @empty
            <li class="text-muted">Sin citas.</li>
        @endforelse
    </ul>

    <a href="{{ route('pacientes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>

@endsection
