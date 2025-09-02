@extends('layouts.app')
<title>Editar Equipo</title>
@section('content')

    <div class="container">

        <h1>Editar Datos de Producto</h1>
        <br>

        <form action="{{ route('producto.custom.update', parameters: $productos->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="inventario_id" value="{{ $productos->inventario_id }}">

            <div class="mb-3">
                <label for="inventario_id" class="form-label">Inventario:</label>
                <select name="inventario_id" class="form-select" required>
                    @foreach($todosLosInventarios as $inventario)
                        <option value="{{ $inventario->id }}" {{ $productos->inventario_id == $inventario->id ? 'selected' : '' }}>
                            {{ $inventario->id }} - {{ $inventario->centro_costo }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label for="ubicacion" class="form-label">Ubicación:</label>
                <input type="text" name="ubicacion" class="form-control" id="ubicacion" value="{{ $productos->ubicacion }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="equipo" class="form-label">Equipo:</label>
                <input type="text" name="equipo" class="form-control" id="equipo" value="{{ $productos->equipo }}" required>
            </div>

            <div class="mb-3">
                <label for="marca" class="form-label">Marca:</label>
                <input type="text" name="marca" class="form-control" id="marca" value="{{ $productos->marca }}" required>
            </div>

            <div class="mb-3">
                <label for="modelo" class="form-label">Modelo:</label>
                <input type="text" name="modelo" class="form-control" id="modelo" value="{{ $productos->modelo }}" required>
            </div>

            <div class="mb-3">
                <label for="serie" class="form-label">Serie*</label>
                <input type="text" name="serie" class="form-control" id="serie"
                    value="{{ old('serie', $productos->serie) }}" required>
                @error('serie')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="correlativo" class="form-label">Correlativo*</label>
                <input type="text" name="correlativo" class="form-control" id="correlativo"
                    value="{{ old('correlativo', $productos->correlativo) }}" required>
                @error('correlativo')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="activo" class="form-label">Activo:</label>
                <input type="text" name="activo" class="form-control" id="activo" value="{{ $productos->activo }}" required>
            </div>



            <div class="mb-3">
                <label for="uso" class="form-label">Uso:</label>
                <input type="text" name="uso" class="form-control" id="uso" value="{{ $productos->uso }}" required>
            </div>

            <div class="mb-3">
                <label for="condicion" class="form-label">Condición:</label>
                <input type="text" name="condicion" class="form-control" id="condicion" value="{{ $productos->condicion }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" name="usuario" class="form-control" id="usuario" value="{{ $productos->usuario }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('inventario.custom.show', ['id' => $productos->inventario_id]) }}"
                class="btn btn-secondary">Regresar</a>

            <!-- Para depuración -->
            <p>Inventario ID: {{ $productos->inventario_id }}</p>

        </form>
    </div>
@endsection