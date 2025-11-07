@if ($logs->isEmpty())
    <p class="text-center text-muted mt-5">No se encontraron logs de acceso con los filtros aplicados.</p>
@else
    @foreach ($logs as $log)
        @include('seguridad.partials.log_card', ['log' => $log])
    @endforeach
    
    <div class="mt-4 d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
@endif
