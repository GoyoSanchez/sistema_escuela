<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Registro de Representante</x-slot>
    <x-slot name="modulo">Representantes / Registrar Representante</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main d-flex justify-content-center">

        <form action="#" method="POST" id="registroRepresentanteForm" class="d-flex">

            {{-----------------  Datos Personales  ---------------}}
            <fieldset class="d-flex flex-column mostrar" id="datosPersonalesForm">
                <legend class="titulo mx-auto">DATOS PERSONALES</legend>

                <div class="row d-flex justify-content-around">
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="nacionalidad">Nacionalidad</label>
                        <select name="nacionalidad" id="nacionalidad" class="input-control col-12 flex-fill">
                            <option value="" selected disabled>Seleccione la nacionalidad</option>

                            {{-- Mostramos las nacionalidades --}}
                            @foreach ($nacionalidades as $nacionalidad)
                                <option value="{{ $nacionalidad->id_nacionalidad }}">{{ $nacionalidad->nacionalidad }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="cedula">Cédula</label>
                        <input type="number" id="cedula" placeholder="Ingrese la cédula" autocomplete="off"
                            class="input-control col-12" onkeydown="caracteresCedula(event)">
                    </div>
                </div>

                <div class="row d-flex justify-content-around">
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="nombres">Nombres</label>
                        <input type="text" id="nombres" placeholder="Ingrese los nombres" autocomplete="off"
                            class="input-control col-12">
                    </div>
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" placeholder="Ingrese los apellidos"
                            class="input-control col-12">
                    </div>
                </div>


                <div class="row d-flex justify-content-around">
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="genero">Género</label>
                        <select name="genero" id="genero" class="input-control col-12">
                            <option value="" selected disabled>Seleccione el género</option>

                            {{-- Mostramos los generos --}}
                            @foreach ($generos as $genero)
                                <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                            @endforeach

                        </select>
                    </div>
                    <div class="grupo-formulario col-12 col-lg-6 mb-5 ">
                        <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" data-formulario="representante"
                            class="col-12 input-control">
                    </div>
                </div>

                <div class="row mb-5 d-flex justify-content-center">
                    <div class="grupo-formulario col-md-8">
                        <label for="lugar_nacimiento" class="mb-2">Lugar de Nacimiento</label>
                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="textarea-control col-12" rows="5"
                            placeholder="Ingrese el lugar de nacimiento"></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button type="button" class="boton text-center w-25" id="avanzarDatosPersonales">Avanzar</button>
                </div>

            </fieldset> {{-----------------  Fin Datos Personales  ---------------}}


            {{------------------- Datos Adicionales -------------------}}
            <fieldset class="ocultar flex-column justify-content-between" id="informacionEstudioForm">
                <legend class="titulo mx-auto">DATOS ADICIONALES</legend>

                <div class="row mb-5 d-flex justify-content-around">

                    <div class="grupo-formulario col-md-12 col-lg-5 mb-4">
                        <label for="correo">Dirección de Correo</label>
                        <input type="email" name="correo" id="correo" placeholder="Ingrese el correo" class="col-12 input-control" required>
                    </div>
                    <div class="grupo-formulario col-md-12 col-lg-5 mb-4">
                        <label for="telefono">Número de Teléfono</label>
                        <input type="text" name="telefono" id="telefono" placeholder="Ingrese el número" class="col-12 input-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="boton w-25" onclick="regresar($(this).parent())">Regresar</button>
                    <button type="submit" class="boton w-25">Registrar Representante</button>
                </div>


            </fieldset> {{------------------- Fin Datos Adicionales -------------------}}

        </form>

    </div>
</div>



<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
        <script>
            let url = "{{ route('representantes.store') }}";
        </script>
    </x-slot>
</x-footer>
