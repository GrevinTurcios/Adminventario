@extends('layouts.app')
<title>Editar Inventario</title>
@section('content')

    <div class="container">
    
    <h1>Editar Datos de Inventario</h1>
    <br>

    <form action="{{ route('inventario.custom.update', $inventarios->id) }}" method="POST">
        @csrf
        @method('PUT') 
        

        <div class="mb-3">
            <label for="marca" class="form-label">Marca:</label>
            <input type="text" name="marca" class="form-control" id="marca" value="{{$inventarios->marca}}" required>
        </div>

        <div class="mb-3">
            <label for="centro_costo" class="form-label">Centro de costo:</label>
            <input type="text" name="centro_costo" class="form-control" id="centro_costo" value="{{$inventarios->centro_costo}}" required>
        </div>

        <div class="mb-3">
            <label for="sociedad" class="form-label">Sociedad:</label>
            <input type="number" name="sociedad" class="form-control" id="sociedad" value="{{$inventarios->sociedad}}" required>
        </div>

        <div class="mb-3">
            <label for="centro" class="form-label">Centro:</label>
            <input type="number" name="centro" class="form-control" id="centro" value="{{$inventarios->centro}}" required>
        </div>

        <div class="mb-3">
            <label for="zona" class="form-label">Zona:</label>
            <input type="text" name="zona" class="form-control" id="zona" value="{{$inventarios->zona}}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('inventario.custom.index') }}" class="btn btn-secondary">Regresar</a>
    </form>

@endsection