@extends('layouts.app')
<title>Inventarios Eliminados</title>
@section('content')
    <div class="container">
        <h2>Inventarios Eliminados</h2>

        <div class="table-responsive">
            <table class="table table-transparente">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Marca</th>
                        <th>Centro de Costo</th>
                        <th>Sociedad</th>
                        <th>Centro</th>
                        <th>Zona</th>
                        <th>Fecha de Creacion</th>
                        <th>Fecha de Actualizacion</th>
                        <th>Fecha de Eliminacion</th>
                        <th>Usuario que Eliminó</th> <!-- Cambié el nombre de la columna -->
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventarios as $inventario)
                        <tr>
                            <td>{{ $inventario->id }}</td>
                            <td>{{ $inventario->marca }}</td>
                            <td>{{ $inventario->centro_costo }}</td>
                            <td>{{ $inventario->sociedad }}</td>
                            <td>{{ $inventario->centro }}</td>
                            <td>{{ $inventario->zona }}</td>
                            <td>{{ $inventario->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $inventario->updated_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $inventario->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <!-- Mostrar el nombre del usuario que eliminó el inventario -->
                                {{ $inventario->deleted_by ? $inventario->deletedByUser->name : 'Desconocido' }}
                            </td>
                            <td>
                                <form action="{{ route('inventario.custom.restore', $inventario->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Restaurar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
@endsection
