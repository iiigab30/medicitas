@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">{{ $especialidad->nombre }}</h2>
    <p><strong>Descripción:</strong> {{ $especialidad->descripcion ?? 'Sin descripción' }}</p>

    <h5 class="mt-4">Doctores asignados</h5>
    <ul>
        @forelse($especialidad->doctores as $doctor)
            <li>{{ $doctor->user->name }} — {{ $doctor->telefono }}</li>
        @empty
            <li class="text-muted">No hay doctores en esta especialidad.</li>
        @endforelse
    </ul>

    <a href="{{ route('especialidades.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>

@endsection
