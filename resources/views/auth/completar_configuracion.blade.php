<x-header1 />

<script>
    // Cargar el contenido de los SVG en variables JavaScript
    const eyeIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); @endphp`;
    const eyeSlashIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-slash-solid-full.svg')); @endphp`;
</script>

<body class="d-flex flex-column min-vh-100 login-body" id="preguntas_seguridad">

{{-- Recuperar la cédula directamente desde la sesión --}}
@php
    $cedula = session('cedula');
@endphp

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="security-container bg-light p-4 rounded shadow">
        <h2 class="text-center mb-4" id="form-title">Selecciona tus preguntas de seguridad</h2>

        <form id="multi-step-form">
            <!-- Paso 1: Preguntas de seguridad -->
            <div id="step1">
                @foreach (range(1, 3) as $i)
                    <div class="mb-3">
                        <label for="pregunta{{ $i }}" class="form-label">Pregunta {{ $i }}:</label>
                        <select id="pregunta{{ $i }}" class="form-select select-pregunta" onclick="validarPreguntas()">
                            <option value="">Selecciona una pregunta</option>
                            @foreach ($preguntas as $pregunta)
                                <option value="{{ $pregunta->id }}">{{ $pregunta->question }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="respuesta{{ $i }}" class="form-control mt-2" placeholder="Escribe tu respuesta">
                    </div>
                @endforeach

                <button type="button" class="btn btn-primary w-100" onclick="mostrarPaso2()">Siguiente</button>
            </div>

            <!-- Paso 2: Nueva contraseña -->
            <div id="step2" class="d-none">
                <div class="mb-3">
                    <label for="newPassword" class="form-label">Nueva contraseña</label>
                    <div class="input-container">
                        <input type="password" id="newPassword" class="form-control" placeholder="Escribe tu nueva contraseña" minlength="8" maxlength="64">
                        <span class="password-toggle-icon">
                            @php 
                                echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                            @endphp
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirmar contraseña</label>
                    <div class="input-container">
                        <input type="password" id="confirmPassword" class="form-control" placeholder="Confirma tu nueva contraseña" minlength="8" maxlength="64">
                        <span class="password-toggle-icon">
                            @php 
                                echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                            @endphp
                        </span>
                    </div>
                </div>

                <button type="button" class="btn btn-primary w-100" onclick="guardarRespuestasYPassword()">Guardar</button>
            </div>
        </form>
    </div>
</div>
<!-- Footer fijo en la parte inferior -->
<x-footer class="mt-auto">
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>
