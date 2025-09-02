@extends('layouts.app')
<title>Crear Equipo</title>
@section('content')

    <div class="container">
        <h1>Registrar Equipo</h1>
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



        <form action="{{ route('producto.custom.store') }}" method="POST">
            @csrf
            <input type="hidden" name="inventario_id" value="{{ request()->query('inventario_id') }}">




            <div class="mb-3">
                <label for="ubicacion" class="form-label">Ubicacion*</label>
                <input type="text" name="ubicacion" class="form-control" id="ubicacion" value="{{old('ubicacion')}}"
                    required>
            </div>

            <div class="mb-3">
                <label for="equipo" class="form-label">Equipo*</label>
                <input type="text" name="equipo" class="form-control" id="equipo" value="{{old('equipo')}}" required>
            </div>

            <div class="mb-3">
                <label for="marca" class="form-label">Marca*</label>
                <input type="text" name="marca" class="form-control" id="marca" value="{{old('marca')}}" required>
            </div>

            <div class="mb-3">
                <label for="modelo" class="form-label">Modelo*</label>
                <input type="text" name="modelo" class="form-control" id="modelo" value="{{old('modelo')}}" required>
            </div>

            <div class="mb-3">
                <label for="serie" class="form-label">Serie*</label>
                <input type="text" name="serie" class="form-control" id="serie" value="{{ old('serie') }}" required>
                @error('serie')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="correlativo" class="form-label">Correlativo*</label>
                <input type="text" name="correlativo" class="form-control" id="correlativo" value="{{ old('correlativo') }}"
                    required>
                @error('correlativo')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="activo" class="form-label">Activo*</label>
                <input type="text" name="activo" class="form-control" id="activo" value="{{old('activo')}}" required>
            </div>

            <div class="mb-3">
                <label for="uso" class="form-label">Uso*</label>
                <input type="text" name="uso" class="form-control" id="uso" value="{{old('uso')}}" required>
            </div>

            <div class="mb-3">
                <label for="condicion" class="form-label">Condicion*</label>
                <input type="text" name="condicion" class="form-control" id="condicion" value="{{old('condicion')}}"
                    required>
            </div>

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario*</label>
                <input type="text" name="usuario" class="form-control" id="usuario" value="{{old('usuario')}}" required>
            </div>

            <button type="submit" class="btn btn-primary">Enviar</button>
            <a href="{{ route('inventario.custom.show', request()->query('inventario_id')) }}"
                class="btn btn-secondary">Regresar</a>
        </form>
@endsection