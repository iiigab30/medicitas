@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Editar Paciente — {{ $paciente->user->name }}</h2>

    <form action="{{ route('pacientes.update', $paciente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $paciente->telefono) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $paciente->direccion) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento?->format('Y-m-d')) }}" required>
        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
