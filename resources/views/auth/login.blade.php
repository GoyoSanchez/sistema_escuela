{{-- ========================================================== --}}
{{-- VISTA: auth/login.blade.php                               --}}
{{-- PROPÓSITO: Formulario de inicio de sesión                 --}}
{{-- REQUISITOS: Cédula de 7 u 8 dígitos, sin spinner, solo números --}}
{{-- MODIFICADO: Acción del formulario corregida y URL para AJAX --}}
{{-- ========================================================== --}}

<x-header1 />

<script>
    // Cargar el contenido de los SVG en variables JavaScript (para mostrar/ocultar contraseña)
    const eyeIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); @endphp`;
    const eyeSlashIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-slash-solid-full.svg')); @endphp`;

    // ==========================================================
    // VARIABLE GLOBAL PARA LA URL DE LOGIN (usada en auth.js)
    // ==========================================================
    const loginUrl = "{{ route('auth.procesar_login') }}";
</script>

<body class="d-flex flex-column min-vh-100 login-body">
    <!-- Contenedor principal centrado verticalmente -->
    <div class="d-flex flex-row align-items-center justify-content-center h-100">
        <div class="d-flex w-100 justify-content-evenly">

            <!-- Zona informativa con logo incrustado -->
            <div class="d-flex flex-column justify-content-between col-md-5 login_container1">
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
                {{-- Acción corregida: usa la ruta nombrada para procesar el login --}}
                <form method="POST" action="{{ route('auth.procesar_login') }}" id="loginForm" class="d-flex flex-column align-items-center">
                    @csrf
                    <div class="mb-3 w-100">
                        <label class="form-label" for="cedula">Cédula (7 u 8 dígitos, solo números)</label>
                        <div class="input-group">
                            <span class="input-group-text">&#128100;</span>
                            <input type="text" 
                                   class="form-control" 
                                   id="cedula" 
                                   name="cedula"
                                   placeholder="Ej: 1234567 o 12345678"
                                   maxlength="8"
                                   inputmode="numeric"
                                   pattern="\d{7,8}"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                                   required>
                        </div>
                    </div>
                    <div class="mb-3 w-100">
                        <label class="form-label" for="password">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text">&#128274;</span>
                            <div class="input-with-icon w-100"> 
                                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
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

    <x-footer class="mt-auto">
        <x-slot name="scripts">
            <script src="{{ $scripts }}"></script>
            {{-- Añadir un pequeño script para sobrescribir la URL en auth.js --}}
            <script>
                // Sobrescribir la URL de login en auth.js si es necesario
                if (typeof iniciarSesion === 'function') {
                    // Si auth.js ya está cargado, podemos redefinir la variable global
                    // O simplemente confiar en que auth.js usará la variable global loginUrl
                }
            </script>
        </x-slot>
    </x-footer>
</body>