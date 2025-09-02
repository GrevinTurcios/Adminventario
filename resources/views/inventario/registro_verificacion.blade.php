@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Historial de Verificación: {{ $producto->equipo }}</h2>

        @if($verificaciones->isEmpty())
            <div class="alert alert-warning">No hay verificaciones registradas para este equipo.</div>
        @else
        <table class="table table-transparente">
                <thead>
                    <tr>
                        <th>ID del Producto</th>
                        <th>Equipo</th>
                        <th>Fecha de Verificación</th>
                        <th>Usuario</th> <!-- Nueva columna -->
                    </tr>
                </thead>
                <tbody>
                    @foreach($verificaciones as $verificacion)
                        <tr>
                            <td>{{ $verificacion->producto_id }}</td>
                            <td>{{ $verificacion->producto->equipo }}</td>
                            <td>{{ \Carbon\Carbon::parse($verificacion->fecha_verificacion)->format('d/m/Y H:i') }}</td>
                            <td>{{ $verificacion->usuario->name ?? 'Desconocido' }}</td> <!-- Mostrar usuario -->
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <a href="{{ route('inventario.custom.verificacion', $producto->inventario_id) }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection

