@php
    // Sanitizar el nombre del rol para usarlo como clase CSS
    $roleClass = 'role-' . Illuminate\Support\Str::slug($log->user_role);
@endphp

@php
    // Obtener los términos de búsqueda una sola vez al inicio del archivo
    $searchUser = trim(request('usuario'));
    $searchRoute = trim(request('ruta'));
@endphp

<div class="d-flex align-items-start mb-4">
    
    {{-- Ícono de Punto de Actividad (El punto de la línea de tiempo) --}}
    <div class="flex-shrink-0 me-3 mt-1">
        <i class="bi bi-dot h2 text-primary"></i>
    </div>

    {{-- Tarjeta de Contenido del Log --}}
    <div class="card w-100 shadow-sm log-card-base {{ $roleClass }}">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                
                {{-- USUARIO Y ROL --}}
                <h6 class="mb-0">
                    <i class="bi bi-person-circle me-1 text-info"></i>
                    <strong class="text-dark">
                        <x-highlight-text :text="$log->user_name" :search="$searchUser" class="bg-info text-light fw-bold px-1 rounded" />
                    </strong>
                    <span class="badge ms-2 log-badge-rol">{{ $log->user_role }}</span>
                </h6>
                
                {{-- FECHA Y HORA --}}
                <small class="text-muted">
                    <i class="bi bi-clock me-1"></i> 
                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                </small>
            </div>

            {{-- RUTA VISITADA (Destacada como la acción principal) --}}
            <p class="card-text mb-0 mt-2 d-flex align-items-center">
                <span class="badge bg-success me-2">RUTA:</span>
                <code class="p-1 rounded log-ruta-accion small">
                    <x-highlight-text :text="$log->route_path" :search="$searchRoute" class="bg-info text-light fw-bold px-1 rounded" />
                </code>
            </p>
            
            {{-- INFORMACIÓN ADICIONAL (Separador visual) --}}
            <div class="mt-2 pt-2 log-detalle-auditoria">
                <i class="bi bi-card-list"></i> Cédula: <x-highlight-text :text="$log->user_cedula" :search="$searchUser" class="bg-info text-light fw-bold px-1 rounded" />
            </div>
        </div>
    </div>
</div>