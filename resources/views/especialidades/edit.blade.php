@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Editar Especialidad</h2>

    <form action="{{ route('especialidades.update', $especialidad) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $especialidad->nombre) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion', $especialidad->descripcion) }}</textarea>
        </div>
        <button class="btn btn-warning">Actualizar</button>
        <a href="{{ route('especialidades.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
