{{-- ===================================================== --}}
{{-- VISTA: carnets/ver.blade.php                           --}}
{{-- PROPÓSITO: Visualizar el carnet en formato HTML       --}}
{{-- Permite descargar el PDF o imprimir directamente      --}}
{{-- ===================================================== --}}

<x-header />
<x-dashboard>
    <x-slot name="seccion"></x-slot>
    <x-slot name="vistaActiva">{{ $vistaActiva ?? 'carnets' }}</x-slot>
</x-dashboard>
<x-titulos>
    <x-slot name="titulo">Visualizar Carnet</x-slot>
    <x-slot name="modulo"></x-slot>
</x-titulos>

<div class="contenedor">
    <div class="main">
        <div class="text-center mb-3">
            <a href="{{ route('carnets.descargar', $carnet->id) }}" class="btn btn-success">Descargar PDF</a>
            <button onclick="window.print();" class="btn btn-info">Imprimir</button>
            <a href="{{ route('carnets.index') }}" class="btn btn-secondary">Volver</a>
        </div>

        <div class="carnet-preview" style="width: 85mm; margin: 0 auto; border: 2px solid #003366; border-radius: 10px; padding: 5px; background: #f9f9f9;">
            <div class="header" style="text-align: center; font-weight: bold; font-size: 12px; background: #003366; color: white; padding: 3px; margin-bottom: 5px;">
                ESCUELA FIDELIA ARAQUE DE PEÑA
            </div>
            <div style="display: flex; align-items: center;">
                <div class="foto" style="width: 40px; height: 40px; border-radius: 50%; background: #ddd; margin-right: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    @if($carnet->foto && file_exists(public_path('storage/'.$carnet->foto)))
                        <img src="{{ asset('storage/'.$carnet->foto) }}" width="40" height="40" style="object-fit: cover;">
                    @else
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="gray">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    @endif
                </div>
                <div class="datos" style="font-size: 9px; flex: 1;">
                    <strong>{{ $persona->nombres }} {{ $persona->apellidos }}</strong><br>
                    Cédula: {{ $persona->cedula }}<br>
                    @if($carnet->tipo == 'estudiante')
                        Grado: {{ $grado->grado ?? 'N/A' }} Sección: {{ $grado->seccion ?? '' }}<br>
                        Año escolar: {{ date('Y') }}
                    @else
                        Cargo: {{ $persona->cargo ?? 'N/A' }}<br>
                        Departamento: {{ $persona->departamento ?? 'N/A' }}
                    @endif
                </div>
                <div class="qr" style="width: 50px; text-align: center;">
                    {!! $qrCode !!}
                </div>
            </div>
            <div class="footer" style="text-align: center; font-size: 8px; margin-top: 5px;">
                N° Carnet: {{ $carnet->numero_carnet }} | Emitido: {{ $carnet->fecha_emision }}
                @if($carnet->fecha_vencimiento) | Vence: {{ $carnet->fecha_vencimiento }} @endif
            </div>
        </div>
    </div>
</div>

<x-footer>
    <x-slot name="scripts"></x-slot>
</x-footer>