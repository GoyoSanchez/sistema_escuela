{{-- ========================================================== --}}
{{-- VISTA: auth/forgot-password.blade.php                     --}}
{{-- PROPÓSITO: Formulario para recuperar contraseña           --}}
{{-- REQUISITOS: Cédula de 7 u 8 dígitos, sin spinner, solo números --}}
{{-- ========================================================== --}}

<x-header1 />

<script>
    // Cargar el contenido de los SVG en variables JavaScript
    const eyeIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); @endphp`;
    const eyeSlashIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-slash-solid-full.svg')); @endphp`;
</script>

<body class="d-flex flex-column min-vh-100 login-body">
    <div class="d-flex flex-row align-items-center justify-content-center h-100">
        <div class="d-flex w-100 justify-content-evenly">
            <div class="login-container col-md-4">
                <h2 class="text-center">Recuperar Contraseña</h2>
                <form method="POST" id="forgotPasswordForm" class="d-flex flex-column align-items-center" autocomplete="off">
                    @csrf
                    <div class="mb-3 w-100">
                        <label class="form-label" for="cedula">Cédula (7 u 8 dígitos, solo números)</label>
                        <div class="input-group">
                            <span class="input-group-text">&#128100;</span>
                            {{-- =============================================================== --}}
                            {{-- CAMPO CÉDULA:                                                 --}}
                            {{-- type="text"            -> evita el spinner (flechas)          --}}
                            {{-- maxlength="8"          -> limita la entrada a 8 caracteres     --}}
                            {{-- inputmode="numeric"    -> teclado numérico en móviles          --}}
                            {{-- pattern="\d{7,8}"      -> valida 7 u 8 dígitos en HTML5        --}}
                            {{-- oninput="..."          -> elimina caracteres no numéricos y    --}}
                            {{--                         mantiene solo los primeros 8 dígitos    --}}
                            {{-- =============================================================== --}}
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
                    <div id="security-questions" style="display: none;" class="w-100">
                        <!-- Las preguntas de seguridad se cargarán aquí dinámicamente -->
                    </div>
                    <div id="new-password" style="display: none;" class="w-100">
                        <div class="mb-3">
                            <label class="form-label" for="new_password">Nueva Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text">&#128274;</span>
                                <div class="input-with-icon w-100"> 
                                    <input type="password" 
                                        class="form-control" 
                                        id="new_password" 
                                        name="new_password" 
                                        placeholder="Nueva contraseña"
                                        autocomplete="new-password"
                                        required>
                                    <span class="password-toggle-icon">
                                        @php 
                                            echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                                        @endphp
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="new_password_confirmation">Confirmar Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text">&#128274;</span>
                                <div class="input-with-icon w-100"> 
                                    <input type="password" 
                                        class="form-control" 
                                        id="new_password_confirmation" 
                                        name="new_password_confirmation" 
                                        placeholder="Confirmar contraseña"
                                        autocomplete="new-password"
                                        required>
                                    <span class="password-toggle-icon">
                                        @php 
                                            echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                                        @endphp
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Continuar</button>
                    <a href="{{ route('auth.login') }}" class="btn btn-link mt-3">Volver al inicio de sesión</a>
                </form>
            </div>
        </div>
    </div>

    <x-footer class="mt-auto">
        <x-slot name="scripts">
            <script src="{{ asset('js/auth.js') }}"></script>
        </x-slot>
    </x-footer>
</body>