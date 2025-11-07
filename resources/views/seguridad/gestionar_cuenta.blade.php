<x-header />

<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Gestión de Cuenta</x-slot>
    <x-slot name="modulo">Seguridad / Gestionar Cuenta</x-slot>
</x-titulos>

<script>
    // Cargar el contenido de los SVG en variables JavaScript
    const eyeIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); @endphp`;
    const eyeSlashIconSvgContent = `@php echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-slash-solid-full.svg')); @endphp`;
</script>

<div class="contenedor">
    <div class="main">

        <form method="POST" action="{{ route('seguridad.validar_gestion_cuenta_ajax') }}" id="gestionarCuentaForm" class="d-flex mb-6 flex-column mostrar">
            @csrf
            <fieldset class="d-flex flex-column" id="verificarContrasena">
                <h3 class="text-center mb-5 titulo">Gestionar cuenta</h3>
                <div class="mb-3 d-flex justify-content-center align-items-center rounded overflow-hidden">
                    <div class="grupo-formulario col-md-5 mb-4">
                        <label for="currentPassword">Contraseña</label>
                        <div class="input-container">
                            <input id="currentPassword" type="password" class="input-control col-md-12" 
                                name="currentPassword" autocomplete="off" placeholder="Ingrese su contraseña">
                            <span class="password-toggle-icon">
                                @php 
                                    echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                                @endphp
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row mb-5 d-flex justify-content-center">
                    <div class="col-md-5 d-flex align-items-center justify-content-center">
                        <button type="submit" class="boton w-100" id="btnValidarContrasena">Autentificar usuario</button>
                    </div>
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
