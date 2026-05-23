@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Editar Cita</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('citas.update', $cita) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="doctor_id" value="{{ $cita->doctor_id }}">
        <input type="hidden" name="paciente_id" value="{{ $cita->paciente_id }}">

        <div class="mb-3">
            <label class="form-label">Doctor</label>
            <input type="text" class="form-control" value="{{ $cita->doctor->user->name }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label">Paciente</label>
            <input type="text" class="form-control" value="{{ $cita->paciente->user->name }}" disabled>
        </div>

        @if (auth()->user()->isDoctor())
            <input type="hidden" name="fecha" value="{{ $cita->fecha?->format('Y-m-d') }}">
            <input type="hidden" name="hora" value="{{ \Illuminate\Support\Str::of($cita->hora)->limit(5, '') }}">
            <input type="hidden" name="motivo" value="{{ $cita->motivo }}">
            <p><strong>Fecha:</strong> {{ $cita->fecha?->format('d/m/Y') }}</p>
            <p><strong>Hora:</strong> {{ \Illuminate\Support\Str::of($cita->hora)->limit(5, '') }}</p>
            <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
        @else
            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha"
                       value="{{ old('fecha', $cita->fecha?->format('Y-m-d')) }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Hora</label>
                <input type="time" name="hora"
                       value="{{ old('hora', \Illuminate\Support\Str::of($cita->hora)->limit(5, '')) }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Motivo</label>
                <textarea name="motivo" class="form-control" required>{{ old('motivo', $cita->motivo) }}</textarea>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label">Estado</label>
            @if (auth()->user()->isPaciente())
                <select name="estado" class="form-select" required>
                    <option value="confirmada" @selected(old('estado', $cita->estado) === 'confirmada')>Confirmada</option>
                    <option value="cancelada" @selected(old('estado', $cita->estado) === 'cancelada')>Cancelada</option>
                </select>
                <small class="text-muted">Como paciente solo puedes marcar la cita como confirmada o cancelada.</small>
            @else
                <select name="estado" class="form-select" required>
                    @foreach (['pendiente', 'confirmada', 'cancelada', 'completada'] as $estado)
                        <option value="{{ $estado }}" @selected(old('estado', $cita->estado) === $estado)>
                            {{ ucfirst($estado) }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="{{ route('citas.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
