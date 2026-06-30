<x-header />

<x-dashboard>
    <x-slot name="seccion"></x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Inicio</x-slot>
    <x-slot name="modulo"></x-slot>
</x-titulos>

{{-- ========================================================== --}}
{{-- MISMA ESTRUCTURA QUE LAS OTRAS VISTAS (contenedor + main) --}}
{{-- ========================================================== --}}
<div class="contenedor">
    <div class="main">

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/estudiantes.svg') }}" alt="Icono sección estudiantes">
                        Estudiantes
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">
                            <a href="{{ asset('pdf/manual_usuario.pdf#page=2&zoom=100,306,350') }}" target="_blank">Manual de Gestión de Estudiantes</a>
                        </p>
                        <p>- Gestiona los datos de cada Estudiante. Con las opciones disponibles podrás registrar, visualizar y editar la información requerida</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/representantes.svg') }}" alt="Icono seccion representantes">
                        Representantes
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">
                            <a href="{{ asset('pdf/manual_usuario.pdf#page=9') }}" target="_blank">Manual de Gestión de Representantes</a>
                        </p>
                        <p>- Gestiona los datos de cada Representante. Con las opciones disponibles podrás registrar, visualizar y editar la información requerida</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/reporte.png') }}" alt="Icono sección estudiantes" width="30px">
                        Reportes
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">
                            <a href="{{ asset('pdf/manual_usuario.pdf#page=16') }}" target="_blank">Manual de Generación de Reportes</a>
                        </p>
                        <p>- Permite generar reportes de estudiantes y representantes, incorporando filtros avanzados que optimizan la búsqueda y el análisis de datos académicos y administrativos.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/opciones_generales.svg') }}" alt="Icono seccion representantes">
                        Opciones Generales
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">
                            <a href="{{ asset('pdf/manual_usuario.pdf#page=20') }}" target="_blank">Manual de Opciones Generales</a>
                        </p>
                        <p>- Este módulo agrupa herramientas administrativas esenciales para gestionar de manera eficiente el ciclo escolar y las asignaciones relacionadas</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/carnet.svg') }}" alt="Icono carnetización" width="30px">
                        Carnetización
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">Próximamente</p>
                        <p>- Permite generar carnets para estudiantes y personal, con fotografía, código QR y descarga en PDF.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary-color text-white fw-semibold">
                        <img src="{{ asset('iconos/seguridad.svg') }}" alt="Icono seguridad" width="30px">
                        Seguridad
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-2">
                            <a href="{{ asset('pdf/manual_usuario.pdf#page=23') }}" target="_blank">Manual de Opciones de Seguridad</a>
                        </p>
                        <p>- Permite gestionar las cuentas de usuario y controlar los accesos al sistema. Incluye opciones para crear, editar y buscar usuarios, además de herramientas para restaurar el sistema y auditar el historial de actividad.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Si hay una alerta en la sesión --}}
@if (session('alert'))
    <div id="alert-data" data-alert='@json(session("alert"))'></div>
@endif

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>