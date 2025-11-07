<x-header />

<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Gestión de Cuenta</x-slot>
    <x-slot name="modulo">Seguridad / Gestionar Cuenta</x-slot>
</x-titulos>


<div class="contenedor">
    <div class="main">

        <form action="{{ route('seguridad.guardar_preguntas') }}" method="POST" id="cambiarPreguntasSeguridad" class="d-flex flex-column mostrar">
            @csrf
            <h3 class="text-center mb-5 titulo">CAMBIAR PREGUNTAS DE SEGURIDAD</h3>
            <p class="mb-3 fs-6 text-start">Para cambiar una pregunta y/o su respuesta, presione el icono de edición.</p>
            @foreach (range(1, 3) as $i)
                <div class="mb-3 d-flex align-items-stretch rounded overflow-hidden">
                    <div class="bg-darker-secondary text-secondary d-flex justify-content-center align-items-center me-2" style="width: 8%;">
                        <div class="form-check d-flex align-items-center justify-content-center" style="padding-left: 0;">
                            <input class="cambiar-pregunta-check d-none" type="checkbox" id="cambiar_pregunta_{{ $i }}" name="cambiar_pregunta_{{ $i }}">
                            <span class="edit-icon" onclick="document.getElementById('cambiar_pregunta_{{ $i }}').click()">
                                @php 
                                    echo file_get_contents(public_path('iconos/Modulo_Seguridad/pen-to-square-solid-full.svg')); 
                                @endphp
                            </span>
                        </div>
                    </div>
                    <input type="hidden" name="orden{{ $i }}" value="{{ $i }}">
                    <div class="flex-grow-1 p-2">
                        <label for="pregunta{{ $i }}" class="form-label d-block mb-1">Pregunta {{ $i }}:</label>
                        <select id="pregunta{{ $i }}" name="pregunta{{ $i }}" class="form-select select-pregunta" disabled>
                            <option value="">Selecciona una pregunta</option>
                            @foreach ($preguntasSeguridad as $pregunta)
                                <option value="{{ $pregunta->id }}" @if(isset($preguntasUsuario[$i-1]) && $preguntasUsuario[$i-1]->pregunta_id == $pregunta->id) selected @endif>
                                    {{ $pregunta->question }}
                                </option>
                            @endforeach
                        </select>
                        <label for="respuesta{{ $i }}" class="form-label d-block mt-2 mb-1">Respuesta {{ $i }}:</label>
                        <input type="text" id="respuesta{{ $i }}" name="respuesta{{ $i }}" class="form-control"
                            placeholder="Escribe tu respuesta" disabled>
                    </div>
                </div>
            @endforeach
            <div class="row d-flex justify-content-center">
                <div class="col-md-8 d-flex align-items-center justify-content-center gap-5">
                    <a href="{{ route('seguridad.gestionar_cuenta') }}" class="btn btn-secondary w-75">Regresar</a>
                    <button type="button" id="btnGuardarPreguntas" class="btn btn-primary w-100" disabled>Cambiar preguntas</button>
                </div>
            </div>
        </form>

    </div>
</div>

<x-footer>
    <x-slot name="scripts">
        <script src="{{ $scripts }}"></script>
    </x-slot>
</x-footer>