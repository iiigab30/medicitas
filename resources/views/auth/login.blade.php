@extends('layouts.app')

@section('content')

<h2>Iniciar Sesión</h2>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <input type="email" name="email" placeholder="Correo electrónico" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <button type="submit">Ingresar</button>
</form>

<br>

<a href="{{ route('register') }}">Registrarse</a>

@endsection