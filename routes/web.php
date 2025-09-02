<?php

use App\Models\Producto;
use App\Models\Inventario;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\EliminadoController;
use App\Http\Controllers\OcultoController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Redirigir a login por defecto
Route::get('/', function () {
    return redirect()->route('login');
});

// Vista directa para restablecer contraseña
Route::get('/reset-password-directo', function () {
    return view('auth.reset-direct');
})->name('password.reset.direct');

// Acción que procesa el restablecimiento
Route::post('/reset-password-directo', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = \App\Models\User::where('email', $request->email)->first();

    if ($user) {
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->route('login')->with('status', 'Contraseña restablecida exitosamente.');
    }

    return back()->withErrors(['email' => 'El correo no está registrado.']);
})->name('password.reset.direct.submit');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    
    // Vista principal de inventario
    Route::get('/inventario', function () {
        return view('inventario.index'); 
    })->name('inventario.index');

    // Recursos de Inventario y Producto (CRUD)
    Route::resource('inventario', InventarioController::class)->names([
        'index' => 'inventario.custom.index',
        'create' => 'inventario.custom.create',
        'store' => 'inventario.custom.store',
        'show' => 'inventario.custom.show',
        'edit' => 'inventario.custom.edit',
        'update' => 'inventario.custom.update',
        'destroy' => 'inventario.custom.destroy',
    ]);
    
    Route::resource('producto', ProductoController::class)->names([
        'index' => 'producto.custom.index',
        'create' => 'producto.custom.create',
        'store' => 'producto.custom.store',
        'show' => 'producto.custom.show',
        'edit' => 'producto.custom.edit',
        'update' => 'producto.custom.update',
        'destroy' => 'producto.custom.destroy',
    ]);
    
    Route::resource('eliminado', EliminadoController::class)->names([
        'index' => 'eliminado.custom.index',
        'create' => 'eliminado.custom.create',
        'store' => 'eliminado.custom.store',
        'show' => 'eliminado.custom.show',
        'edit' => 'eliminado.custom.edit',
        'update' => 'eliminado.custom.update',
        'destroy' => 'eliminado.custom.destroy',
    ]);
    
    Route::resource('oculto', OcultoController::class)->names([
        'index' => 'oculto.custom.index',
        'create' => 'oculto.custom.create',
        'store' => 'oculto.custom.store',
        'show' => 'oculto.custom.show',
        'edit' => 'oculto.custom.edit',
        'update' => 'oculto.custom.update',
        'destroy' => 'oculto.custom.destroy',
    ]);
    

    // Rutas adicionales protegidas
    Route::get('/inventario/{id}', [InventarioController::class, 'show'])->name('inventario.custom.show');
    Route::get('/inventario/{id}/verificacion', [InventarioController::class, 'verificacion'])->name('inventario.custom.verificacion');
    Route::post('/inventario/upload', [InventarioController::class, 'upload'])->name('inventario.custom.upload');
    // Eliminada la ruta duplicada
    // Route::post('/producto/{id}/verificar', [InventarioController::class, 'verificarProducto']);
    Route::post('/producto/{id}/verificar', [InventarioController::class, 'verificar'])->name('producto.custom.verificar');
    Route::get('/inventario/{id}/quitarColorVerde', [InventarioController::class, 'quitarColorVerde'])->name('inventario.custom.quitarColorVerde');
    Route::get('/inventario/{id}/registro_verificacion', [InventarioController::class, 'registroVerificacion'])->name('inventario.custom.registro_verificacion');
    Route::post('/producto/{id}/ocultar', [InventarioController::class, 'ocultarProducto'])->name('producto.custom.ocultar');
    Route::post('/producto/{id}/restaurar', [InventarioController::class, 'restaurarProducto'])->name('producto.custom.restaurar');
    
    // Restaurar un inventario eliminado
    Route::post('/inventario/{id}/restore', [InventarioController::class, 'restore'])->name('inventario.custom.restore');

    // Eliminar un inventario (soft delete)
    Route::delete('/inventario/{id}', [InventarioController::class, 'destroy'])->name('inventario.custom.destroy');
    
    Route::get('inventarios/{inventarioId}/report', [InventarioController::class, 'generateReport'])->name('inventario.custom.report');

    Route::get('/inventario/{id}/pdf', [InventarioController::class, 'generateReport'])->name('inventario.custom.pdf');

    Route::get('/inventario/{id}/export-excel', [InventarioController::class, 'exportToExcel'])->name('inventario.custom.export.excel');
    
    Route::get('/inventarios/{inventario}/import', [InventarioController::class, 'showImportForm'])->name('producto.import.form');
    Route::post('/inventarios/{inventario}/import', [InventarioController::class, 'importProducts'])
    ->name('inventario.import');

    Route::patch('/producto/{id}/verificacion-ajax', [InventarioController::class, 'verificarProducto'])->name('producto.custom.verificarAjax');

    Route::post('/producto/{id}/editar', [ProductoController::class, 'updateVerificar'])->name('producto.update');
    
    Route::post('/inventario/generar-super-buscador', [InventarioController::class, 'generateSuperBuscadorReport'])->name('inventario.superbuscador.pdf');

    




});
// Mostrar formulario para solicitar enlace
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

// Enviar enlace
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Mostrar formulario para restablecer (con token)
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

// Enviar nuevo password
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Rutas de autenticación
Auth::routes();

// Página de inicio después del login
Route::get('/home', function () {
    return auth()->check() ? redirect()->route('inventario.custom.index') : redirect()->route('login');
})->name('home');






