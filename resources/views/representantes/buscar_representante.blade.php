<x-header />
<x-dashboard>
    <x-slot name="seccion">{{$seccion}}</x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva}}</x-slot>
</x-dashboard>

<x-titulos>
    <x-slot name="titulo">Buscar Representante</x-slot>
    <x-slot name="modulo">Representantes / Editar Representante</x-slot>
</x-titulos>


<div class="contenedor">

    <div class="main  d-flex align-items-center justify-content-center">
        <form action="#" class="d-flex" method="GET">
            @csrf
                <div class="p-3 d-flex align-items-center">
                    <label for="cedula" class="fs-5 form-label">Ingrese la cédula del representante</label>
                </div>

                <div class="p-3 d-flex align-items-center">
                    <input type="number" name="cedula" id="cedula" class="form-control" onkeydown="caracteresCedula(event)">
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

    </x-slot>
</x-footer>