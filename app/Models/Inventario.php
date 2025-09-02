<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Inventario extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inventarios';

    public $incrementing = false; // Desactivar autoincremento para el ID
    protected $keyType = 'string'; // Definir el tipo de clave primaria como string

    protected $fillable = ['id', 'marca', 'centro_costo', 'sociedad', 'centro', 'zona'];

    protected $dates = ['deleted_at'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    // Relación para el usuario que eliminó el inventario
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Guardar automáticamente quién elimina
    protected static function booted()
    {
        static::deleting(function ($inventario) {
            if (Auth::check()) {
                $inventario->deleted_by = Auth::id(); // Registra el usuario que está eliminando
                $inventario->save();
            }
        });
    }
}


