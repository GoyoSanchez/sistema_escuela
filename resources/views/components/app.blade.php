<meta name="csrf-token" content="{{ csrf_token() }}">
<x-header />

<x-dashboard>
    <x-slot name="seccion"></x-slot>
    <x-slot name="vistaActiva">{{$vistaActiva ?? 'inicio'}}</x-slot>
</x-dashboard>

@yield('content') {{-- <--- ¡Aquí se inyecta la vista específica! --}}

<x-footer>
    <x-slot name="scripts">
        @yield('scripts') {{-- <--- Aquí van los scripts específicos de la vista --}}
    </x-slot>
</x-footer>