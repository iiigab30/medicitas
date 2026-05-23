@extends('layouts.main')

@section('content')

<div class="card p-4 mb-4 border-0" style="background: linear-gradient(135deg, #0d6efd, #0b5ed7); color: white;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h1 class="fw-bold mb-2 h3">¡Bienvenido, {{ auth()->user()->name }}!</h1>
            <p class="mb-1 opacity-75">Panel de control MediCitas</p>
            <p class="mb-0">
                <span class="badge bg-light text-primary">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </p>
        </div>
        <div class="text-md-end opacity-90">
            <p class="mb-1"><strong>Correo:</strong> {{ auth()->user()->email }}</p>
            <p class="mb-0"><strong>Sesión iniciada como:</strong> {{ auth()->user()->name }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card p-4 text-center h-100">
            <h2 class="text-primary mb-0">{{ $totalCitas }}</h2>
            <p class="text-muted mb-0 mt-2">Mis citas registradas</p>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card p-4 text-center h-100">
            <h2 class="text-primary mb-0">{{ $totalDoctores }}</h2>
            <p class="text-muted mb-0 mt-2">Doctores en el sistema</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 text-center h-100">
            <h2 class="text-primary mb-0">{{ $totalPacientes }}</h2>
            <p class="text-muted mb-0 mt-2">Pacientes en el sistema</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card p-4 h-100">
            <h3 class="h5 mb-3">Mis citas por estado</h3>
            <ul class="list-group list-group-flush">
                @forelse($citasPorEstado as $fila)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ ucfirst($fila->estado) }}</span>
                        <strong>{{ $fila->total }}</strong>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Sin datos</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h3 class="h5 mb-3">Mis últimas citas</h3>
            <ul class="list-group list-group-flush">
                @forelse($ultimasCitas as $cita)
                    <li class="list-group-item">
                        <strong>{{ $cita->paciente_nombre }}</strong> con {{ $cita->doctor_nombre }}<br>
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                            {{ \Illuminate\Support\Str::of($cita->hora)->limit(5, '') }}
                            — {{ ucfirst($cita->estado) }}
                        </small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Sin citas registradas</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

@endsection
