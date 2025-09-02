<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte Super Buscador</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .encabezado-table {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
        }

        .encabezado-table td {
            vertical-align: top;
            padding: 5px;
        }

        .logo {
            width: 100px;
        }

        .logo img {
            height: 90px;
        }

        .titulo {
            font-size: 16px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <table class="encabezado-table">
        <tr>
            <td class="logo">
                <img src="{{ resource_path('imagenes/LogoCorporacionLadylee.jpg') }}" alt="Logo">
            </td>
            <td>
                <div class="titulo">Corporación LADYLEE</div>
                <div><strong>Tecnología e Información</strong></div>
                <div><strong>Infraestructura TI</strong></div>
                <div><strong>Filtro aplicado:</strong> {{ $buscar }}</div>
                <div><strong>Fecha de generación:</strong> {{ now()->format('d/m/Y') }}</div>
                <div><strong>Reporte generado por:</strong> {{ Auth::user()->name ?? 'Usuario no disponible' }}</div>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Marca</th>
                <th>Centro de Costo</th>
                <th>Sociedad</th>
                <th>Centro</th>
                <th>Zona</th>
                <th>Ubicación</th>
                <th>Equipo</th>
                <th>Marca Producto</th>
                <th>Modelo</th>
                <th>Serie</th>
                <th>Correlativo</th>
                <th>Activo</th>
                <th>Uso</th>
                <th>Condición</th>
                <th>Usuario</th>
                <th>Fecha de Creación</th>
                <th>Fecha de Actualización</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->inventario->id ?? 'N/A'  }}</td>
                    <td>{{ $producto->inventario->marca ?? 'N/A'  }}</td>
                    <td>{{ $producto->inventario->centro_costo ?? 'N/A' }}</td>
                    <td>{{ $producto->inventario->sociedad ?? 'N/A' }}</td>
                    <td>{{ $producto->inventario->centro ?? 'N/A' }}</td>
                    <td>{{ $producto->inventario->zona ?? 'N/A' }}</td>
                    <td>{{ $producto->ubicacion ?? 'N/A' }}</td>
                    <td>{{ $producto->equipo ?? 'N/A' }}</td>
                    <td>{{ $producto->marca ?? 'N/A' }}</td>
                    <td>{{ $producto->modelo ?? 'N/A' }}</td>
                    <td>{{ $producto->serie ?? 'N/A' }}</td>
                    <td>{{ $producto->correlativo ?? 'N/A' }}</td>
                    <td>{{ $producto->activo ?? 'N/A' }}</td>
                    <td>{{ $producto->uso ?? 'N/A' }}</td>
                    <td>{{ $producto->condicion ?? 'N/A' }}</td>
                    <td>{{ $producto->usuario ?? 'N/A' }}</td>
                    <td>{{ $producto->created_at ? \Carbon\Carbon::parse($producto->created_at)->format('d/m/Y H:i') : 'No registrado' }}</td>
                    <td>{{ $producto->updated_at ? \Carbon\Carbon::parse($producto->updated_at)->format('d/m/Y H:i') : 'No registrado' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
