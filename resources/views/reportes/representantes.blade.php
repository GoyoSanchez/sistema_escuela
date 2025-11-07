<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Reporte de Representantes</x-slot>
    <x-slot name="modulo">Reportes / Representantes</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">


<div class="container py-4">
    <form action="" id="reporteRepresentantes" class="">
        <h1 class="mb-5 titulo">Seleccione los Filtros Necesarios</h5>
  
      <div class="card-body">
        <!-- =========  FILTROS DEL REPRESENTANTE  ========= -->
        <fieldset class="mb-6">
          <legend class="fs-4 fw-medium mb-3">Filtros del Representante</legend>
  
            <div class="row g-3">
            <!-- 1 col en pantallas < 576 px, 2 cols >= md, 2 cols >= lg -->
                <div class="d-flex flex-column col-12 col-md-6">
                <label for="rep-genero" class="form-label">Género</label>
                <select id="rep-genero" name="rep_genero" class="select-control">
                    <option value="todos" selected>— Cualquiera —</option>
                    @foreach ($generos as $genero)
                    <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                    @endforeach

                </select>
                </div>
    
                <div class="d-flex flex-column col-12 col-md-6">
                <label for="rep-parentesco" class="form-label">Parentesco</label>
                    <select id="rep-parentesco" name="rep_parentesco" class="select-control">
                        <option value="todos" selected>— Cualquiera —</option>
                        @foreach ($parentescos as $parentesco)
                            <option value="{{ $parentesco->id_parentesco }}">{{ $parentesco->parentesco }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </fieldset>
  
        <!-- =========  FILTROS DEL ESTUDIANTE  ========= -->
        <fieldset>
          <legend class="fs-4 fw-medium mb-3">Filtros del Estudiante</legend>
  
          <div class="row g-3">
            <div class="d-flex flex-column col-12 col-md-6 col-lg-4">
              <label for="est-genero" class="form-label">Género</label>
              <select id="est-genero" name="est_genero" class="select-control">
                <option value="todos" selected>— Cualquiera —</option>
                @foreach ($generos as $genero)
                    <option value="{{ $genero->id_genero }}">{{ $genero->genero }}</option>
                @endforeach
              </select>
            </div>
  
            <div class="d-flex flex-column col-12 col-md-6 col-lg-4">
              <label for="est-grado" class="form-label">Grado</label>
              <select id="est-grado" name="est_grado" class="select-control">
                <option value="todos" selected>— Todos —</option>
                @foreach ($grados as $grado)
                    <option value="{{ $grado }}">{{ $grado }}</option>
                @endforeach
              </select>
            </div>
  
            <div class="d-flex flex-column col-12 col-md-6 col-lg-4">
              <label for="est-seccion" class="form-label">Sección</label>
              <select id="est-seccion" name="est_seccion" class="select-control">
                <option value="todos" selected>— Todas —</option>
                @foreach ($secciones as $seccion)
                    <option value="{{ $seccion }}">{{ $seccion }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </fieldset>
      </div>
  
      <!-- =========  BOTONES  ========= -->
      <div class="d-flex justify-content-center mt-4">
        <button type="submit" class="boton w-40">Generar Reporte</button>
      </div>
    </form>
  </div>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>