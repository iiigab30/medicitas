@extends('layouts.main')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h1 class="fw-bold">Especialidades</h1>
    <a href="{{ route('especialidades.create') }}" class="btn btn-primary">Nueva Especialidad</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card p-4">
    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Doctores</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($especialidades as $especialidad)
                <tr>
                    <td>{{ $especialidad->id }}</td>
                    <td>{{ $especialidad->nombre }}</td>
                    <td>{{ $especialidad->doctores_count }}</td>
                    <td>
                        <a href="{{ route('especialidades.show', $especialidad) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('especialidades.edit', $especialidad) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('especialidades.destroy', $especialidad) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar especialidad?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Sin especialidades.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
