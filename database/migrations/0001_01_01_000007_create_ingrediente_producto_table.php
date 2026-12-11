<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabla intermedia entre productos e ingredientes
    public function up(): void
    {
        Schema::create('ingrediente_producto', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Producto relacionado
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            // Ingrediente relacionado
            $table->foreignId('ingrediente_id')->constrained('ingredientes')->onDelete('cascade');
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('ingrediente_producto');
    }
};
