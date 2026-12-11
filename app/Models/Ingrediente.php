<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'ingredientes';

    // Campos que se pueden guardar de forma masiva
    protected $fillable = [
        'nombre',
        'tipo',
        'es_alergeno',
        'disponible',
    ];

    // Convierte estos campos a verdadero o falso
    protected $casts = [
        'es_alergeno' => 'boolean',
        'disponible' => 'boolean',
    ];

    // Un ingrediente pertenece a muchos productos
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'ingrediente_producto', 'ingrediente_id', 'producto_id')
            ->withTimestamps();
    }
}
