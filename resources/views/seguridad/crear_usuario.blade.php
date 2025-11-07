<x-header />

<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Crear Usuario</x-slot>
    <x-slot name="modulo">Seguridad / Crear Usuario</x-slot>
</x-titulos>


<div class="contenedor">
    <div class="main">
        <form action="#" method="POST" id="registroUsuarioForm" class="d-flex flex-column mostrar">

            <h3 class="text-center mb-5 titulo">DATOS DEL USUARIO</h3>

            <div class="row mb-5 d-flex justify-content-around">
                <div class="grupo-formulario col-md-5">
                    <label for="cedula">Cédula</label>
                    <input type="number" id="cedula" placeholder="Ingrese la cédula" autocomplete="off"
                        class="input-control col-md-12" onkeydown="caracteresCedula(event)">
                </div>
                <div class="grupo-formulario col-md-5">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" placeholder="Ingrese el nombre" autocomplete="off"
                        class="input-control col-md-12">
                </div>
            </div>

            <div class="mb-5 mt-2">
                <div class="grupo-formulario col-md-6 mx-auto">
                    <label for="tipo_usuario">Tipo de Usuario</label>
                    <select id="tipo_usuario" class="input-control col-md-12">
                        <option value="" disabled selected>Seleccione el tipo de usuario</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}">{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
            <div class="d-flex justify-content-center">
                <button type="submit" class="boton mx-auto text-center w-35">Crear Usuario</button>
            </div>

        </form>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>
