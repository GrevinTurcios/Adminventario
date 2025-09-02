@extends('layouts.app')
<title>Crear Inventario</title>
@section('content')

    <div class="container">

        <h1>Registrar Inventario</h1>
        <br>
        <!-- Alert for Errors Messages -->
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('inventario.custom.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="id" class="form-label">Codigo*</label>
                <input type="text" name="id" class="form-control" id="id" value="{{old('id')}}" required>
            </div>

            <div class="mb-3">
                <label for="marca" class="form-label">Marca*</label>
                <input type="text" name="marca" class="form-control" id="marca" value="{{old('marca')}}" required>
            </div>

            <div class="mb-3">
                <label for="centro_costo" class="form-label">Centro de costo*</label>
                <input type="text" name="centro_costo" class="form-control" id="centro_costo"
                    value="{{old('centro_costo')}}" required>
            </div>

            <div class="mb-3">
                <label for="sociedad" class="form-label">Sociedad*</label>
                <input type="number" name="sociedad" class="form-control" id="sociedad" value="{{old('sociedad')}}"
                    required>
            </div>

            <div class="mb-3">
                <label for="centro" class="form-label">Centro*</label>
                <input type="number" name="centro" class="form-control" id="centro" value="{{old('centro')}}" required>
            </div>

            <div class="mb-3">
                <label for="zona" class="form-label">Zona*</label>
                <input type="text" name="zona" class="form-control" id="zona" value="{{old('zona')}}" required>
            </div>

            <button type="submit" class="btn btn-primary">Enviar</button>
            <a href="{{ route('inventario.custom.index') }}" class="btn btn-secondary">Regresar</a>
        </form>
        </body>

    </div>


@endsection