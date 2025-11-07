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

        <form action="{{ route('cuenta.cambiar_contrasena') }}" method="POST" id="cambiarContrasena" class="d-flex mb-6 flex-column mostrar">
            @csrf
            <h3 class="text-center mb-5 titulo">CAMBIAR DE CONTRASEÑA</h3>

            <div class="row mb-5 d-flex justify-content-around">
                <div class="grupo-formulario col-md-5 mb-4">
                    <label for="currentPassword">Actual contraseña</label>
                    <div class="input-container">
                        <input type="password" id="currentPassword" name="currentPassword" autocomplete="off"
                            class="input-control col-md-12" placeholder="Ingrese contraseña actual">
                        <span class="password-toggle-icon">
                            @php 
                                echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                            @endphp
                        </span>
                    </div>
                </div>
                <div class="grupo-formulario col-md-5 mb-4">
                    <label for="newPassword">Nueva contraseña</label>
                    <div class="input-container">
                        <input type="password" id="newPassword" name="newPassword" autocomplete="off"
                            class="input-control col-md-12" placeholder="Ingrese nueva contraseña">
                        <span class="password-toggle-icon">
                            @php 
                                echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                            @endphp
                        </span>
                    </div>
                </div>
                <div class="grupo-formulario col-md-5">
                    <label for="confirmPassword">Confirmar nueva contraseña</label>
                    <div class="input-container">
                        <input type="password" id="confirmPassword" name="newPassword_confirmation" autocomplete="off"
                            class="input-control col-md-12" placeholder="Ingrese nueva contraseña">
                        <span class="password-toggle-icon">
                            @php 
                                echo file_get_contents(public_path('iconos/Modulo_Seguridad/eye-solid-full.svg')); 
                            @endphp
                        </span>
                    </div>
                </div>
            </div>
            <div class="row mb-5 d-flex justify-content-center">
                <div class="col-md-8 d-flex align-items-center justify-content-center gap-5">
                    <a href="{{ route('seguridad.gestionar_cuenta') }}" class="btn btn-secondary w-75">Regresar</a>
                    <button type="submit" class="btn btn-primary w-100" id="btnCambiarContrasena">Cambiar Contraseña</button>
                </div>
            </div>
        </form>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>