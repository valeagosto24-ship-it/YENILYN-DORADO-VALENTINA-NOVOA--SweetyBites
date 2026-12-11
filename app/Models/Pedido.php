<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'pedidos';

    // Campos que se pueden guardar de forma masiva
    protected $fillable = [
        'user_id',
        'total',
        'estado',
        'notas',
    ];

    // Convierte el total a número decimal
    protected $casts = [
        'total' => 'decimal:2',
    ];

    // Un pedido pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un pedido tiene muchos productos
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto', 'pedido_id', 'producto_id')
            ->withPivot('cantidad', 'precio_unitario')
            ->withTimestamps();
    }
}
