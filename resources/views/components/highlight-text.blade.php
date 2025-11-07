@php
    // La clase por defecto para el resaltado
    $defaultClass = 'bg-warning text-dark px-1 rounded fw-bold';
    
    // Si el texto o el término de búsqueda están vacíos, devuelve el texto original.
    if (empty($text) || empty($search)) {
        echo $text;
        return;
    }

    // Escapa caracteres especiales en el término de búsqueda para usar en la regex
    $escapedSearch = preg_quote(trim($search), '/');

    // La expresión regular busca el término ($escapedSearch) de forma global (g) e insensible (i).
    // Reemplaza la coincidencia con sí misma ($1), envuelta en la etiqueta <span>.
    $highlightedText = preg_replace(
        '/(' . $escapedSearch . ')/i', 
        '<span class="' . ($class ?? $defaultClass) . '">$1</span>', 
        $text
    );
@endphp

{{-- Renderiza el resultado, forzando la interpretación de HTML (sin escapar) --}}
{!! $highlightedText !!}