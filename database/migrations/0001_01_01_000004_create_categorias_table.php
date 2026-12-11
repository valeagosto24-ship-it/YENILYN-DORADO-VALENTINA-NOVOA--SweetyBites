<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla de categorías de postres
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Nombre de la categoría (ejemplo: Fríos, Chocolate)
            $table->string('nombre');
            // Descripción corta opcional
            $table->text('descripcion')->nullable();
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
