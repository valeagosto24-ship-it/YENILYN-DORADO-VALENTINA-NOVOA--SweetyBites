<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla de productos
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Relación con la categoría del producto
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            // Nombre del postre
            $table->string('nombre');
            // Descripción del postre
            $table->text('descripcion')->nullable();
            // Precio del producto
            $table->decimal('precio', 10, 2);
            // Ruta de la imagen en public/Images
            $table->string('imagen')->nullable();
            // Cantidad disponible
            $table->integer('stock')->default(0);
            // Indica si está disponible para la venta
            $table->boolean('disponible')->default(true);
            // Indica si aparece en destacados del inicio
            $table->boolean('destacado')->default(false);
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
