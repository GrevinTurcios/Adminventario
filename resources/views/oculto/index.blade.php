@extends('layouts.app')
<title>Equipos Ocultados</title>

@section('content')
    <div class="container-fluid">
        <h2>Equipos Ocultos</h2>
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
        @if($productos->isEmpty())
            <div class="alert alert-warning">No hay equipos registrados</div>
        @else
            <div class="table-responsive">
                <table class="table table-transparente">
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
                            <th>Fecha de Eliminacion</th>
                            <th>Usuario en seccion</th>
                            <th>Acciones</th>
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
                                <td>{{ $producto->deleted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    {{ $producto->deletedByUser ? $producto->deletedByUser->name : 'Desconocido' }}
                                </td>

                                <td>
                                    <!-- Botón para restaurar -->
                                    <form action="{{ route('producto.custom.restaurar', $producto->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success"
                                            onclick="return confirm('¿Restaurar este equipo?')">Restaurar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection