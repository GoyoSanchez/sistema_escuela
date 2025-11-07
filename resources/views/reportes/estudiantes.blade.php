<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Reporte de Estudiantes</x-slot>
    <x-slot name="modulo">Reportes / Estudiantes</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main" id="reporteEstudiantess">

        <div class="d-flex flex-column">
            <label for="tipo_reporte" class="fw-semibold mb-1">Selecciona el tipo de reporte de estudiantes</label>
            <select name="tipo_reporte" id="tipo_reporte" class="select-control" onchange="mostrarTipoReporte()">
                <option value="" selected>Seleccione una opción</option>
                <option value="activos">Estudiantes activos</option>
                <option value="inactivos">Estudiantes inactivos</option>
            </select>
        </div>

        {{-------------------------------- Estudiantes Activos --------------------------------}}
        <form action="" id="reporteEstudiantesActivos" style="display:none;">

            <h2 class="text-center mt-4 fw-bolder">Filtros</h2>

            <div class="row d-flex justify-content-around mb-3">
                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="genero" >Genero</label>
                    <select name="genero" id="genero" class="select-control col-md-12">
                        <option value="todos" selected>Todos los géneros</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="row d-flex justify-content-around mb-3">

                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="grado" >Grado</label>
                    <select name="grado" id="grado" class="select-control col-md-12">
                        <option value="todos" selected>Todos los grados</option>
                        @foreach ($grados as $grado)
                            <option value="{{ $grado }}">{{ $grado }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="seccion">Sección</label>
                    <select name="seccion" id="seccion" class="select-control col-md-12">
                        <option value="todos" selected>Todas las secciones</option>
                        @foreach ($secciones as $seccion)
                            <option value="{{ $seccion }}">{{ $seccion }}</option>
                        @endforeach
                    </select>
                </div>

                
            </div>

            <div class="row d-flex justify-content-around mb-5">
                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="edad" >Edad</label>
                    <select name="edad" id="edad" class="select-control col-md-12">
                        <option value="todos" selected>Todas las edades</option>
                        <option value="rango">Seleccionar rango</option>
                    </select>
                </div>
                <div class="col-md-5 row d-none d-flex align-items-center justify-content-around" id="rangos_edades">
                    <div class="grupo-formulario col-md-6 row p-0 d-flex flex-column align-items-center">
                        <label for="edad_inicio">Edad mínima</label>
                        <input type="number" min="0" max="99" name="edad_inicio" id="edad_inicio"
                            class="input-control col-md-7">
                    </div>
                    <div class="grupo-formulario col-md-6 row p-0 d-flex flex-column align-items-center">
                        <label for="edad_fin">Edad máxima</label>
                        <input type="number" min="0" max="99" name="edad_fin" id="edad_fin"
                            class="input-control col-md-7">
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="boton w-40">Generar Reporte</button>
            </div>

        </form> {{--------------------------- Fin Estudiantes Activos ----------------------------}}



        {{-------------------------------- Historico estudiantes --------------------------------}}
        <form action="" id="reporteEstudiantesHistorico" style="display:none;">

            <h2 class="text-center mt-4 fw-bolder">Filtros</h2>

            <div class="row d-flex justify-content-around mb-3">

                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="genero_historico" >Genero</label>
                    <select name="genero_historico" id="genero_historico" class="select-control col-md-12">
                        <option value="todos" selected>Todos los géneros</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="row d-flex justify-content-around mb-3">

                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="grado_historico" >Grado</label>
                    <select name="grado_historico" id="grado_historico" class="select-control col-md-12">
                        <option value="todos" selected>Todos los grados</option>
                        @foreach ($grados as $grado)
                            <option value="{{ $grado }}">{{ $grado }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="seccion_historico">Sección</label>
                    <select name="seccion_historico" id="seccion_historico" class="select-control col-md-12">
                        <option value="todos" selected>Todas las secciones</option>
                        @foreach ($secciones as $seccion)
                            <option value="{{ $seccion }}">{{ $seccion }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="row d-flex justify-content-around mb-5">
                <div class="grupo-formulario col-md-5 row d-flex align-items-center">
                    <label for="anio" >Años</label>
                    <select name="anio" id="anio" class="select-control col-md-12">
                        <option value="todos" selected>Todos los años</option>
                        <option value="rango">Seleccionar Años</option>
                    </select>
                </div>
                <div class="col-md-5 row d-none d-flex align-items-center justify-content-around" id="rangos_anios">
                    <div class="grupo-formulario col-md-6 p-0 d-flex flex-column align-items-center">
                        <label for="anio_inicio">Año mínimo</label>
                        <input type="number" name="anio_inicio" id="anio_inicio"
                            class="input-control col-md-7">
                    </div>
                    <div class="grupo-formulario col-md-6 p-0 d-flex flex-column align-items-center">
                        <label for="anio_fin">Año Máximo</label>
                        <input type="number" name="anio_fin" id="anio_fin"
                            class="input-control col-md-7">
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="boton w-40">Generar Reporte</button>
            </div>

        </form> {{----------------------------- Fin Historico estudiantes -----------------------------}}


    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>