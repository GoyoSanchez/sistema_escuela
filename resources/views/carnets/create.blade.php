<x-header />
<x-dashboard>
    <x-slot name="seccion">carnetizacion</x-slot>
    <x-slot name="vistaActiva">carnets.create</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Generar Carnet</x-slot>
    <x-slot name="modulo">Carnetización / Generar Carnet</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        {{-- ========================================================== --}}
        {{-- FORMULARIO DE BÚSQUEDA POR CÉDULA                            --}}
        {{-- ========================================================== --}}
        <form action="{{ route('carnets.buscar') }}" method="POST" class="mb-4">
            @csrf
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="form-group">
                        <label for="cedula">Cédula (ej: V-12345678)</label>
                        <div class="d-flex">
                            <input type="text"
                                   name="cedula"
                                   id="cedula"
                                   class="form-control"
                                   placeholder="V-12345678"
                                   maxlength="12"
                                   value="{{ old('cedula') }}"
                                   required>
                            <button type="submit" class="boton ms-2" style="min-width: 120px;">Buscar</button>
                        </div>
                        <small class="text-muted">Formato: Letra V o E + guión + 7 u 8 dígitos. Puede escribir solo los números.</small>
                    </div>
                </div>
            </div>
        </form>

        {{-- ========================================================== --}}
        {{-- MENSAJES DE ERROR (si los hay)                             --}}
        {{-- ========================================================== --}}
        @if (session('error'))
            <div class="alert alert-danger mt-3">
                {{ session('error') }}
            </div>
        @endif
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script>
            // ==========================================================
            // VALIDACIÓN DE CÉDULA EN TIEMPO REAL
            // ==========================================================
            const inputCedula = document.getElementById('cedula');
            inputCedula.addEventListener('input', function(e) {
                let valor = this.value.toUpperCase();
                // Solo permitir V, E, números y guión
                valor = valor.replace(/[^VE0-9-]/g, '');
                // Si el primer carácter no es V o E, forzar V
                if (valor.length > 0 && !/^[VE]/.test(valor)) {
                    valor = 'V' + valor.substring(1);
                }
                // Insertar guión después del primer carácter
                if (valor.length > 1 && valor[1] !== '-') {
                    valor = valor[0] + '-' + valor.substring(1);
                }
                // Limitar los números después del guión a 8 dígitos
                const partes = valor.split('-');
                if (partes.length > 1) {
                    partes[1] = partes[1].replace(/[^0-9]/g, '').slice(0, 8);
                    valor = partes[0] + '-' + partes[1];
                }
                // Evitar múltiples guiones
                const guiones = (valor.match(/-/g) || []).length;
                if (guiones > 1) {
                    valor = valor.substring(0, valor.lastIndexOf('-'));
                }
                this.value = valor;
            });
        </script>
    </x-slot>
</x-footer>