@extends('layouts.main')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h1 class="fw-bold">Mis Citas Médicas</h1>

    @if (auth()->user()->paciente)
        <a href="{{ route('citas.create') }}" class="btn btn-primary">Nueva Cita</a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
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
            @forelse($citas as $cita)
                <tr>
                    <td>{{ $cita->id }}</td>
                    <td>{{ $cita->doctor?->user?->name ?? 'No asignado' }}</td>
                    <td>{{ $cita->paciente?->user?->name ?? 'No asignado' }}</td>
                    <td>{{ $cita->fecha?->format('d/m/Y') }}</td>
                    <td>{{ \Illuminate\Support\Str::of($cita->hora)->limit(5, '') }}</td>
                    <td>
                        @php
                            $badge = match($cita->estado) {
                                'confirmada' => 'bg-success',
                                'cancelada' => 'bg-danger',
                                'completada' => 'bg-secondary',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ ucfirst($cita->estado) }}</span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('citas.show', $cita) }}" class="btn btn-info btn-sm">Ver</a>

                        @if (auth()->user()->isPaciente())
                            <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning btn-sm">Editar</a>

                            @if ($cita->estado !== 'confirmada')
                                <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="confirmada">
                                    <button type="submit" class="btn btn-success btn-sm"
                                            onclick="return confirm('¿Confirmar esta cita?')">
                                        Confirmar
                                    </button>
                                </form>
                            @endif

                            @if ($cita->estado !== 'cancelada')
                                <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="cancelada">
                                    <button type="submit" class="btn btn-secondary btn-sm"
                                            onclick="return confirm('¿Cancelar esta cita?')">
                                        Cancelar
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('citas.destroy', $cita) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar esta cita?')">
                                    Eliminar
                                </button>
                            </form>
                        @elseif (auth()->user()->isDoctor())
                            <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning btn-sm">Editar</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No tienes citas registradas.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
