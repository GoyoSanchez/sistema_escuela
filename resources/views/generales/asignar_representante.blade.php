<x-header />
<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Asignar Representante</x-slot>
    <x-slot name="modulo">Generales / Asignar Representante</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        <form action="" id="asignarRepresentanteForm">
            @csrf

            <h2 class="text-center mb-4 fw-semibold">REPRESENTANTE</h2>
            <div class="row mb-6 d-flex justify-content-around">
                <div class="grupo-formulario col-md-5">
                    <label for="cedula_representante">Cédula del representante (Ej: V-12345678)</label>
                    <input type="text" name="cedula_representante" id="cedula_representante" class="input-control col-md-12"
                           value="{{ $cedula_representante ?? '' }}" 
                           placeholder="V-12345678 o E-12345678"
                           oninput="this.value = this.value.toUpperCase();"
                           required>
                    <small class="text-muted">Formato: V-12345678 (7-8 dígitos)</small>
                </div>
                <div class="grupo-formulario col-md-5">
                    <label for="parentesco">Parentesco</label>
                    <select name="parentesco" id="parentesco" class="input-control col-md-12" required>
                        <option value="" disabled selected>Seleccione el parentesco</option>
                        @foreach ($parentescos as $parentesco)
                            <option value="{{ $parentesco->id_parentesco }}">{{ $parentesco->parentesco }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h2 class="text-center mb-4 fw-semibold">ESTUDIANTE</h2>
            <div class="row mb-6 d-flex justify-content-center">
                <div class="grupo-formulario col-md-5">
                    <label for="cedula_estudiante">Cédula del estudiante (Ej: V-12345678)</label>
                    <input type="text" name="cedula_estudiante" id="cedula_estudiante" class="input-control col-md-12"
                           value="{{ $cedula_estudiante ?? '' }}" 
                           placeholder="V-12345678 o E-12345678"
                           oninput="this.value = this.value.toUpperCase();"
                           required>
                    <small class="text-muted">Formato: V-12345678 (7-8 dígitos)</small>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="boton mx-auto text-center w-35">Asignar Representante</button>
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>