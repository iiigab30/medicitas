@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Detalle de Cita</h2>

    <p><strong>Doctor:</strong> {{ $cita->doctor->user->name }}</p>
    <p><strong>Paciente:</strong> {{ $cita->paciente->user->name }}</p>
    <p><strong>Fecha:</strong> {{ $cita->fecha?->format('d/m/Y') }}</p>
    <p><strong>Hora:</strong> {{ \Illuminate\Support\Str::of($cita->hora)->limit(5, '') }}</p>
    <p><strong>Motivo:</strong> {{ $cita->motivo }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($cita->estado) }}</p>

    <div class="mt-4 d-flex gap-2 flex-wrap">
        <a href="{{ route('citas.index') }}" class="btn btn-secondary">Volver</a>

        @if (auth()->user()->isPaciente())
            <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning">Editar</a>

            @if ($cita->estado !== 'confirmada')
                <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="confirmada">
                    <button type="submit" class="btn btn-success">Confirmar cita</button>
                </form>
            @endif

            @if ($cita->estado !== 'cancelada')
                <form action="{{ route('citas.estado', $cita) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="cancelada">
                    <button type="submit" class="btn btn-outline-secondary">Cancelar cita</button>
                </form>
            @endif

            <form action="{{ route('citas.destroy', $cita) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"
                        onclick="return confirm('¿Eliminar esta cita?')">
                    Eliminar
                </button>
            </form>
        @elseif (auth()->user()->isDoctor())
            <a href="{{ route('citas.edit', $cita) }}" class="btn btn-warning">Editar estado</a>
        @endif
    </div>
</div>

@endsection
