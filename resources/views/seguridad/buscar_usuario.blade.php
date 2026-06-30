{{-- ==================================================================== --}}
{{-- VISTA: seguridad/buscar_usuario.blade.php                           --}}
{{-- PROPÓSITO: Buscar un usuario por su cédula                          --}}
{{-- REQUISITOS: Cédula de 7 u 8 dígitos, solo números, sin spinner      --}}
{{-- ==================================================================== --}}

<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Buscar Usuario</x-slot>
    <x-slot name="modulo">Seguridad / Buscar Usuario</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main d-flex align-items-center justify-content-center">
        {{-- Formulario de búsqueda (método GET, no necesita @csrf pero no afecta) --}}
        <form action="{{ route('seguridad.search') }}" class="d-flex" method="GET">
            @csrf
            <div class="p-3 d-flex align-items-center">
                <label for="cedula" class="fs-5 form-label">Ingrese la cédula del usuario (7 u 8 dígitos)</label>
            </div>

            <div class="p-3 d-flex align-items-center">
                {{-- =============================================================== --}}
                {{-- CAMPO CÉDULA: type="text" evita spinner, maxlength="8" controla longitud --}}
                {{-- oninput limpia no numéricos y limita a 8 caracteres              --}}
                {{-- pattern="\d{7,8}" valida 7 u 8 dígitos en el navegador           --}}
                {{-- inputmode="numeric" muestra teclado numérico en móviles          --}}
                {{-- =============================================================== --}}
                <input type="text" 
                       name="cedula" 
                       id="cedula" 
                       class="form-control" 
                       maxlength="8"
                       inputmode="numeric"
                       pattern="\d{7,8}"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                       value="{{ old('cedula', $cedula ?? '') }}"
                       required>
                <small class="text-muted ms-2">Ejemplo: 1234567 o 12345678</small>
            </div>

            <input type="submit" value="Buscar" class="m-3 boton">
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        @if (session('error'))
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "{{ session('error') }}"
                });
            </script>
            @php
                session()->forget('error');
            @endphp
        @endif

        @if (!empty($cedula ?? null))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const cedulaInput = document.getElementById('cedula');
                    if (cedulaInput) {
                        cedulaInput.focus();
                        const currentValue = cedulaInput.value;
                        cedulaInput.value = "";
                        cedulaInput.value = currentValue;
                    }
                });
            </script>
        @endif
    </x-slot>
</x-footer>