<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MediCitas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background: linear-gradient(
                135deg,
                #0d6efd,
                #0b5ed7
            );

            height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            color:white;
        }

        .card-custom{

            background:white;

            color:black;

            border-radius:20px;

            padding:50px;

            text-align:center;

            box-shadow:0px 5px 20px rgba(0,0,0,0.2);
        }

        .titulo{
            font-size:50px;
            font-weight:bold;
        }

    </style>

</head>

<body>

    <div class="card-custom">

        <h1 class="titulo">
            🏥 MediCitas
        </h1>

        <p class="mt-3">
            Sistema de Reservación de Citas Médicas
        </p>

        <div class="mt-4">

            <a href="{{ route('login') }}"
               class="btn btn-primary btn-lg">

                Iniciar Sesión

            </a>

            <a href="{{ route('register') }}"
               class="btn btn-success btn-lg">

                Registrarse

            </a>

        </div>

    </div>

</body>
</html>