<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inventario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
                <div><strong>Inventario:</strong> {{ $inventario->centro_costo }}</p></div>
                <div><strong>Fecha de actualización:</strong> {{ now()->format('d/m/Y') }}</div>
                <div><strong>Reporte generado por:</strong> {{ Auth::user()->name ?? 'Usuario no disponible'}}</div>



                <br>
                <br>
                <br>
                <div><strong>Tecnico:_________________________  Encargado de Tienda:_________________________</strong></div>

            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Centro de Costo</th>
                <th>Ubicación</th>
                <th>Equipo</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Serie</th>
                <th>Correlativo</th>
                <th>Activo</th>
                <th>Uso</th>
                <th>Condición</th>
                <th>Usuario</th>
                <th>Fecha de Verificación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->inventario_id }}</td>
                    <td>{{ $producto->ubicacion }}</td>
                    <td>{{ $producto->equipo }}</td>
                    <td>{{ $producto->marca }}</td>
                    <td>{{ $producto->modelo }}</td>
                    <td>{{ $producto->serie }}</td>
                    <td>{{ $producto->correlativo }}</td>
                    <td>{{ $producto->activo }}</td>
                    <td>{{ $producto->uso }}</td>
                    <td>{{ $producto->condicion }}</td>
                    <td>{{ $producto->usuario }}</td>
                    <td>{{ $producto->fecha_verificacion ? \Carbon\Carbon::parse($producto->fecha_verificacion)->format('d/m/Y H:i') : 'No registrado' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
