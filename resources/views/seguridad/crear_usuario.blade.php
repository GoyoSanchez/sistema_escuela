{{-- ==================================================================== --}}
{{-- VISTA: seguridad/crear_usuario.blade.php                             --}}
{{-- PROPÓSITO: Formulario para crear un nuevo usuario                    --}}
{{-- REQUISITOS: Cédula de 7 u 8 dígitos, solo números, sin spinner       --}}
{{-- ==================================================================== --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Crear Usuario</x-slot>
    <x-slot name="modulo">Seguridad / Crear Usuario</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        {{-- Formulario de creación (se envía vía AJAX, pero necesita los campos con name) --}}
        <form action="#" method="POST" id="registroUsuarioForm" class="d-flex flex-column mostrar">
            @csrf  {{-- Token CSRF obligatorio --}}

            <h3 class="text-center mb-5 titulo">DATOS DEL USUARIO</h3>

            <div class="row mb-5 d-flex justify-content-around">
                <div class="grupo-formulario col-md-5">
                    <label for="cedula">Cédula (7 u 8 dígitos, solo números)</label>
                    {{-- =============================================================== --}}
                    {{-- CAMPO CÉDULA: type="text" evita spinner, maxlength="8" controla longitud --}}
                    {{-- oninput limpia no numéricos y limita a 8 caracteres              --}}
                    {{-- pattern="\d{7,8}" valida 7 u 8 dígitos en el navegador           --}}
                    {{-- inputmode="numeric" muestra teclado numérico en móviles          --}}
                    {{-- =============================================================== --}}
                    <input type="text" 
                           name="cedula" 
                           id="cedula" 
                           class="input-control col-md-12" 
                           placeholder="Ingrese la cédula (ej: 1234567 o 12345678)"
                           maxlength="8"
                           inputmode="numeric"
                           pattern="\d{7,8}"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                           required>
                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                </div>
                <div class="grupo-formulario col-md-5">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" name="nombreCompleto" id="nombre" class="input-control col-md-12" 
                           placeholder="Ingrese el nombre completo" required>
                </div>
            </div>

            <div class="mb-5 mt-2">
                <div class="grupo-formulario col-md-6 mx-auto">
                    <label for="tipo_usuario">Tipo de Usuario</label>
                    <select name="id_rol" id="tipo_usuario" class="input-control col-md-12" required>
                        <option value="" disabled selected>Seleccione el tipo de usuario</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}">{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="boton mx-auto text-center w-35">Crear Usuario</button>
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>