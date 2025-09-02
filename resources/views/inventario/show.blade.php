@extends('layouts.app')
<title>Equipos</title>
@section('content')
    <div class="container-fluid">


        <!-- Menú Offcanvas -->
        @section('menu')
            <a href="{{ route('inventario.custom.index') }}" class="btn btn-outline-secondary text-start">Lista de
                Inventarios</a>
            <a href="{{ route('producto.custom.create', ['inventario_id' => $inventarios->id]) }}"
                class="btn btn-outline-secondary text-start">Nuevo Equipo</a>
            <a href="{{ route('inventario.custom.verificacion', $inventarios->id) }}"
                class="btn btn-outline-secondary text-start">Verificación de Equipo</a>
            <a href="{{ route('oculto.custom.index') }}" class="btn btn-outline-warning text-start">Ver Equipos Ocultos</a>
            <a href="{{ route('producto.import.form', $inventarios->id) }}" class="btn btn-outline-success text-start">Importar
                Equipos</a>
        @endsection

        <!-- Título e input de búsqueda -->
        <h2>Inventario: {{ $inventarios->id }} {{ $inventarios->centro_costo }}</h2>

        <form method="GET" action="{{ route('inventario.custom.show', $inventarios->id) }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar Equipo"
                    value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </form>

        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('inventario.custom.index') }}" class="btn btn-secondary ms-2">Lista de Inventarios</a>
            <a href="{{ route('producto.custom.create', ['inventario_id' => $inventarios->id]) }}"
                class="btn btn-secondary ms-2">Nuevo Equipo</a>
            <a href="{{ route('inventario.custom.verificacion', $inventarios->id) }}"
                class="btn btn-success ms-2">Verificación de Equipo</a>
            <a href="{{ route('oculto.custom.index') }}" class="btn btn-warning ms-2">Ver Equipos Ocultos</a>
            <a href="{{ route('producto.import.form', $inventarios->id) }}" class="btn btn-success ms-2">Importar
                Equipos</a>
        </div>

        <!-- Tabla -->
        <div class="table-responsive">
            <table class="table tabla-sm table-transparente">
                <thead class="table-light">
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
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productos as $producto)
                        <tr>
                            <td>{{ $producto->inventario_id }}</td>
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
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('producto.custom.edit', $producto->id) }}" method="GET"
                                        class="m-0 p-0">
                                        <button type="submit" class="btn btn-info btn-sm">Editar</button>
                                    </form>
                                    <form action="{{ route('producto.custom.ocultar', $producto->id) }}" method="POST"
                                        class="m-0 p-0">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Estás seguro de ocultar este equipo?')">Ocultar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection