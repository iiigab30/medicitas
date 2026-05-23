@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Crear Cita</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('citas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <select name="doctor_id" class="form-select" required>
                <option value="">Seleccione</option>
                @foreach($doctores as $doctor)
                    <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                        {{ $doctor->user->name }}
                        @if($doctor->especialidad)
                            ({{ $doctor->especialidad->nombre }})
                        @endif
                    </option>
                @endforeach
            </select>
            @error('doctor_id')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <input type="hidden" name="paciente_id" value="{{ auth()->user()->paciente->id }}">

        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}" min="{{ date('Y-m-d') }}" required>
            @error('fecha')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Hora</label>
            <input type="time" name="hora" class="form-control" value="{{ old('hora') }}" required>
            @error('hora')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Motivo</label>
            <textarea name="motivo" class="form-control" required>{{ old('motivo') }}</textarea>
            @error('motivo')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('citas.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
