<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\Verificacion;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Mpdf\Output\Destination;
use PhpOffice\PhpSpreadsheet\IOFactory;




class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
/**--------Metodos en la vista /inventario/index.blade.php--------------------------------------------------------------------------------------------------------- */  
protected function index(Request $request)
{
    $buscar = $request->input('buscar');
    $super = $request->input('super', 0);

    if ($super) {
        // SUPER BUSCADOR
        $productos = Producto::with('inventario')
            ->where(function($query) use ($buscar) {
                $query->where('ubicacion', 'like', "%$buscar%")
                    ->orWhere('equipo', 'like', "%$buscar%")
                    ->orWhere('marca', 'like', "%$buscar%")
                    ->orWhere('modelo', 'like', "%$buscar%")
                    ->orWhere('serie', 'like', "%$buscar%")
                    ->orWhere('correlativo', 'like', "%$buscar%")
                    ->orWhere('activo', 'like', "%$buscar%")
                    ->orWhere('uso', 'like', "%$buscar%")
                    ->orWhere('condicion', 'like', "%$buscar%")
                    ->orWhere('usuario', 'like', "%$buscar%");
            })
            ->get();

        return view('inventario.index', compact('productos', 'super', 'buscar'));
    } else {
        // BÚSQUEDA NORMAL (Inventarios)
        $inventarios = Inventario::with('productos')
            ->where(function($query) use ($buscar) {
                $query->where('id', 'like', "%$buscar%")
                    ->orWhere('marca', 'like', "%$buscar%")
                    ->orWhere('centro_costo', 'like', "%$buscar%")
                    ->orWhere('sociedad', 'like', "%$buscar%")
                    ->orWhere('centro', 'like', "%$buscar%")
                    ->orWhere('zona', 'like', "%$buscar%");
            })
            ->get();

        return view('inventario.index', compact('inventarios', 'super', 'buscar'));
    }
}

protected function generateSuperBuscadorReport(Request $request)
{
    $buscar = $request->input('buscar');

    $productos = Producto::with('inventario')
        ->where(function($query) use ($buscar) {
            $query->where('marca', 'like', "%$buscar%")
                  ->orWhere('ubicacion', 'like', "%$buscar%")
                  ->orWhere('equipo', 'like', "%$buscar%")
                  ->orWhere('modelo', 'like', "%$buscar%")
                  ->orWhere('serie', 'like', "%$buscar%")
                  ->orWhere('correlativo', 'like', "%$buscar%")
                  ->orWhere('activo', 'like', "%$buscar%")
                  ->orWhere('uso', 'like', "%$buscar%")
                  ->orWhere('condicion', 'like', "%$buscar%")
                  ->orWhere('usuario', 'like', "%$buscar%");
                  // Quitar 'codigo', 'marca_producto', 'sociedad', 'centro', 'zona' si no existen
        })
        ->get();

    $html = view('inventario.superbuscador_report', compact('productos', 'buscar'))->render();

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4-L', // Horizontal
        'margin_top' => 15,
        'margin_bottom' => 15,
        'margin_left' => 10,
        'margin_right' => 10
    ]);

    $mpdf->WriteHTML($html);

    return response()->streamDownload(
        fn() => print($mpdf->Output('', Destination::STRING_RETURN)),
        'Reporte_'.$buscar.'_'.now()->toDateString().'.pdf'
    );
    
}

/**--------Metodos en la vista /inventario/create.blade.php--------------------------------------------------------------------------------------------------------- */
    protected function create()
    {
        $inventarios = Inventario::all(); // Obtiene todos los inventarios
        return view('inventario.create', compact('inventarios'));
    }
/**----------------------------------------------------------------------------------------------------------------- */
    protected function store(Request $request)
{
    $request->validate([
        'id' => 'required|string|max:10|unique:inventarios,id',
        'marca' => 'required|string|max:255',
        'centro_costo' => 'required|string|max:255',
        'sociedad' => 'required|integer|min:0',
        'centro' => 'required|integer|min:0',
        'zona' => 'required|string|max:255',
    ]);

    Inventario::create([
        'id' => $request->id,
        'marca' => $request->marca,
        'centro_costo' => $request->centro_costo,
        'sociedad' => $request->sociedad,
        'centro' => $request->centro,
        'zona' => $request->zona,
    ]);

    return redirect()->route('inventario.custom.index')->with('success', 'Inventario agregado exitosamente.');
}
/**--------Metodos en la vista /inventario/edit.blade.php--------------------------------------------------------------------------------------------------------- */
protected function edit(string $id)
    {
        $inventarios = Inventario::findOrFail($id);
        return view('inventario.edit', compact('inventarios'));
    }
/**----------------------------------------------------------------------------------------------------------------- */
    protected function update(Request $request, string $id)
    {
        $inventarios = Inventario::findOrFail($id);  // Encuentra el inventario por su ID
    
        // Validar los datos, asegurando que el precio y el stock sean válidos
        $request->validate([
            'marca' => 'required|string|max:255',
            'centro_costo' => 'required|string|max:255',
            'sociedad' => 'required|integer|min:0',
            'centro' => 'required|integer|min:0',
            'zona' => 'required|string|max:255',
        ]);
        // Actualiza el inventario con los nuevos valores
        $inventarios->update([  // Debes usar $inventarios->update() en lugar de $inventarios::update()
            'marca' => $request->marca,
            'centro_costo' => $request->centro_costo,
            'sociedad' => $request->sociedad,
            'centro' => $request->centro,
            'zona' => $request->zona,
        ]);
    
        // Redireccionar con mensaje de éxito
        return redirect()->route('inventario.custom.index')->with('success', 'Inventario actualizado correctamente.');
    }
/**--------Metodos en la vista /eliminado/index.blade.php--------------------------------------------------------------------------------------------------------- */
    protected function destroy(string $id)
    {
        $inventario = Inventario::findOrFail($id);
        $inventario->delete(); // Soft delete
    
        return redirect()->route('inventario.custom.index')->with('success', 'Inventario eliminado correctamente.');
    }   

    protected function restore($id)
    {
        $inventarios = Inventario::withTrashed()->findOrFail($id);
        $inventarios->restore();

        return redirect()->route('inventario.custom.index')->with('success', 'Inventario restaurado correctamente.');
    }   

/**--------Metodos en la vista /inventario/show.blade.php--------------------------------------------------------------------------------------------------------- */
    protected function show($id, Request $request)
{
    // Obtener el inventario junto con los productos asociados
    $inventarios = Inventario::with('productos')->findOrFail($id);
    
    // Iniciar la consulta de productos
    $query = $inventarios->productos();

    // Si hay un término de búsqueda, filtra los resultados
    if ($request->filled('buscar')) {
        $search = $request->input('buscar'); // Obtiene el valor del campo de búsqueda
        $query->where(function ($q) use ($search) {
            $q->where('ubicacion', 'LIKE', "%{$search}%")
              ->orWhere('equipo', 'LIKE', "%{$search}%")
              ->orWhere('marca', 'LIKE', "%{$search}%")
              ->orWhere('modelo', 'LIKE', "%{$search}%")
              ->orWhere('serie', 'LIKE', "%{$search}%")
              ->orWhere('correlativo', 'LIKE', "%{$search}%")
              ->orWhere('activo', 'LIKE', "%{$search}%")
              ->orWhere('uso', 'LIKE', "%{$search}%")
              ->orWhere('condicion', 'LIKE', "%{$search}%")
              ->orWhere('usuario', 'LIKE', "%{$search}%");
        });
    }

    // Obtener los productos filtrados o todos si no hay búsqueda
    $productos = $query->get();

    // Retornar la vista con el inventario y los productos filtrados
    return view('inventario.show', compact('inventarios', 'productos'));
    
}  
/**--------Metodos en la vista /oculto/index.blade.php--------------------------------------------------------------------------------------------------------- */
protected function ocultarProducto($id)
{
    $producto = Producto::findOrFail($id);
    $producto->delete(); 
    return redirect()->back()->with('success', 'equipo eliminado exitosamente.');
}

protected function restaurarProducto($id)
{
    $producto = Producto::onlyTrashed()->findOrFail($id);

    // Verificar si ya existe un producto activo con el mismo serie o el mismo correlativo
    $existe = Producto::where(function ($query) use ($producto) {
                    $query->where('serie', $producto->serie)
                          ->orWhere('correlativo', $producto->correlativo);
                })
                ->whereNull('deleted_at')
                ->exists();

    if ($existe) {
        return redirect()->back()->with('error', 'No se puede restaurar el equipo porque ya existe otro equipo activo con la misma serie o correlativo.');
    }

    // Restaurar si no hay conflicto
    $producto->restore();

    return redirect()->route('inventario.custom.show', $producto->inventario_id)
                     ->with('success', 'Equipo restaurado correctamente.');
}

/**--------Metodos en la vista /Inventario/import.blade.php--------------------------------------------------------------------------------------------------------- */
    public function showImportForm($inventarioId)
    {
        $inventario = Inventario::findOrFail($inventarioId);
        return view('inventario.import', compact('inventario'));
    }

    public function importProducts(Request $request, $inventarioId)
    {
    $request->validate([
        'excel' => 'required|file|mimes:xlsx,xls,csv',
    ]);

    $inventario = Inventario::findOrFail($inventarioId);

    // Verificar si el inventario ya tiene productos
    if ($inventario->productos()->count() > 0) {
        return redirect()->back()->with('error', 'El inventario ya contiene productos. Debe estar vacío para poder importar.');
    }

    $file = $request->file('excel');
    $spreadsheet = IOFactory::load($file->getRealPath());
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray(null, true, true, true);

    $requiredColumns = [
        'ubicacion', 'equipo', 'marca', 'modelo', 'serie',
        'correlativo', 'activo', 'uso', 'condicion', 'usuario'
    ];

    $headerRow = null;
    $startIndex = 0;

    foreach ($rows as $index => $row) {
        $normalized = array_map(function ($value) {
            $value = trim($value);
            $value = mb_strtolower($value);
            $value = str_replace(['á','é','í','ó','ú'], ['a','e','i','o','u'], $value);
            $value = preg_replace('/\s+/', ' ', $value);
            return $value;
        }, $row);

        if (count(array_intersect($requiredColumns, $normalized)) >= count($requiredColumns)) {
            $headerRow = $normalized;
            $startIndex = $index + 1;
            break;
        }
    }

    if (!$headerRow) {
        return redirect()->back()->with('error', 'No se encontró una fila válida de encabezados.');
    }

    $importCount = 0;

    for ($i = $startIndex; $i < count($rows); $i++) {
        $row = $rows[$i];
        $data = array_combine($headerRow, array_values($row));

        if (empty($data['equipo'])) {
            continue;
        }

        Producto::create([
            'inventario_id' => $inventario->id,
            'ubicacion'     => $data['ubicacion'] ?? 'N/A',
            'equipo'        => $data['equipo'] ?? 'N/A',
            'marca'         => $data['marca'] ?? 'N/A',
            'modelo'        => $data['modelo'] ?? 'N/A',
            'serie'         => $data['serie'] ?? 'N/A',
            'correlativo'   => $data['correlativo'] ?? 'N/A',
            'activo'        => $data['activo'] ?? 'N/A',
            'uso'           => $data['uso'] ?? 'N/A',
            'condicion'     => $data['condicion'] ?? 'N/A',
            'usuario'       => $data['usuario'] ?? 'N/A',
        ]);

        $importCount++;
    }

    return redirect()->route('inventario.custom.show', $inventario->id)
                     ->with('success', "Se importaron {$importCount} productos para el inventario {$inventario->centro_costo}.");
}
/**----------------------------------------------------------------------------------------------------------------- */

/**----------------------------------------------------------------------------------------------------------------- */

protected function verificacion($id, Request $request)
{
    $inventarios = Inventario::with('productos')->findOrFail($id);

    // Iniciar la consulta sobre la tabla Producto
    $query = Producto::where('inventario_id', $id);

    if ($request->filled('buscar')) {
        $search = $request->input('buscar');
    
        $query->where(function ($q) use ($search) {
            $q->where('ubicacion', 'LIKE', "%{$search}%")
              ->orWhere('equipo', 'LIKE', "%{$search}%")
              ->orWhere('marca', 'LIKE', "%{$search}%")
              ->orWhere('modelo', 'LIKE', "%{$search}%")
              ->orWhere('serie', 'LIKE', "%{$search}%")
              ->orWhere('correlativo', 'LIKE', "%{$search}%")
              ->orWhere('activo', 'LIKE', "%{$search}%")
              ->orWhere('uso', 'LIKE', "%{$search}%")
              ->orWhere('condicion', 'LIKE', "%{$search}%")
              ->orWhere('usuario', 'LIKE', "%{$search}%");
    
            // Agregar esta condición dentro del mismo bloque para que esté anidada correctamente
            if ($search === 'No registrada') {
                $q->orWhereNull('fecha_verificacion');
            } else {
                $q->orWhere('fecha_verificacion', 'LIKE', "%{$search}%");
            }
        });
    }

    $productos = $query->get();

    return view('inventario.verificacion', compact('inventarios', 'productos'));
}
/**----------------------------------------------------------------------------------------------------------------- */
protected function registroVerificacion($productoId)
{
    $producto = Producto::findOrFail($productoId);
    $verificaciones = Verificacion::where('producto_id', $productoId)->get();

    return view('inventario.registro_verificacion', compact('producto', 'verificaciones'));
}



/**----------------------------------------------------------------------------------------------------------------- */

// Método para quitar el color verde de todas las filas
protected function quitarColorVerde($id)
{
    // Buscar los productos en el inventario especificado
    $productos = Producto::where('inventario_id', $id)->get();

    // Eliminar la fecha de verificación de todos los productos
    foreach ($productos as $producto) {
        $producto->fecha_verificacion = null;
        $producto->save();
    }

    // Redirigir de nuevo a la página de verificación
    return redirect()->route('inventario.custom.verificacion', $id);
}



/**----------------------------------------------------------------------------------------------------------------- */



// Método para verificar el producto

protected function verificarProducto($id)
{
    $producto = Producto::findOrFail($id);
    
    // Actualizar la fecha de verificación en el producto
    $producto->fecha_verificacion = now();
    $producto->save();

    $usuario = Auth::user();

    Verificacion::create([
    'producto_id' => $producto->id,
    'equipo' => $producto->equipo,
    'fecha_verificacion' => now(),
    'user_id' => $usuario->id,
]);


    // Si la solicitud es AJAX, devolvemos la nueva fecha de verificación y un estado para la verificación
    if (request()->ajax()) {
        return response()->json([
            'success' => true,
            'fecha_verificacion' => $producto->fecha_verificacion->format('d/m/Y H:i'), // Fecha formateada
            'estado_verificacion' => 'Verificado' // Cambiar a "Verificado" para mostrar en el botón
        ]);
    }

    // Si no es una solicitud AJAX, redirigimos a la página de verificación
    return redirect()->back();
}


protected function verificar($productoId)
{
    $producto = Producto::findOrFail($productoId);
    $usuario = Auth::user();

    Log::info("Guardando verificación para el producto: ", [
        'id' => $producto->id,
        'usuario' => $usuario->id
    ]);

    try {
        $verificacion = Verificacion::create([
            'producto_id' => $producto->id,
            'equipo' => $producto->equipo, // Asegurar que se guarde el equipo
            'fecha_verificacion' => now(),
            'user_id' => $usuario->id,
        ]);

        Log::info("✅ Verificación guardada: ", ['data' => $verificacion]);

        // Actualizar la fecha de verificación en el producto
        $producto->fecha_verificacion = now();
        $producto->save();
    } catch (\Exception $e) {
        Log::error("❌ Error al guardar verificación: " . $e->getMessage());
    }

    return redirect()->route('inventario.custom.verificacion', $producto->inventario_id);
}

/**----------------------------------------------------------------------------------------------------------------- */



/**----------------------------------------------------------------------------------------------------------------- */
public function delete()
{
    
}


/**----------------------------------------------------------------------------------------------------------------- */


    /**
     * Show the form for creating a new resource.
     */
    
/**----------------------------------------------------------------------------------------------------------------- */
    /**
     * Store a newly created resource in storage.
     */
    
/**----------------------------------------------------------------------------------------------------------------- */
    /**
     * Display the specified resource.
     */
    

/**----------------------------------------------------------------------------------------------------------------- */
    /**
     * Show the form for editing the specified resource.
     */
    
/**----------------------------------------------------------------------------------------------------------------- */
    /**
     * Update the specified resource in storage.
     */
    public function upload(Request $request)
    {
        
    }
/**----------------------------------------------------------------------------------------------------------------- */
    /**
     * Remove the specified resource from storage.
     */
    
/**----------------------------------------------------------------------------------------------------------------- */
    
    /**
     * Remove the specified resource from storage.
     */
   

/**----------------------------------------------------------------------------------------------------------------- */



/**----------------------------------------------------------------------------------------------------------------- */
protected function generateReport($inventarioId)
{
    $inventario = Inventario::findOrFail($inventarioId);
    $productos = $inventario->productos;

    // Renderizar la vista como HTML
    $html = view('inventario.report', compact('inventario', 'productos'))->render();

    // Configurar PDF con mPDF
    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_top' => 15,
        'margin_bottom' => 15,
        'margin_left' => 10,
        'margin_right' => 10
    ]);

    // Agregar HTML al PDF
    $mpdf->WriteHTML($html);

    // Descargar el PDF
    return response()->streamDownload(
        fn() => print($mpdf->Output('', Destination::STRING_RETURN)),
        'reporte_'.$inventario->id.'_'.$inventario->centro_costo.'.pdf'
    );
}

/**----------------------------------------------------------------------------------------------------------------- */
protected function exportToExcel($inventarioId)
{
    $inventarios = Inventario::findOrFail($inventarioId);
    $productos = Producto::where('inventario_id', $inventarioId)->get();
    
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // 🔹 Ocultar líneas de cuadrícula
    $sheet->setShowGridlines(false);

    // 🔹 Insertar logo en la celda A1
    $logo = new Drawing();
    $logo->setPath(resource_path('imagenes/LogoCorporacionLadylee.jpg'));
    $logo->setHeight(100);
    $logo->setCoordinates('A1');
    $logo->setWorksheet($sheet);

    // 🔹 Insertar información de encabezado
    $sheet->setCellValue('B2', 'Tecnología e Información');
    $sheet->setCellValue('B3', 'Infraestructura TI');
    $sheet->setCellValue('B4', "Inventario Equipo {$inventarios->centro_costo}");
    $sheet->setCellValue('B5', "Fecha Actualizado: " . now()->format('d/m/Y'));

    // 🔹 Encabezados de la tabla (Empiezan en fila 7)
    $headers = ['Centro de Costo', 'Ubicación', 'Equipo', 'Marca', 'Modelo', 'Serie', 'Correlativo', 'Activo', 'Uso', 'Condición', 'Usuario'];
    $columns = range('A', 'K'); // Se ajusta hasta 'K' ya que quitaste 'Compañía'

    foreach ($columns as $index => $column) {
        $sheet->setCellValue("{$column}7", $headers[$index]);
    }

    // 🔹 Aplicar bordes y estilos a los encabezados
    $borderStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000'],
            ],
        ],
        'font' => ['bold' => true],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
            'wrapText' => true,
        ],
    ];
    $sheet->getStyle("A7:K7")->applyFromArray($borderStyle);

    // 🔹 Insertar datos de productos con bordes
    $row = 8;
    foreach ($productos as $producto) {
        $sheet->setCellValue("A{$row}", $producto->inventario_id);
        $sheet->setCellValue("B{$row}", $producto->ubicacion);
        $sheet->setCellValue("C{$row}", $producto->equipo);
        $sheet->setCellValue("D{$row}", $producto->marca);
        $sheet->setCellValue("E{$row}", $producto->modelo);
        $sheet->setCellValue("F{$row}", $producto->serie);
        $sheet->setCellValue("G{$row}", $producto->correlativo);
        $sheet->setCellValue("H{$row}", $producto->activo);
        $sheet->setCellValue("I{$row}", $producto->uso);
        $sheet->setCellValue("J{$row}", $producto->condicion);
        $sheet->setCellValue("K{$row}", $producto->usuario);

        // 🔹 Aplicar bordes a cada fila con datos
        $sheet->getStyle("A{$row}:K{$row}")->applyFromArray($borderStyle);

        // 🔹 Ajustar altura de la fila automáticamente
        $sheet->getRowDimension($row)->setRowHeight(-1);

        $row++;
    }

    // 🔹 Autoajustar ancho de columnas al contenido
    foreach ($columns as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    // 🔹 Preparar para descargar el archivo Excel
    $writer = new Xlsx($spreadsheet);
    $response = new StreamedResponse(function () use ($writer) {
        $writer->save('php://output');
    });

    $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    $response->headers->set('Content-Disposition', 'attachment; filename="inventario_'.$inventarios->id.'_'.$inventarios->centro_costo.'.xlsx"');

    return $response;
}

}
/**----------------------------------------------------------------------------------------------------------------- */
