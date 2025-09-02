@extends('layouts.app')
<title>Verificar Equipos</title>
@section('content')
    <div class="container-fluid">
        <h2>Verificación de Inventario: {{ $inventarios->id }} - {{ $inventarios->centro_costo }}</h2>

        <!-- Formulario de búsqueda -->
        <form method="GET" action="{{ route('inventario.custom.verificacion', $inventarios->id) }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="buscar" class="form-control" placeholder="Buscar Equipo"
                    value="{{ request('buscar') }}">
                <button type="submit" class="btn btn-primary">Buscar</button>
            </div>
        </form>

        @section('menu')
            <a href="{{ route('inventario.custom.quitarColorVerde', $inventarios->id) }}" class="btn btn-warning ms-2">Quitar
                verificación</a>
            <a href="{{ route('inventario.custom.show', $inventarios->id) }}" class="btn btn-secondary ms-2">Lista de
                equipos</a>
            <a href="{{ route('inventario.custom.export.excel', $inventarios->id) }}" class="btn btn-success ms-2">Descargar
                Excel</a>
            <a href="{{ route('inventario.custom.pdf', $inventarios->id) }}" class="btn btn-success ms-2">Descargar PDF</a>
        @endsection

        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('inventario.custom.quitarColorVerde', $inventarios->id) }}" class="btn btn-warning ms-2"
                onclick="return confirm('¿Estás seguro que deseas quitar la verificación de todos los Equipos?')">
                Quitar verificación
            </a>
            <a href="{{ route('inventario.custom.show', $inventarios->id) }}" class="btn btn-secondary ms-2">Lista de
                equipos</a>
            <a href="{{ route('inventario.custom.export.excel', $inventarios->id) }}" class="btn btn-success ms-2">Descargar
                Excel</a>
            <a href="{{ route('inventario.custom.pdf', $inventarios->id) }}" class="btn btn-success ms-2">Descargar PDF</a>
        </div>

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
                <th>Fecha de verificación</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr id="producto-{{ $producto->id }}" class="{{ $producto->fecha_verificacion ? 'table-success' : '' }}">
                    <td><a href="{{ route('inventario.custom.registro_verificacion', $producto->id) }}">{{ $producto->inventario_id }}</a></td>
                    <td class="editable" data-field="ubicacion">{{ $producto->ubicacion }}</td>
                    <td class="editable" data-field="equipo">{{ $producto->equipo }}</td>
                    <td class="editable" data-field="marca">{{ $producto->marca }}</td>
                    <td class="editable" data-field="modelo">{{ $producto->modelo }}</td>
                    <td class="editable" data-field="serie">{{ $producto->serie }}</td>
                    <td class="editable" data-field="correlativo">{{ $producto->correlativo }}</td>
                    <td class="editable" data-field="activo">{{ $producto->activo }}</td>
                    <td class="editable" data-field="uso">{{ $producto->uso }}</td>
                    <td class="editable" data-field="condicion">{{ $producto->condicion }}</td>
                    <td class="editable" data-field="usuario">{{ $producto->usuario }}</td>
                    <td class="fecha-verificacion">
                        {{ $producto->fecha_verificacion ? \Carbon\Carbon::parse($producto->fecha_verificacion)->format('d/m/Y H:i') : 'No registrada' }}
                    </td>
                    <td class="align-middle p-1">
                        <div class="d-flex flex-wrap gap-1">
                            @if($producto->fecha_verificacion)
                                <button class="btn btn-success btn-sm flex-fill" disabled>Verificado</button>
                            @else
                                <button class="btn btn-success btn-sm flex-fill btn-verificar" data-id="{{ $producto->id }}">
                                    Verificar
                                </button>
                            @endif

                            <button class="btn btn-warning btn-sm btn-editar flex-fill" data-id="{{ $producto->id }}">Editar</button>
                            <button class="btn btn-primary btn-sm btn-guardar flex-fill" data-id="{{ $producto->id }}" style="display: none;">Guardar</button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


    <!-- Script de AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {

            // Activar modo edición
            $(document).on('click', '.btn-editar', function () {
                var button = $(this);
                var row = button.closest('tr');
                row.find('.editable').each(function () {
                    var cell = $(this);
                    var text = cell.text().trim();
                    var input = $('<input>').val(text).addClass('form-control w-100');
                    cell.html(input);
                });
                row.find('.btn-editar').hide();
                row.find('.btn-guardar').show();
            });

            // Guardar cambios
$(document).on('click', '.btn-guardar', function () {
    var button = $(this);
    var row = button.closest('tr');
    var productoId = button.data('id');
    var data = {};

    row.find('.editable').each(function () {
        var cell = $(this);
        var field = cell.data('field');
        var input = cell.find('input');
        var value = input.val();

        // Limpieza visual de errores anteriores
        input.removeClass('is-invalid');

        data[field] = value;
    });

    $.ajax({
        url: '/producto/' + productoId + '/editar',
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            ...data
        },
        success: function (response) {
            if (response.success) {
                row.find('.editable').each(function () {
                    var cell = $(this);
                    var field = cell.data('field');
                    cell.text(response.producto[field]);
                });

                row.find('.btn-guardar').hide();
                row.find('.btn-editar').show();
            }
        },
        error: function (xhr) {
            if (xhr.status === 422) {
                // Manejar errores de validación
                var errors = xhr.responseJSON.errors;
                row.find('.editable').each(function () {
                    var cell = $(this);
                    var field = cell.data('field');
                    var input = cell.find('input');

                    // Mostrar los errores de validación en los campos
                    if (errors[field]) {
                        input.addClass('is-invalid');
                        // Mostrar el mensaje de error en algún lugar del formulario, si es necesario
                        // Ejemplo: input.after('<small class="text-danger">' + errors[field] + '</small>');
                    }
                });
            } else {
                alert('Error al guardar los cambios.');
            }
        }
    });
});


            // Verificar producto
            $(document).on('click', '.btn-verificar', function () {
                var button = $(this);
                var productoId = button.data('id');

                $.ajax({
                    url: '/producto/' + productoId + '/verificacion-ajax', // <-- URL nueva
                    method: 'PATCH', // <-- Método nuevo
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#producto-' + productoId + ' .fecha-verificacion').text(response.fecha_verificacion);
                            button.prop('disabled', true).text(response.estado_verificacion);
                            $('#producto-' + productoId).addClass('table-success');
                        }
                    },
                    error: function () {
                        alert('Error al verificar el producto.');
                    }
                });
            });
        });
    </script>

@endsection