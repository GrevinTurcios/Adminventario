@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h2>Inventarios</h2>

        <form action="{{ route('inventario.custom.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar en inventario..."
                    value="{{ request('buscar') }}">
                <input type="hidden" name="super" id="super" value="{{ request('super', 0) }}">
                <button type="submit" class="btn btn-primary">Buscar</button>
                <button type="button" class="btn btn-outline-secondary" onclick="toggleSuperBuscador()">
                    {{ request('super', 0) ? 'Modo Normal' : 'Super Buscador' }}
                </button>
            </div>
        </form>
        @if(request('super'))
            <form method="POST" action="{{ route('inventario.superbuscador.pdf') }}">
                @csrf
                <input type="hidden" name="buscar" value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-danger">Exportar Super Buscador a PDF</button>
            </form>

        @endif


        <script>
            function toggleSuperBuscador() {
                let superInput = document.getElementById('super');
                superInput.value = (superInput.value == '1') ? '0' : '1';
                superInput.form.submit();
            }
        </script>

        @section('menu')
            <a href="{{ route('inventario.custom.create') }}" class="btn btn-outline-secondary text-start">Agregar Nuevo
                inventario</a>
            <a href="{{ route('eliminado.custom.index') }}" class="btn btn-outline-secondary text-start">Inventarios
                Eliminados</a>
        @endsection

        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('inventario.custom.create') }}" class="btn btn-secondary me-2">Agregar Nuevo inventario</a>
            <a href="{{ route('eliminado.custom.index') }}" class="btn btn-secondary me-2">Inventarios Eliminados</a>
        </div>

        <div class="table-responsive">
            <table class="table tabla-sm table-transparente">
                <thead class="table-light">
                    <tr>
                        <th>Codigo</th>
                        <th>Marca</th>
                        <th>Centro de Costo</th>
                        <th>Sociedad</th>
                        <th>Centro</th>
                        <th>Zona</th>

                        @if(request('super'))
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
                        @endif

                        <th>Fecha de Creacion</th>
                        <th>Fecha de Actualizacion</th>
                        @if(!request('super'))
                            <th>Opciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>

                    @if(request('super'))
                        @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->inventario->id ?? 'N/A' }}</td>
                                <td>{{ $producto->inventario->marca ?? 'N/A' }}</td>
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

                                <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>

                                <!-- No botones en modo Super Buscador -->
                            </tr>
                        @endforeach
                    @else
                        @foreach($inventarios as $inventario)
                            <tr>
                                <td><a href="{{ route('inventario.custom.show', $inventario->id) }}">{{ $inventario->id }}</a></td>
                                <td>{{ $inventario->marca }}</td>
                                <td>{{ $inventario->centro_costo }}</td>
                                <td>{{ $inventario->sociedad }}</td>
                                <td>{{ $inventario->centro }}</td>
                                <td>{{ $inventario->zona }}</td>

                                <td>{{ $inventario->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $inventario->updated_at->format('d/m/Y H:i') }}</td>

                                @if(!request('super'))
                                    <td>
                                        <a href="{{ route('inventario.custom.edit', $inventario->id) }}"
                                            class="btn btn-info btn-sm">Editar</a>
                                        <form action="{{ route('inventario.custom.destroy', $inventario->id) }}" method="POST"
                                            class="d-inline-block" onsubmit="return confirm('¿Está seguro que desea eliminar esto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @endif

                </tbody>
            </table>
        </div>
    </div>
@endsection