<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Agrega los campos del registro a la tabla users
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nombres del usuario
            $table->string('nombres')->nullable()->after('name');
            // Apellidos del usuario
            $table->string('apellidos')->nullable()->after('nombres');
            // Cédula única para iniciar sesión
            $table->string('cedula')->unique()->nullable()->after('apellidos');
            // Fecha de nacimiento
            $table->date('nacimiento')->nullable()->after('cedula');
        });
    }

    // Quita los campos agregados si se revierte la migración
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nombres', 'apellidos', 'cedula', 'nacimiento']);
        });
    }
};
