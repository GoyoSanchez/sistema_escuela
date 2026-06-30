{{-- ========================================================= --}}
{{-- VISTA: estudiantes/crear_estudiante.blade.php            --}}
{{-- PROPÓSITO: Formulario de registro de estudiante          --}}
{{-- REQUISITOS: Cédula tipo V/E + número 7-8 dígitos        --}}
{{-- ========================================================= --}}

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
        <form action="#" method="POST" id="registroEstudianteForm" class="d-flex" enctype="multipart/form-data">

            {{-- ========== DATOS PERSONALES ========== --}}
            <fieldset class="d-flex flex-column mostrar" id="datosPersonalesForm">
                <legend class="titulo mx-auto">DATOS PERSONALES</legend>

                {{-- FILA 1: Tipo de cédula + Número --}}
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="tipo_cedula">Tipo de cédula</label>
                        <select name="tipo_cedula" id="tipo_cedula" class="input-control" required>
                            <option value="" disabled selected>Seleccione</option>
                            <option value="V">V (Venezolano)</option>
                            <option value="E">E (Extranjero)</option>
                        </select>
                    </div>
                    <div class="col-md-9">
                        <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                        <input type="text" 
                               name="numero_cedula" 
                               id="numero_cedula" 
                               class="input-control" 
                               placeholder="Ej: 1234567 o 12345678"
                               maxlength="8"
                               inputmode="numeric"
                               pattern="\d{7,8}"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                               value="{{ old('numero_cedula') }}"
                               required>
                        <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                    </div>
                </div>

                {{-- FILA 2: Nombres y Apellidos --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="nombres">Nombres</label>
                        <input type="text" name="nombres" id="nombres" placeholder="Ingrese los nombres" autocomplete="off" class="input-control" value="{{ old('nombres') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" placeholder="Ingrese los apellidos" class="input-control" value="{{ old('apellidos') }}" required>
                    </div>
                </div>

                {{-- FILA 3: Género y Fecha de nacimiento --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="genero">Género</label>
                        <select name="id_genero" id="genero" class="input-control" required>
                            <option value="" selected disabled>Seleccione el género</option>
                            @foreach ($generos as $genero)
                                <option value="{{ $genero->id_genero }}" {{ old('id_genero') == $genero->id_genero ? 'selected' : '' }}>{{ $genero->genero }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" data-formulario="estudiante" class="input-control" value="{{ old('fecha_nacimiento') }}" required>
                    </div>
                </div>

                {{-- FILA 4: Lugar de nacimiento (ancho completo) --}}
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label for="lugar_nacimiento">Lugar de Nacimiento</label>
                        <textarea name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" rows="3" placeholder="Ingrese el lugar de nacimiento" required>{{ old('lugar_nacimiento') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <button type="button" class="boton text-center w-25" id="avanzarDatosPersonales">Avanzar</button>
                </div>
            </fieldset>

            {{-- ========== INFORMACIÓN DE ESTUDIO (sin cambios) ========== --}}
            <fieldset class="ocultar flex-column justify-content-between" id="informacionEstudioForm">
                <legend class="titulo mx-auto">Información de Estudio</legend>
                <div class="row mb-5 d-flex justify-content-around">
                    <div class="grupo-formulario col-md-5">
                        <label for="grado">Grado a cursar</label>
                        <select name="grado" id="grado" class="input-control col-md-12" required>
                            <option value="" disabled selected>Seleccione el grado</option>
                            @foreach ($grados as $grado)
                                <option value="{{ $grado }}">{{ $grado }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grupo-formulario col-md-5">
                        <label for="seccion">Sección</label>
                        <select name="seccion" id="seccion" class="input-control col-md-12" required>
                            <option value="" selected disabled>Seleccione la sección</option>
                            @foreach ($secciones as $seccion)
                                <option value="{{ $seccion }}">{{ $seccion }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-5 d-flex justify-content-center">
                    <div class="grupo-formulario col-md-5">
                        <label for="escolaridad">Escolaridad</label>
                        <select name="escolaridad" id="escolaridad" class="input-control col-md-12" required>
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
            </fieldset>

            {{-- ========== DATOS ADICIONALES (TALLAS + FOTO) ========== --}}
            <fieldset class="ocultar flex-column justify-content-between" id="datosAdicionalesForm">
                <legend class="titulo mx-auto">DATOS ADICIONALES</legend>
                <div class="row d-flex justify-content-around">
                    <h2 class="col-md-12 text-center mb-4">Tallas</h2>
                    <div class="grupo-formulario row d-flex justify-content-center">
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="camisa">Camisa</label>
                            <input type="text" name="camisa" id="camisa" class="input-control" value="{{ old('camisa') }}">
                        </div>
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="pantalon">Pantalón</label>
                            <input type="text" name="pantalon" id="pantalon" class="input-control" value="{{ old('pantalon') }}">
                        </div>
                        <div class="mb-3 grupo-formulario col-lg-6 col-md-6 col-sm-12 col-xl-4 d-flex flex-column">
                            <label for="zapatos">Zapatos</label>
                            <input type="text" name="zapatos" id="zapatos" class="input-control" value="{{ old('zapatos') }}">
                        </div>
                    </div>
                </div>

                {{-- Foto dentro del formulario --}}
                <div class="form-group mt-3">
                    <label for="foto">Fotografía del estudiante</label>
                    <input type="file" name="foto" class="form-control-file" accept="image/*">
                    <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB.</small>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-3 mt-4">
                    <button type="button" class="boton flex-grow-1 flex-md-grow-0" style="min-width: 200px;" onclick="regresar($(this).parent())">Regresar</button>
                    <button type="submit" class="boton flex-grow-1 flex-md-grow-0" style="min-width: 200px;">Registrar Estudiante</button>
                </div>
            </fieldset>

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