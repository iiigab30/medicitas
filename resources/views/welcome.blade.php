@extends('layouts.app')

@section('content')

<h1>MediCitas</h1>
<p>Sistema de Reservación de Citas Médicas</p>

<a href="{{ route('login') }}">
    <button>Iniciar Sesión</button>
</a>

<a href="{{ route('register') }}">
    <button style="background:green;">Registrarse</button>
</a>

@endsection