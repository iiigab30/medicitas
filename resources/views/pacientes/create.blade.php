@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Registrar Paciente</h2>

    <div class="alert alert-info">
        Un <strong>paciente</strong> necesita una cuenta de usuario y datos personales (teléfono, dirección, etc.).
        Puedes <strong>crear un usuario nuevo</strong> o vincular uno que ya exista con rol paciente pero sin ficha de paciente.
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pacientes.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-bold">¿Cómo desea registrar al paciente?</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="modo" id="modo_nuevo" value="nuevo"
                       @checked(old('modo', $modoPorDefecto) === 'nuevo')>
                <label class="form-check-label" for="modo_nuevo">
                    Crear usuario nuevo (nombre, correo y contraseña)
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="modo" id="modo_existente" value="existente"
                       @checked(old('modo', $modoPorDefecto) === 'existente')
                       @disabled($usuarios->isEmpty())>
                <label class="form-check-label" for="modo_existente">
                    Usar usuario existente sin ficha de paciente
                </label>
            </div>
            @if($usuarios->isEmpty())
                <small class="text-muted">No hay usuarios paciente disponibles para vincular; use la opción de usuario nuevo.</small>
            @endif
        </div>

        <div id="campos-usuario-nuevo" class="border rounded p-3 mb-3 bg-light">
            <h5 class="h6 mb-3">Datos del usuario</h5>
            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-0">
                <label class="form-label">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div id="campos-usuario-existente" class="border rounded p-3 mb-3 bg-light">
            <h5 class="h6 mb-3">Usuario existente</h5>
            <div class="mb-0">
                <label class="form-label">Seleccionar usuario</label>
                <select name="user_id" class="form-select">
                    <option value="">Seleccione</option>
                    @foreach($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" @selected(old('user_id') == $usuario->id)>
                            {{ $usuario->name }} ({{ $usuario->email }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr>

        <h5 class="h6 mb-3">Datos del paciente</h5>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="{{ old('fecha_nacimiento') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar paciente</button>
        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

<script>
    const modoNuevo = document.getElementById('modo_nuevo');
    const modoExistente = document.getElementById('modo_existente');
    const camposNuevo = document.getElementById('campos-usuario-nuevo');
    const camposExistente = document.getElementById('campos-usuario-existente');

    function actualizarModo() {
        const esNuevo = modoNuevo.checked;
        camposNuevo.style.display = esNuevo ? 'block' : 'none';
        camposExistente.style.display = esNuevo ? 'none' : 'block';
    }

    modoNuevo.addEventListener('change', actualizarModo);
    modoExistente.addEventListener('change', actualizarModo);
    actualizarModo();
</script>

@endsection
