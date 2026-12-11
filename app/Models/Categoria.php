<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'categorias';

    // Campos que se pueden guardar de forma masiva
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}
