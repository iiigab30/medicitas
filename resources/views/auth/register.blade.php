@extends('layouts.app')

@section('content')

<h2>Registrarse</h2>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <input type="text" name="name" placeholder="Nombre" required>
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>

    <button type="submit">Registrarse</button>
</form>

<br>

<a href="{{ route('login') }}">Ya tengo cuenta</a>

@endsection