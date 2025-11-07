<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Restaurar Sistema</x-slot>
    <x-slot name="modulo">Seguridad / Restaurar Sistema</x-slot>
</x-titulos>

<div id="restore-overlay" class="restore-overlay d-none">
    <div class="restore-overlay__content text-center">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Procesando...</span>
        </div>
        <p class="mt-3 text-white fw-semibold mb-0">Procesando restauración...</p>
    </div>
</div>


<div class="contenedor">
    <div class="main py-5">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" style="white-space: pre-line;">{{ session('error') }}</div>
        @endif

        <div class="card border-0">
            <div class="card-header bg-white border-0 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Respaldos disponibles</h5>
                        <p class="text-muted small mb-0">Selecciona el respaldo que deseas restaurar.</p>
                    </div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-6">
                        {{ $items->count() }}
                    </span>
                </div>
            </div>
            <div class="card-body pt-3">
                @if ($items->isNotEmpty())
                    <div class="list-group list-group-flush">
                        @foreach ($items as $it)
                            <div
                                class="list-group-item restore-item border-0 px-0 py-3 mb-3 bg-body rounded-3 shadow-sm border-start border-3 border-primary-subtle">

                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 px-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span
                                            class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle fs-6 px-3 py-2">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold">Respaldo del
                                                {{ \Carbon\Carbon::parse($it['modified_at'])->format('Y-m-d H:i') }}
                                            </div>
                                            <div class="text-muted small">Archivo: <span
                                                    class="fw-semibold">{{ $it['name'] }}</span></div>
                                            <div class="text-muted small">Tamaño aproximado: <span
                                                    class="fw-semibold">{{ $it['size'] }}</span></div>
                                        </div>
                                    </div>
                                    <form action="{{ route('seguridad.restaurar', ['archivo' => $it['name']]) }}"
                                        method="POST"
                                        class="restore-form d-flex flex-column flex-sm-row align-items-stretch align-items-md-center gap-2">
                                        @csrf
                                        <button type="submit" class="btn btn-primary px-4">Restaurar</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info mb-0">No se encontraron archivos para restaurar</div>
                @endif
            </div>
        </div>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <style>
            .restore-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(33, 37, 41, 0.85);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1055;
                pointer-events: all;
            }

            .restore-overlay.d-none {
                display: none !important;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const restoreForms = document.querySelectorAll('.restore-form');

                const overlay = document.getElementById('restore-overlay');

                const showBlockingOverlay = () => {
                    if (overlay) {
                        overlay.classList.remove('d-none');
                        document.body.style.overflow = 'hidden';
                    }
                };

                restoreForms.forEach((form) => {
                    form.addEventListener('submit', (event) => {
                        event.preventDefault();

                        Swal.fire({
                            icon: 'warning',
                            title: 'Confirmar restauración del sistema?',
                            text: 'El sistema será restaurado al estado guardado en este respaldo. Todos los cambios hechos después se perderán.',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Sí, restaurar',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Restauración en progreso',
                                    text: 'El sistema se cerrará y deberás iniciar sesión nuevamente después de la restauración.',
                                    confirmButtonText: 'Entendido',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false
                                }).then(() => {
                                    showBlockingOverlay();
                                    form.submit();
                                });
                            }
                        });
                    });
                });
            });
        </script>
    </x-slot>
</x-footer>
