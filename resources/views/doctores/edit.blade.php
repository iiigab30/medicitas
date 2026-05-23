@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Editar Doctor — {{ $doctor->user?->name ?? 'Doctor #'.$doctor->id }}</h2>

    <form action="{{ route('doctores.update', $doctor) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Especialidad</label>
            <select name="especialidad_id" class="form-select" required>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected(old('especialidad_id', $doctor->especialidad_id) == $especialidad->id)>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $doctor->telefono) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Horario</label>
            <input type="text" name="horario" class="form-control" value="{{ old('horario', $doctor->horario) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Servicios que ofrece</label>
            <div class="border rounded p-3">
                @php $serviciosAsignados = old('servicios', $doctor->servicios->pluck('id')->toArray()); @endphp
                @foreach($servicios as $servicio)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="servicios[]" value="{{ $servicio->id }}"
                               id="servicio_{{ $servicio->id }}"
                               @checked(in_array($servicio->id, $serviciosAsignados))>
                        <label class="form-check-label" for="servicio_{{ $servicio->id }}">
                            {{ $servicio->nombre }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        <button class="btn btn-warning">Actualizar</button>
        <a href="{{ route('doctores.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
