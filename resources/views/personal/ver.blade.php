{{-- ========================================================== --}}
{{-- VISTA: personal/ver.blade.php                             --}}
{{-- PROPÓSITO: Ver los datos de un trabajador (solo lectura) --}}
{{-- ESTILO: Coherente con estudiantes/representantes         --}}
{{-- MODIFICADO: fecha ingreso formato d-m-Y, departamento    --}}
{{--             comentado (no existe en BD)                  --}}
{{-- ========================================================== --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Ver Personal</x-slot>
    <x-slot name="modulo">Personal / Ver Personal</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">

        {{-- ========== INFORMACIÓN PERSONAL ========== --}}
        <section class="mb-6">
            <h2 class="titulo">Información Personal</h2>

            <div class="grilla1">
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Cédula</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->cedula }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Nombres</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->nombres }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Apellidos</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->apellidos }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Cargo</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->cargo ?? 'N/A' }}</p>
                </div>
                {{-- =====================================================
                    CAMPO DEPARTAMENTO - COMENTADO (no existe en la BD)
                    Si en el futuro se agrega, descomentar esta sección.
                ===================================================== --}}
                {{--
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Departamento</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->departamento ?? 'N/A' }}</p>
                </div>
                --}}
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Fecha de ingreso</p>
                    </div>
                    <p class="relleno-gris-claro">
                        @if($personal->fecha_ingreso)
                            {{ \Carbon\Carbon::parse($personal->fecha_ingreso)->format('d-m-Y') }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Código de trabajador</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->codigo_trabajador ?? 'N/A' }}</p>
                </div>
            </div>
        </section>

        {{-- ========== FOTO ========== --}}
        <section class="mb-6">
            <h2 class="titulo">Fotografía</h2>
            <div class="grilla1">
                <div class="grilla1__campos">
                    @if($personal->foto)
                        <img src="{{ asset('storage/'.$personal->foto) }}" alt="Foto del personal" width="100" style="border-radius: 10px;">
                    @else
                        <p class="relleno-gris-claro">No hay foto registrada</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- ========== UBICACIÓN GEOGRÁFICA ========== --}}
        <section class="mb-6">
            <h2 class="titulo">Ubicación Geográfica</h2>
            <div class="grilla1">
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Estado</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->estado->nombre ?? 'No registrado' }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Municipio</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->municipio->nombre ?? 'No registrado' }}</p>
                </div>
                <div class="grilla1__campos">
                    <div class="d-flex align-items-center">
                        <p class="relleno-azul-claro fw-semibold flex-grow-1">Parroquia</p>
                    </div>
                    <p class="relleno-gris-claro">{{ $personal->parroquia->nombre ?? 'No registrado' }}</p>
                </div>
            </div>
        </section>

        {{-- ========== BOTONES DE ACCIÓN ========== --}}
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="{{ route('personal.edit', $personal->id) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('carnets.personal', $personal->id) }}" class="btn btn-info">Generar Carnet</a>
            <a href="{{ route('personal.index') }}" class="btn btn-secondary">Volver al listado</a>
        </div>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>