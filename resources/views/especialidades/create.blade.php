@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Nueva Especialidad</h2>

    <form action="{{ route('especialidades.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
            @error('nombre')<small class="text-danger">{{ $message }}</small>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
        </div>
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('especialidades.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
