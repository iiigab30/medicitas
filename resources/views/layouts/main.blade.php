{{--
    LAYOUT PRINCIPAL (Vista Blade)
    Plantilla base del MVC: @yield('content') recibe el contenido de cada vista hija.
    Usado por: dashboard, citas, doctores, pacientes, especialidades.
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f4f6f9;
        }

        .navbar{
            background-color:#0d6efd;
        }

        .navbar-brand,
        .nav-link,
        .navbar-text{
            color:white !important;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0px 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    @include('layouts.navbar') {{-- Menú según rol del usuario --}}

    <div class="container mt-4">
        @yield('content') {{-- Aquí se inserta cada vista del sistema --}}
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>