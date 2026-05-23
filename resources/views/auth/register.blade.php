@extends('layouts.app')

@section('content')

<h2>Registrarse</h2>

@if ($errors->any())
    <div style="color: red; text-align: left; font-size: 14px;">
        <ul style="padding-left: 18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <input type="text" name="name" placeholder="Nombre completo" value="{{ old('name') }}" required>
    <input type="email" name="email" placeholder="Correo" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>

    <select name="role" id="role" required style="width:100%;padding:10px;margin:10px 0;border-radius:8px;border:1px solid #ccc;">
        <option value="">Seleccione su rol</option>
        <option value="paciente" @selected(old('role') === 'paciente')>Paciente</option>
        <option value="doctor" @selected(old('role') === 'doctor')>Doctor</option>
    </select>

    <input type="text" name="telefono" placeholder="Teléfono" value="{{ old('telefono') }}" required>

    <div id="campos-paciente" style="display:none;">
        <input type="text" name="direccion" placeholder="Dirección" value="{{ old('direccion') }}">
        <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}">
    </div>

    <div id="campos-doctor" style="display:none;">
        <select name="especialidad_id" style="width:100%;padding:10px;margin:10px 0;border-radius:8px;border:1px solid #ccc;">
            <option value="">Especialidad</option>
            @foreach ($especialidades as $especialidad)
                <option value="{{ $especialidad->id }}" @selected(old('especialidad_id') == $especialidad->id)>
                    {{ $especialidad->nombre }}
                </option>
            @endforeach
        </select>
        <input type="text" name="horario" placeholder="Horario de atención" value="{{ old('horario') }}">

        <div style="text-align:left;margin-top:10px;">
            <strong>Servicios (opcional):</strong>
            @foreach ($servicios as $servicio)
                <label style="display:block;margin:5px 0;">
                    <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}"
                           @checked(in_array($servicio->id, old('servicios', [])))>
                    {{ $servicio->nombre }}
                </label>
            @endforeach
        </div>
    </div>

    <button type="submit">Registrarse</button>
</form>

<br>
<a href="{{ route('login') }}">Ya tengo cuenta</a>

<script>
    const roleSelect = document.getElementById('role');
    const camposPaciente = document.getElementById('campos-paciente');
    const camposDoctor = document.getElementById('campos-doctor');

    function actualizarCampos() {
        const rol = roleSelect.value;
        camposPaciente.style.display = rol === 'paciente' ? 'block' : 'none';
        camposDoctor.style.display = rol === 'doctor' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', actualizarCampos);
    actualizarCampos();
</script>

@endsection
