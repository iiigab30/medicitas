@extends('layouts.main')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h1 class="fw-bold">Doctores</h1>
    <a href="{{ route('doctores.create') }}" class="btn btn-primary">Registrar Doctor</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4">
    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Horario</th>
                <th>Servicios</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctores as $doctor)
                <tr>
                    <td>{{ $doctor->user?->name ?? 'Sin usuario vinculado' }}</td>
                    <td>{{ $doctor->especialidad->nombre ?? '—' }}</td>
                    <td>{{ $doctor->telefono }}</td>
                    <td>{{ $doctor->horario }}</td>
                    <td>{{ $doctor->servicios->pluck('nombre')->join(', ') ?: '—' }}</td>
                    <td>
                        <a href="{{ route('doctores.show', $doctor) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('doctores.edit', $doctor) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('doctores.destroy', $doctor) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar doctor?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Sin doctores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
