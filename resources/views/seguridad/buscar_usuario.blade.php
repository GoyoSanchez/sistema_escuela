<x-header />
<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Buscar Usuario</x-slot>
    <x-slot name="modulo">Seguridad / Buscar Usuario</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main  d-flex align-items-center justify-content-center">
        <form action="{{route('seguridad.search')}}" class="d-flex" method="GET">
            @csrf
                <div class="p-3 d-flex align-items-center">
                    <label for="cedula" class="fs-5 form-label">Ingrese la cédula del usuario</label>
                </div>

                <div class="p-3 d-flex align-items-center">
                    <input type="number" name="cedula" id="cedula" class="form-control " onkeydown="caracteresCedula(event)" value="{{ old('cedula', $cedula ?? '') }}">
                </div>

                <input type="submit" value="Buscar" class="m-3 boton">
        </form>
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

        @if (!empty($cedula ?? null))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const cedulaInput = document.getElementById('cedula');
                    if (cedulaInput) {
                        cedulaInput.focus();
                        const currentValue = cedulaInput.value;
                        cedulaInput.value = "";
                        cedulaInput.value = currentValue;
                    }
                });
            </script>
        @endif

    </x-slot>
</x-footer>
