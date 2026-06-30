{{-- ========================================================= --}}
{{-- VISTA: representantes/editar_representante.blade.php    --}}
{{-- PROPÓSITO: Formulario de edición de representante        --}}
{{-- ========================================================= --}}

<x-header />

<x-dashboard>
    <x-slot name="seccion">{{ $seccion }}</x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva }}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Editar Representante</x-slot>
    <x-slot name="modulo">Representantes / Editar Representante</x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        <form action="{{ route('representantes.actualizar_info_personal', $representante->id_representante) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- CÉDULA: tipo + número --}}
            <div class="row mb-4">
                <div class="col-md-3">
                    <label for="tipo_cedula">Tipo de cédula</label>
                    <select name="tipo_cedula" id="tipo_cedula" class="form-control" required>
                        <option value="" disabled>Seleccione</option>
                        <option value="V" {{ substr($representante->cedula, 0, 1) == 'V' ? 'selected' : '' }}>V (Venezolano)</option>
                        <option value="E" {{ substr($representante->cedula, 0, 1) == 'E' ? 'selected' : '' }}>E (Extranjero)</option>
                    </select>
                </div>
                <div class="col-md-9">
                    <label for="numero_cedula">Número de cédula (7 u 8 dígitos)</label>
                    <input type="text" 
                           name="numero_cedula" 
                           id="numero_cedula"
                           class="form-control" 
                           value="{{ preg_replace('/[^0-9]/', '', $representante->cedula) }}"
                           maxlength="8"
                           inputmode="numeric"
                           pattern="\d{7,8}"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);"
                           required>
                    <small class="text-muted">Ejemplo: 1234567 (7 dígitos) o 12345678 (8 dígitos). Solo números.</small>
                </div>
            </div>

            {{-- DATOS PERSONALES --}}
            <div class="row mb-4">
                <div class="col-md-4">
                    <label for="id_genero">Género</label>
                    <select name="id_genero" id="id_genero" class="form-control" required>
                        <option value="" disabled>Seleccione</option>
                        @foreach ($generos as $genero)
                            <option value="{{ $genero->id_genero }}" {{ $genero->id_genero == $representante->id_genero ? 'selected' : '' }}>{{ $genero->genero }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha_nacimiento">Fecha de nacimiento</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control" value="{{ $representante->fecha_nacimiento }}" required>
                </div>
                <div class="col-md-4">
                    <label for="lugar_nacimiento">Lugar de nacimiento</label>
                    <input type="text" name="lugar_nacimiento" id="lugar_nacimiento" class="form-control" value="{{ $representante->lugar_nacimiento }}" required>
                </div>
            </div>

            {{-- NOMBRES Y APELLIDOS --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="nombres">Nombres</label>
                    <input type="text" name="nombres" id="nombres" class="form-control" value="{{ $representante->nombres }}" required>
                </div>
                <div class="col-md-6">
                    <label for="apellidos">Apellidos</label>
                    <input type="text" name="apellidos" id="apellidos" class="form-control" value="{{ $representante->apellidos }}" required>
                </div>
            </div>

            {{-- CORREO Y TELÉFONO --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" value="{{ $representante->correo }}" required>
                </div>
                <div class="col-md-6">
                    <label for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="form-control" value="{{ $representante->telefono }}" required>
                </div>
            </div>

            {{-- Foto opcional --}}
            <div class="form-group mb-4">
                <label for="foto">Fotografía (opcional)</label>
                <input type="file" name="foto" class="form-control-file" accept="image/*">
                <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Máximo 2MB. Dejar vacío para mantener la foto actual.</small>
            </div>

            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary">Actualizar Representante</button>
                <a href="{{ route('representantes.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>