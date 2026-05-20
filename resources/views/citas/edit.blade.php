@extends('layouts.main')

@section('content')

<div class="card p-4">

    <h2 class="mb-4">
        Editar Cita
    </h2>

    <form action="{{ route('citas.update', $cita) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">
                Doctor
            </label>

            <select name="doctor_id"
                    class="form-select">

                @foreach($doctores as $doctor)

                    <option value="{{ $doctor->id }}"
                        {{ $doctor->id == $cita->doctor_id ? 'selected' : '' }}>

                        {{ $doctor->user->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Paciente
            </label>

            <select name="paciente_id"
                    class="form-select">

                @foreach($pacientes as $paciente)

                    <option value="{{ $paciente->id }}"
                        {{ $paciente->id == $cita->paciente_id ? 'selected' : '' }}>

                        {{ $paciente->user->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Fecha
            </label>

            <input type="date"
                   name="fecha"
                   value="{{ $cita->fecha }}"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Hora
            </label>

            <input type="time"
                   name="hora"
                   value="{{ $cita->hora }}"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Motivo
            </label>

            <textarea name="motivo"
                      class="form-control">{{ $cita->motivo }}</textarea>

        </div>

        <button class="btn btn-warning">
            Actualizar
        </button>

    </form>

</div>

@endsection