<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Registro de Estudiante</x-slot>
    <x-slot name="modulo">Estudiantes / Registrar Estudiante</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main d-flex justify-content-center">

        <form action="#" method="POST" id="registroEstudianteForm" class="d-flex">

            {{-----------------  Datos Personales  ---------------}}
            <fieldset class="d-flex flex-column mostrar" id="datosPersonalesForm">
                <legend class="titulo mx-auto">DATOS PERSONALES</legend>

                <div class="row mb-5 d-flex justify-content-around">
                    <div class="grupo-formulario col-md-5">
                        <label for="nacionalidad">Nacionalidad</label>
                        <select name="nacionalidad" id="nacionalidad" class="input-control col-md-12 flex-fill">
                            <option value="" selected disabled>Seleccione la nacionalidad</option>

                            {{-- Mostramos las nacionalidades --}}
                            @foreach ($nacionalidades as $nacionalidad)
                                <option value="{{ $nacionalidad->id_nacionalidad }}">{{ $nacionalidad->nacionalidad }}
                                </option>
                            @endforeach

                        </select>
                    </div>
                    <div class="grupo-formulario col-md-5">
                        <label for="cedula">Cédula</label>
                        <input type="number" id="cedula" placeholder="Ingrese la Cédula" autocomplete="off"
                            class="input-control col-md-12" onkeydown="caracteresCedula(event)">
                    </div>
                </div>

                <div class="row mb-5 d-flex justify-content-around">
                    <div class="grupo-formulario col-md-5">
                        <label for="nombres">Nombres</label>
                        <input type="text" id="nombres" placeholder="Ingrese los nombres" autocomplete="off"
                            class="input-control col-md-12">
                    </div>
                    <div class="grupo-formulario col-md-5">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" id="apellidos" placeholder="Ingrese los apellidos"
                            class="input-control col-md-12">
                    </div>
                </div>


                <div class="row mb-5 d-flex justify-content-around">
                    <div class="grupo-formulario col-md-5">
                        <label for="genero">Género</label>
                        <select name="genero" id="genero" class="input-control col-md-12">
                            <option value="" selected disabled>Seleccione el género</option>

                            {{-- Mostramos los generos --}}
                            @foreach ($generos as $genero)
                                <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                            @endforeach

                        </select>
                    </div>
                    <div class="grupo-formulario col-md-5">
                        <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" data-formulario="estudiante"
                            class="col-md-12 input-control">
                    </div>
                </div>

                <div class="row mb-3 d-flex justify-content-center">
                    <div class="grupo-formulario col-md-8">
                        <label for="lugar_nacimiento" class="mb-2">Lugar de Nacimiento</label>
                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="textarea-control col-md-12" rows="5"
                            placeholder="Ingrese el lugar de nacimiento"></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button type="button" class="boton text-center w-25" id="avanzarDatosPersonales">Avanzar</button>
                </div>

            </fieldset> {{-----------------  Fin Datos Personales  ---------------}}


            {{-------------- Informacion de estudio -------------}}
            <fieldset class="ocultar flex-column justify-content-between" id="informacionEstudioForm">
                <legend class="titulo mx-auto">Información de Estudio</legend>
                <div class="row mb-5 d-flex justify-content-around">

                    <div class="grupo-formulario col-md-5">
                        <label for="grado">Grado a cursar</label>
                        <select name="grado" id="grado" class="input-control col-md-12">
                            <option value="" disabled selected>Seleccione el grado</option>
                            @foreach ($grados as $grado)
                                <option value="{{$grado}}">{{$grado}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grupo-formulario col-md-5">
                        <label for="seccion">Sección</label>
                        <select name="seccion" id="seccion" class="input-control col-md-12">
                            <option value="" selected disabled>Seleccione la sección</option>
                            @foreach ($secciones as $seccion)
                                <option value="{{$seccion}}">{{$seccion}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mb-5 d-flex justify-content-center">
                    <div class="grupo-formulario col-md-5">
                        <label for="escolaridad">Escolaridad</label>
                        <select name="escolaridad" id="escolaridad" class="input-control col-md-12">
                            <option value="" selected disabled>Seleccione la escolaridad</option>
                            <option value="Regular">Regular</option>
                            <option value="Repitiente">Repitiente</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" class="boton w-25" onclick="regresar($(this).parent())">Regresar</button>
                    <button type="button" class="boton w-25" id="avanzarInformacionEstudio">Avanzar</button>
                </div>


            </fieldset> {{-------------- Fin Informacion de estudio -------------}}


            {{------------------- Datos Adicionales -------------------}}
            <fieldset class="ocultar flex-column justify-content-between" id="datosAdicionalesForm">
                <legend class="titulo mx-auto">DATOS ADICIONALES</legend>
                <div class="row d-flex justify-content-around">
                    <h2 class="col-md-12 text-center mb-4">Tallas</h2>
                    <div class="grupo-formulario row d-flex justify-content-center">
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="camisa">Camisa</label>
                            <input type="text" name="camisa" id="camisa" class="input-control">
                        </div>
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="pantalon">Pantalon</label>
                            <input type="text" name="pantalon" id="pantalon" class="input-control">
                        </div>
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="zapatos">Zapatos</label>
                            <input type="text" name="zapatos" id="zapatos" class="input-control">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-3">
                    <button type="button" class="boton flex-grow-1 flex-md-grow-0" style="min-width: 200px;" onclick="regresar($(this).parent())">Regresar</button>
                    <button type="submit" class="boton flex-grow-1 flex-md-grow-0" style="min-width: 200px;">Registrar Estudiante</button>
                </div>


            </fieldset> {{------------------- Fin Datos Adicionales -------------------}}
            
        </form>

    </div>
</div>



<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
        <script>
            let url = "{{ route('estudiantes.store') }}";
        </script>
    </x-slot>
</x-footer>
