<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'productos';

    // Campos que se pueden guardar de forma masiva
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'stock',
        'disponible',
        'destacado',
    ];

    // Convierte estos campos al tipo correcto
    protected $casts = [
        'precio' => 'decimal:2',
        'disponible' => 'boolean',
        'destacado' => 'boolean',
    ];

    // Un producto pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Un producto tiene muchos ingredientes
    public function ingredientes()
    {
        return $this->belongsToMany(Ingrediente::class, 'ingrediente_producto', 'producto_id', 'ingrediente_id')
            ->withTimestamps();
    }

    // Un producto puede estar en muchos pedidos
    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'pedido_producto', 'producto_id', 'pedido_id')
            ->withPivot('cantidad', 'precio_unitario')
            ->withTimestamps();
    }
}
