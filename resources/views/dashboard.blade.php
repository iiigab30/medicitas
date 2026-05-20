@extends('layouts.main')

@section('content')

<h1 class="fw-bold mb-4">
    Dashboard MediCitas
</h1>

<div class="row">

    <div class="col-md-4">

        <div class="card p-4 text-center">

            <h2>
                {{ $totalCitas }}
            </h2>

            <p>
                Citas Registradas
            </p>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card p-4 text-center">

            <h2>
                {{ $totalDoctores }}
            </h2>

            <p>
                Doctores
            </p>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card p-4 text-center">

            <h2>
                {{ $totalPacientes }}
            </h2>

            <p>
                Pacientes
            </p>

        </div>

    </div>

</div>

<div class="card p-4 mt-4">

    <h3>
        Bienvenido
    </h3>

    <p>
        {{ auth()->user()->name }}
    </p>

    <p>
        Rol:
        <strong>
            {{ auth()->user()->role }}
        </strong>
    </p>

</div>

@endsection