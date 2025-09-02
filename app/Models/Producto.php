<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Agregamos SoftDeletes
use Illuminate\Support\Facades\Auth;

class Producto extends Model
{
    use HasFactory, SoftDeletes; // Usamos SoftDeletes

    protected $table = 'productos';

    protected $fillable = [
        'inventario_id', 
        'ubicacion', 
        'equipo', 
        'marca', 
        'modelo', 
        'serie',
        'correlativo',
        'activo',
        'uso',
        'condicion', 
        'usuario'
    ];

    // Definimos que deleted_at es una fecha
    protected $dates = ['deleted_at'];

    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    // Relación para saber quién eliminó el producto
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Guardar automáticamente quién elimina
    protected static function booted()
    {
        static::deleting(function ($producto) {
            if (Auth::check()) {
                $producto->deleted_by = Auth::id();
                $producto->save();
            }
        });
    }
}
