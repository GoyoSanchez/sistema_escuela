<x-header />
<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Auditoría de Acceso</x-slot>
    <x-slot name="modulo">Seguridad / Auditoría de Acceso</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main d-flex flex-column">

    <div class="panel-filtros w-100 p-4 mb-4 shadow-sm rounded panel-auditoria-bg">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Opciones de Filtrado</h5>
                <div class="d-flex gap-2">
                    
                    {{-- BOTÓN RESETEAR: Limpia los filtros y recarga la página --}}
                    <a href="{{ route('seguridad.auditoria_de_acceso') }}" class="btn btn-outline-secondary btn-resetearLogsRutas">
                        <i class="bi bi-x-circle me-1"></i> Resetear
                    </a>
                    
                    {{-- BOTÓN FILTRAR --}}
                    <button type="submit" form="filtrarLogsRutas" class="btn btn-primary btn-filtrarLogsRutas">
                        <i class="bi bi-funnel me-1"></i> Filtrar
                    </button>
                </div>
            </div>

            <form action="{{ route('seguridad.auditoria_de_acceso') }}" method="GET" class="row g-3" id="filtrarLogsRutas">
                
                {{-- PRIMERA LÍNEA: Usuario y Ruta --}}
                <div class="col-md-6">
                    <label for="filtro_usuario" class="form-label">Usuario (Nombre o Cédula):</label>
                    <input type="text" id="filtro_usuario" name="usuario" class="form-control @error('usuario') is-invalid @enderror" 
                        value="{{ request('usuario') }}" placeholder="Buscar por Nombre o Cédula" >
                    @error('usuario')
                        {{-- Muestra el mensaje de error con estilo de Bootstrap --}}
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="filtro_ruta" class="form-label">Ruta (Contiene):</label>
                    <input type="text" id="filtro_ruta" name="ruta" class="form-control @error('ruta') is-invalid @enderror" value="{{ request('ruta') }}" placeholder="Buscar por ruta">
                    @error('ruta')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- SEGUNDA LÍNEA: Rol, Fecha Desde y Fecha Hasta --}}
                <div class="col-md-4">
                    <label for="filtro_rol" class="form-label">Rol:</label>
                    <select id="filtro_rol" name="rol" class="form-select @error('rol') is-invalid @enderror">

                        {{-- Opción deshabilitada (Hint) --}}
                        <option value="" @if(!request('rol')) selected @endif disabled>Seleccionar Rol</option>
                        
                        {{-- Opción para quitar el filtro (Se selecciona si 'rol' es un string vacío en la request, si no se usa la deshabilitada) --}}
                        <option value="" @selected(request('rol') === '' && request()->has('rol'))>Todos los Roles</option>
                        
                        @foreach ($roles as $rol)
                            <option value="{{ $rol->id_rol }}" @selected(request('rol') == $rol->id_rol)> 
                                {{ $rol->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('rol')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="fecha_desde" class="form-label">Fecha Desde:</label>
                    <input type="date" id="fecha_desde" name="fecha_desde" class="form-control @error('fecha_desde') is-invalid @enderror" 
                        value="{{ request('fecha_desde') }}">
                    @error('fecha_desde') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="fecha_hasta" class="form-label">Fecha Hasta:</label>
                    <input type="date" id="fecha_hasta" name="fecha_hasta" class="form-control @error('fecha_hasta') is-invalid @enderror" 
                        value="{{ request('fecha_hasta') }}">
                    @error('fecha_hasta') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
            </form>
        </div>
        
        <div class="timeline-container w-100">
           @include('seguridad.partials.logs_content', ['logs' => $logs])
        </div>

    </div>

</div>


<x-footer>
    <x-slot name="scripts">

        @if (session('error'))
            <script>
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "{{session('error')}}"
                    });
            </script>
            @php
                session()->forget('error');
            @endphp
        @endif

        @if ($errors->any())
            <script>
                // Recolectar todos los mensajes de error en una sola cadena
                let errorMessages = "<ul>";
                @foreach ($errors->all() as $error)
                    errorMessages += "<li>{{ addslashes($error) }}</li>";
                @endforeach
                errorMessages += "</ul>";
                
                // Mostrar SweetAlert con los errores
                Swal.fire({
                    icon: "warning",
                    title: "Fallo en la Validación",
                    html: errorMessages, // Usamos 'html' para renderizar la lista
                    confirmButtonText: "Entendido"
                });
            </script>
        @endif

        <!-- <script src="{{ $scripts }}"></script> -->
    </x-slot>
</x-footer>