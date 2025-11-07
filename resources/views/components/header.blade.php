<x-header1 />
<body class="sb-nav-fixed">

    <!-- Header -->
    <nav class="sb-topnav navbar navbar-expand pt-0">

        {{-- Colocar inicio --}}
        <a class="navbar-brand d-flex align-items-center px-2" href="{{route('home')}}">
            <img src="{{asset('iconos/logo_fidelia_araque.png')}}" class="me-2 logo" alt="Logo de la escuela" height="100%">
            <span class="fs-6 fw-semibold">Escuela Fidelia <br> Araque de Peña</span>
          </a>

        <div class="encabezado d-flex justify-content-between flex-grow-1">

            <!-- Ocultar DashBoard-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0 d-inline" id="sidebarToggle" href="#!">
                <!-- Icono color #E0E0E0 -->
                <img src="{{asset('iconos/barras.svg')}}" alt="Ocultar Navegación" >
            </button>

            <!-- Opciones de usuario-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <!-- Icono color #E0E0E0 -->
                        <img src="{{ asset('iconos/opciones.svg') }}" alt="usuario icono" id="iconouser">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Opciones</a></li>

                        <li><hr class="dropdown-divider" /></li>

                        {{-- Cerrar sesión --}}
                        <li>
                            <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="#" onclick="document.getElementById('logout-form').submit();">Cerrar Sesión</a>
                        </li>

                    </ul>
                </li>
            </ul>

        </div>

    </nav> <!-- Fin de Header -->