@extends('layouts.main')

@section('content')

<div class="card p-4">
    <h2 class="mb-4">Registrar Doctor</h2>

    <div class="alert alert-info">
        Un <strong>doctor</strong> necesita una cuenta de usuario y datos profesionales (especialidad, horario, etc.).
        Puedes <strong>crear un usuario nuevo</strong> o vincular uno que ya exista con rol doctor pero sin perfil médico.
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

    <form action="{{ route('doctores.store') }}" method="POST" id="form-doctor">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-bold">¿Cómo desea registrar al doctor?</label>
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
                    Usar usuario existente sin perfil de doctor
                </label>
            </div>
            @if($usuarios->isEmpty())
                <small class="text-muted">No hay usuarios doctor disponibles para vincular; use la opción de usuario nuevo.</small>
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

        <h5 class="h6 mb-3">Perfil profesional</h5>

        <div class="mb-3">
            <label class="form-label">Especialidad</label>
            <select name="especialidad_id" class="form-select" required>
                <option value="">Seleccione</option>
                @foreach($especialidades as $especialidad)
                    <option value="{{ $especialidad->id }}" @selected(old('especialidad_id') == $especialidad->id)>
                        {{ $especialidad->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Horario</label>
            <input type="text" name="horario" class="form-control" value="{{ old('horario') }}" placeholder="Ej: Lunes a Viernes 8:00 - 16:00" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Servicios que ofrece</label>
            <div class="border rounded p-3 bg-white">
                @forelse($servicios as $servicio)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="servicios[]" value="{{ $servicio->id }}"
                               id="servicio_{{ $servicio->id }}"
                               @checked(in_array($servicio->id, old('servicios', [])))>
                        <label class="form-check-label" for="servicio_{{ $servicio->id }}">
                            {{ $servicio->nombre }}
                        </label>
                    </div>
                @empty
                    <p class="text-muted mb-0">No hay servicios registrados.</p>
                @endforelse
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Guardar doctor</button>
        <a href="{{ route('doctores.index') }}" class="btn btn-secondary">Volver</a>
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
