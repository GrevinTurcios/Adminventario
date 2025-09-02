<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Inventario;
class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    protected function create()
    {
        $productos = Producto::all();
        return view("producto.create", compact("productos"));
    }

    /**
     * Store a newly created resource in storage.
     */
    protected function store(Request $request)
{
    $request->validate([
        'inventario_id' => 'required|exists:inventarios,id',
        'ubicacion' => 'required|string|max:255',
        'equipo' => 'required|string|max:255',
        'marca' => 'required|string|max:255',
        'modelo' => 'required|string|max:255',
        'serie' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) {
                if ($value !== 'N/A') {
                    if (Producto::where('serie', $value)->exists()) {
                        $fail('La serie ingresada ya está en uso por un equipo activo.');
                    } elseif (Producto::onlyTrashed()->where('serie', $value)->exists()) {
                        $fail('La serie ingresada ya está en uso por un equipo que fue eliminado.');
                    }
                }
            }
        ],
        'correlativo' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) {
                if ($value !== 'N/A') {
                    if (Producto::where('correlativo', $value)->exists()) {
                        $fail('El correlativo ingresado ya está registrado por un equipo activo.');
                    } elseif (Producto::onlyTrashed()->where('correlativo', $value)->exists()) {
                        $fail('El correlativo ingresado ya está registrado por un equipo que fue eliminado.');
                    }
                }
            }
        ],
        'activo' => 'required|string|max:255',
        'uso' => 'required|string|max:255',
        'condicion' => 'required|string|max:255',
        'usuario' => 'required|string|max:255'
    ]);

    Producto::create($request->all());

    return redirect()->route('inventario.custom.show', $request->inventario_id)
        ->with('success', 'Producto agregado exitosamente.');
}





    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Controlador
    protected function edit($id)
{
    $productos = Producto::findOrFail($id);
    $todosLosInventarios = Inventario::all();

    return view('producto.edit', [
        'productos' => $productos,
        'todosLosInventarios' => $todosLosInventarios,
    ]);
}




    /**
     * Update the specified resource in storage.
     */
    protected function update(Request $request, string $id)
{
    $producto = Producto::findOrFail($id);

    $request->validate([
        'inventario_id' => 'required|exists:inventarios,id',
        'ubicacion' => 'required|string|max:255',
        'equipo' => 'required|string|max:255',
        'marca' => 'required|string|max:255',
        'modelo' => 'required|string|max:255',
        'serie' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) {
                if ($value !== 'N/A') {
                    if (Producto::where('serie', $value)->exists()) {
                        $fail('La serie ingresada ya está en uso por un equipo activo.');
                    } elseif (Producto::onlyTrashed()->where('serie', $value)->exists()) {
                        $fail('La serie ingresada ya está en uso por un equipo que fue eliminado.');
                    }
                }
            }
        ],
        'correlativo' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) {
                if ($value !== 'N/A') {
                    if (Producto::where('correlativo', $value)->exists()) {
                        $fail('El correlativo ingresado ya está registrado por un equipo activo.');
                    } elseif (Producto::onlyTrashed()->where('correlativo', $value)->exists()) {
                        $fail('El correlativo ingresado ya está registrado por un equipo que fue eliminado.');
                    }
                }
            }
        ],
        'activo' => 'required|string|max:255',
        'uso' => 'required|string|max:255',
        'condicion' => 'required|string|max:255',
        'usuario' => 'required|string|max:255',
    ]);

    $inventarioAnterior = $producto->inventario_id;

    $producto->update($request->all());

    // Si el inventario cambió, redirigir al nuevo
    $nuevoInventario = $producto->inventario_id;

    return redirect()->route('inventario.custom.show', ['id' => $nuevoInventario])
        ->with('success', $inventarioAnterior !== $nuevoInventario
            ? 'Producto actualizado y trasladado a otro inventario.'
            : 'Producto actualizado correctamente.');
}

//---------------------------

public function updateVerificar(Request $request, string $id)
{
    // Buscar el producto por ID
    $producto = Producto::findOrFail($id);

    // Validaciones
    $validated = $request->validate([
        'ubicacion' => 'required|string|max:255',
        'equipo' => 'required|string|max:255',
        'marca' => 'required|string|max:255',
        'modelo' => 'required|string|max:255',
        'serie' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) use ($id) {
                if ($value !== 'N/A' && Producto::where('serie', $value)->where('id', '!=', $id)->exists()) {
                    $fail('La serie ingresada ya está en uso por otro producto.');
                }
            }
        ],
        'correlativo' => [
            'required', 'string', 'max:255',
            function ($attribute, $value, $fail) use ($id) {
                if ($value !== 'N/A' && Producto::where('correlativo', $value)->where('id', '!=', $id)->exists()) {
                    $fail('El correlativo ingresado ya está registrado.');
                }
            }
        ],
        'activo' => 'required|string|max:255',
        'uso' => 'required|string|max:255',
        'condicion' => 'required|string|max:255',
        'usuario' => 'required|string|max:255',
    ]);

    // Si las validaciones pasan, actualizamos el producto
    $producto->update([
        'ubicacion' => $request->input('ubicacion'),
        'equipo' => $request->input('equipo'),
        'marca' => $request->input('marca'),
        'modelo' => $request->input('modelo'),
        'serie' => $request->input('serie'),
        'correlativo' => $request->input('correlativo'),
        'activo' => $request->input('activo'),
        'uso' => $request->input('uso'),
        'condicion' => $request->input('condicion'),
        'usuario' => $request->input('usuario'),
    ]);

    // Respuesta exitosa en JSON
    return response()->json([
        'success' => true,
        'producto' => $producto
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
