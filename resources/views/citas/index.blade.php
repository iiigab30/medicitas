@extends('layouts.main')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h1 class="fw-bold">
        Citas Médicas
    </h1>

    <a href="{{ route('citas.create') }}"
       class="btn btn-primary">

        Nueva Cita
    </a>

</div>

@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif

<div class="card p-4">

    <table class="table table-hover">

        <thead class="table-primary">

            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Paciente</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            @foreach($citas as $cita)

                <tr>

                    <td>
                        {{ $cita->id }}
                    </td>

                    <td>
                        {{ $cita->doctor->nombre ?? 'No asignado' }}
                    </td>

                    <td>
                        {{ $cita->paciente->nombre ?? 'No asignado' }}
                    </td>

                    <td>
                        {{ $cita->fecha }}
                    </td>

                    <td>
                        {{ $cita->hora }}
                    </td>

                    <td>

                        <span class="badge bg-success">
                            {{ $cita->estado }}
                        </span>

                    </td>

                    <td>

                        <a href="{{ route('citas.show', $cita) }}"
                           class="btn btn-info btn-sm">

                            Ver
                        </a>

                        <a href="{{ route('citas.edit', $cita) }}"
                           class="btn btn-warning btn-sm">

                            Editar
                        </a>

                        <form action="{{ route('citas.destroy', $cita) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Eliminar cita?')">

                                Eliminar

                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection