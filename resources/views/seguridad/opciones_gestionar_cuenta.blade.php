<x-header />

<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Gestión de Cuenta</x-slot>
    <x-slot name="modulo">Seguridad / Gestionar Cuenta</x-slot>
</x-titulos>


<div class="contenedor">
    <div class="main">

        <form class="d-flex mb-6 flex-column">
            @csrf
                <fieldset class="flex-column justify-content-between">
                    <h3 class="text-center mb-5 titulo">Opciones de Gestión</h3>
                    <div class="mb-5 d-flex justify-content-around">
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="{{ route('seguridad.cambiar_contrasena_vista') }}" class="btn-opcion">
                                <span class="icono">
                                    @php 
                                        echo file_get_contents(public_path('iconos/Modulo_Seguridad/lock-solid-full.svg')); 
                                    @endphp
                                </span>
                                <span>Cambiar contraseña</span>
                            </a>
                            <a href="{{ route('seguridad.cambiar_preguntas_vista') }}" class="btn-opcion">
                            <span class="icono">
                                @php 
                                    echo file_get_contents(public_path('iconos/Modulo_Seguridad/question-solid-full.svg')); 
                                @endphp
                            </span>
                            <span>Cambiar preguntas de seguridad</span>
                            </a>
                        </div>
                    </div>
                    <div class="row mb-5 d-flex justify-content-center">
                        <a href="{{ route('seguridad.gestionar_cuenta') }}" class="btn btn-secondary w-75">Regresar</a>
                    </div>
                </fieldset>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>