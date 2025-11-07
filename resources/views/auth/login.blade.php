<x-header1 />

<script>
    // Cargar el contenido de los SVG en variables JavaScript
    const eyeIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); @endphp`;
    const eyeSlashIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-slash-solid-full.svg')); @endphp`;
</script>

<body class="d-flex flex-column min-vh-100 login-body">
    <!-- Contenedor principal centrado verticalmente -->
    <div class="d-flex flex-row align-items-center justify-content-center h-100">
        <div class="d-flex w-100 justify-content-evenly">


 <!-- Zona informativa con logo incrustado -->
            <div class="d-flex flex-column justify-content-between col-md-5 login_container1">
                <!-- Logo HTML posicionado detrás del contenido -->
                <img src="{{ asset('iconos/logo_fidelia_araque.png') }}" alt="Logo Escuela Fidelia de Araque" class="bg-logo" />

                <hr class="login-linea" />
                <h1 class="login-titulo text-center">Sistema de Gestión Matricular</h1>
                <hr class="login-linea" />
            </div>

            <div class="login-container col-md-4">
                <h2 class="text-center">Acceso al sistema</h2>
                @if (session('success'))
                    <div class="alert alert-success text-center w-100">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger text-center w-100">{{ session('error') }}</div>
                @endif
                <form method="POST" id="loginForm" class="d-flex flex-column align-items-center">
                    <div class="mb-3">
                        <label class="form-label" for="cedula">Cédula</label>
                        <div class="input-group">
                            <span class="input-group-text">&#128100;</span>
                            <input type="number" class="form-control" id="cedula" placeholder="Cedula" required
                                onkeydown="caracteresCedula(event)">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">&#128274;</span>
                            <div class="input-with-icon"> 
                                <input type="password" class="form-control" id="password" placeholder="Contraseña">
                                <span class="password-toggle-icon">
                                    @php 
                                        echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                                    @endphp
                                </span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-25">Acceder</button>
                    <a href="{{ route('forgot-password') }}" class="btn btn-link mt-2">¿Olvidó su contraseña?</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer fijo en la parte inferior -->
    <x-footer class="mt-auto">
        <x-slot name="scripts">
            <script src="{{ $scripts }}"></script>
        </x-slot>
    </x-footer>
