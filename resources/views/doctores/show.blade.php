@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">{{ $doctor->user?->name ?? 'Doctor #'.$doctor->id }}</h2>
    <p><strong>Correo:</strong> {{ $doctor->user?->email ?? '—' }}</p>
    <p><strong>Especialidad:</strong> {{ $doctor->especialidad?->nombre ?? '—' }}</p>
    <p><strong>Teléfono:</strong> {{ $doctor->telefono }}</p>
    <p><strong>Horario:</strong> {{ $doctor->horario }}</p>

    <p><strong>Servicios:</strong>
        @if($doctor->servicios->isNotEmpty())
            {{ $doctor->servicios->pluck('nombre')->join(', ') }}
        @else
            <span class="text-muted">Sin servicios asignados</span>
        @endif
    </p>

    <h5 class="mt-4">Citas asignadas</h5>
    <ul>
        @forelse($doctor->citas as $cita)
            <li>
                {{ $cita->fecha?->format('d/m/Y') }} {{ $cita->hora }}
                — {{ $cita->paciente?->user?->name ?? 'Paciente' }} ({{ $cita->estado }})
            </li>
        @empty
            <li class="text-muted">Sin citas.</li>
        @endforelse
    </ul>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('doctores.index') }}" class="btn btn-secondary">Volver</a>
        <a href="{{ route('doctores.edit', $doctor) }}" class="btn btn-warning">Editar</a>
        <form action="{{ route('doctores.destroy', $doctor) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"
                    onclick="return confirm('¿Eliminar este doctor y su usuario?')">
                Eliminar
            </button>
        </form>
    </div>
</div>

@endsection
