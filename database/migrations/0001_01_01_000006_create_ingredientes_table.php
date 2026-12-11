<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Crea la tabla de ingredientes
    public function up(): void
    {
        Schema::create('ingredientes', function (Blueprint $table) {
            // Identificador único
            $table->id();
            // Nombre del ingrediente
            $table->string('nombre');
            // Tipo de ingrediente (ejemplo: Base, Fruta, Topping)
            $table->string('tipo')->nullable();
            // Marca si puede causar alergia
            $table->boolean('es_alergeno')->default(false);
            // Indica si hay ingrediente disponible
            $table->boolean('disponible')->default(true);
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    // Elimina la tabla si se revierte
    public function down(): void
    {
        Schema::dropIfExists('ingredientes');
    }
};
