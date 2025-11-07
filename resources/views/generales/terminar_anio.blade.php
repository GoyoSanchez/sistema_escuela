<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Terminar Año Escolar</x-slot>
    <x-slot name="modulo">Generales / Terminar Año Escolar</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main bg-light shadow-sm">
        <div class="container">
            <form action="" method="POST" id="finalizarAnioEscolar">
                <h1 class="mb-4 titulo mx-auto fw-semibold text-center fs-4">
                    AÑO ESCOLAR {{ $anioAnterior }} - {{ $anioActual }}
                </h1>
                <p class="text-danger fw-semibold fs-5 mb-4 text-center">
                    Al finalizar el año escolar, todos los estudiantes serán marcados como inactivos. Además, se
                    guardará un registro histórico de todos los estudiantes que hayan estudiado en este año escolar. Por favor, proceda solo si está seguro de que comprende todas las implicaciones. <span class="fw-bolder">Estos cambios no se pueden deshacer.</span>
                </p>
                <div class="form-check mb-4">
                    <input type="checkbox" name="confirmar" id="confirmar" class="form-check-input"
                        onclick="activarBoton()">
                    <label for="confirmar" class="form-check-label">He leído y entiendo las consecuencias de finalizar
                        el año escolar.</label>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-danger w-50 fw-bold" id="finalizarBoton" disabled>
                        Finalizar Año Escolar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>
