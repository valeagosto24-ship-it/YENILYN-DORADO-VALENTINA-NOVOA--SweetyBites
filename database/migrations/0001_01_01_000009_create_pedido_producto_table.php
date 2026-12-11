<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabla intermedia entre pedidos y productos
    public function up(): void
    {
        Schema::create('pedido_producto', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Pedido relacionado
            $table->foreignId('pedido_id')->constrained('pedidos')->onDelete('cascade');
            // Producto agregado al pedido
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            // Cantidad pedida de ese producto
            $table->integer('cantidad')->default(1);
            // Precio del producto al momento de pedirlo
            $table->decimal('precio_unitario', 10, 2);
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('pedido_producto');
    }
};
