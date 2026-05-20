<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            MediCitas
        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link"
                           href="/dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('citas.index') }}">
                            Citas
                        </a>
                    </li>

                    @if(auth()->user()->role == 'admin')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="#">
                                Administrador
                            </a>
                        </li>
                        
                        <li class="nav-item">
                        <a class="nav-link"
                        href="/especialidades">

                            Especialidades

                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        href="/doctores">

                            Doctores

                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        href="/pacientes">

                            Pacientes

                        </a>
                    </li>

                    @endif

                    @if(auth()->user()->role == 'doctor')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="#">
                                Doctor
                            </a>
                        </li>

                    @endif

                    @if(auth()->user()->role == 'paciente')

                        <li class="nav-item">
                            <a class="nav-link"
                               href="#">
                                Paciente
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">
                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button class="btn btn-danger btn-sm mt-1">
                                Cerrar Sesión
                            </button>

                        </form>
                    </li>

                @endauth

            </ul>

        </div>

    </div>
</nav>