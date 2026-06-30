<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Buscar Personal</x-slot>
    <x-slot name="modulo">Personal / Buscar Personal</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main d-flex align-items-center justify-content-center">
        <form action="{{ route('personal.search') }}" method="GET" class="d-flex flex-column align-items-center">
            <div class="row">
                <div class="col-md-12">
                    <label for="cedula">Cédula del personal (ej: V-12345678)</label>
                    <input type="text"
                           name="cedula"
                           id="cedula"
                           class="form-control"
                           placeholder="V-12345678"
                           maxlength="12"
                           value="{{ old('cedula') }}"
                           required>
                    <small class="text-muted">Formato: Letra V + guión + 7 u 8 dígitos. Puede escribir solo los números.</small>
                </div>
            </div>
            <div class="mt-3">
                <input type="submit" value="Buscar" class="boton">
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script>
            // Limpiar entrada: convertir a V- + números
            const inputCedula = document.getElementById('cedula');
            inputCedula.addEventListener('input', function(e) {
                let valor = this.value.toUpperCase();
                // Solo permitir letra V y números
                valor = valor.replace(/[^V0-9]/g, '');
                if (valor.length > 0 && valor[0] !== 'V') {
                    valor = 'V' + valor.substring(1);
                }
                // Si hay más de 1 carácter, insertar guión después de la V
                if (valor.length > 1 && valor[1] !== '-') {
                    valor = valor[0] + '-' + valor.substring(1);
                }
                // Limitar números después del guión a 8
                const partes = valor.split('-');
                if (partes.length > 1) {
                    partes[1] = partes[1].replace(/[^0-9]/g, '').slice(0,8);
                    valor = partes[0] + '-' + partes[1];
                }
                this.value = valor;
            });
        </script>

        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "{{ session('error') }}"
                });
            </script>
            @php
                session()->forget('error');
            @endphp
        @endif
    </x-slot>
</x-footer>