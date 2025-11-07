<x-header />
<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Restaurar Sistema</x-slot>
    <x-slot name="modulo">Seguridad / Restaurar Sistema</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main bg-light shadow-sm">
        <div class="container">
            <form action="{{ route('seguridad.restaurar_sistema.confirmacion') }}" method="POST" id="formRestaurarSistema">
                @csrf
                <h1 class="mb-4 titulo mx-auto fw-semibold text-center fs-4">
                    Restaurar configuración del sistema
                </h1>
                <p class="text-danger fw-semibold fs-5 mb-4 text-center">
                    Al restaurar el sistema se revertirán ajustes recientes y se aplicarán nuevamente los valores
                    predeterminados. Asegúrese de contar con los respaldos necesarios antes de continuar.
                    <span class="fw-bolder">Estos cambios no se pueden deshacer.</span>
                </p>
                <div class="form-check mb-4">
                    <input type="checkbox" name="confirmar" id="confirmar" class="form-check-input"
                        onclick="habilitarBotonContinuar()">
                    <label for="confirmar" class="form-check-label">He leído y entiendo las consecuencias.</label>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-danger w-50 fw-bold" id="continuarBoton" disabled>
                        Continuar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script>
            function habilitarBotonContinuar() {
                const checkbox = document.getElementById('confirmar');
                const button = document.getElementById('continuarBoton');
                if (checkbox && button) {
                    button.disabled = !checkbox.checked;
                }
            }
        </script>
    </x-slot>
</x-footer>
