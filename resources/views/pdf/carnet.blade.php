<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Carnet</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }
        .carnet {
            width: 100%;
            height: 100%;
            border: 2px solid #1a3a5c;
            box-sizing: border-box;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            page-break-after: avoid;
            padding: 4px;
        }
        .header {
            background: #1a3a5c;
            color: #ffffff;
            text-align: center;
            font-size: 8px;
            font-weight: bold;
            padding: 2px 0;
            letter-spacing: 1px;
            text-transform: uppercase;
            flex-shrink: 0;
        }
        .contenido {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        /* Foto siempre arriba, centrada */
        .foto {
            width: 25mm;
            height: 25mm;
            border: 1px solid #ccc;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eee;
            overflow: hidden;
            margin-bottom: 4px;
        }
        .foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .no-foto {
            font-size: 7px;
            color: #aaa;
        }
        .datos {
            text-align: center;
            width: 100%;
            font-size: 7px;
            line-height: 1.3;
        }
        .datos p {
            margin: 1px 0;
        }
        .datos .label {
            font-weight: bold;
            color: #1a3a5c;
        }
        .qr {
            width: 12mm;
            height: 12mm;
            flex-shrink: 0;
            margin-top: 3px;
        }
        .qr img {
            width: 100%;
            height: 100%;
        }
        .footer {
            position: absolute;
            bottom: 2px;
            right: 4px;
            font-size: 5px;
            color: #888;
        }
    </style>
</head>
<body>
    @php
        $nombreCompleto = $persona->nombres . ' ' . $persona->apellidos;
    @endphp
    <div class="carnet">
        <div class="header">ESCUELA FIDELIA ARAQUE DE PEÑA</div>

        <div class="contenido">
            {{-- Foto centrada --}}
            <div class="foto">
                @if ($persona->foto)
                    <img src="{{ public_path('storage/' . $persona->foto) }}" alt="Foto">
                @else
                    <span class="no-foto">Sin foto</span>
                @endif
            </div>

            {{-- Datos --}}
            <div class="datos">
                <p><span class="label">Nombre:</span> {{ $nombreCompleto }}</p>
                <p><span class="label">Cédula:</span> {{ $persona->cedula }}</p>
                @if ($carnet->tipo == 'estudiante')
                    <p><span class="label">Grado:</span> {{ $grado ?? 'N/A' }}</p>
                    <p><span class="label">Sección:</span> {{ $seccion ?? 'N/A' }}</p>
                    <p><span class="label">Año escolar:</span> {{ $anioEscolar }}</p>
                @else
                    <p><span class="label">Código:</span> {{ $codigoTrabajador ?? 'N/A' }}</p>
                    <p><span class="label">Cargo:</span> {{ $cargo ?? 'N/A' }}</p>
                    <p><span class="label">Ingreso:</span> {{ $fechaIngreso ? \Carbon\Carbon::parse($fechaIngreso)->format('d-m-Y') : 'N/A' }}</p>
                @endif
            </div>

            {{-- QR --}}
            <div class="qr">
                <img src="{{ $qrCode }}" alt="QR">
            </div>
        </div>

        <div class="footer">N° {{ $carnet->numero_carnet }}</div>
    </div>
</body>
</html>