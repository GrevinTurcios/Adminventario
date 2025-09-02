@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Importar Equipos para el Inventario: {{ $inventario->centro_costo }}</h2>

    {{-- Mostrar mensaje de error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Mostrar mensaje de éxito (opcional) --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('inventario.import', $inventario->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="excel" class="form-label">Selecciona el archivo Excel</label>
            <input type="file" name="excel" id="excel" class="form-control" accept=".xlsx, .xls, .csv" required>
        </div>
        <button type="submit" class="btn btn-primary">Importar</button>
    </form>
</div>
@endsection


