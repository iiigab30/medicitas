@extends('layouts.main')

@section('content')

<div class="card p-4">

    <h2 class="mb-4">
        Crear Cita
    </h2>

    <form action="{{ route('citas.store') }}"
          method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Doctor
            </label>

            <select name="doctor_id"
                    class="form-select">

                <option value="">
                    Seleccione
                </option>

                @foreach($doctores as $doctor)

                    <option value="{{ $doctor->id }}">
                        {{ $doctor->nombre }}
                    </option>

                @endforeach

            </select>

            @error('doctor_id')

                <small class="text-danger">
                    {{ $message }}
                </small>

            @enderror

        </div>

        <div class="mb-3">

            <label class="form-label">
                Paciente
            </label>

            <select name="paciente_id"
                    class="form-select">

                <option value="">
                    Seleccione
                </option>

                @foreach($pacientes as $paciente)

                    <option value="{{ $paciente->id }}">
                        {{ $paciente->nombre }}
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
                   class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Hora
            </label>

            <input type="time"
                   name="hora"
                   class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Motivo
            </label>

            <textarea name="motivo"
                      class="form-control"></textarea>

        </div>

        <button class="btn btn-primary">
            Guardar
        </button>

        <a href="{{ route('citas.index') }}"
           class="btn btn-secondary">

            Volver

        </a>

    </form>

</div>

@endsection