<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla de pedidos
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Usuario dueño del pedido
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Valor total del pedido
            $table->decimal('total', 10, 2)->default(0);
            // Estado actual del pedido (pendiente, confirmado, entregado)
            $table->string('estado')->default('pendiente');
            // Nota opcional del cliente
            $table->text('notas')->nullable();
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
