<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{

   public function up(): void
{
    $columnas = ['nombres', 'apellidos', 'cedula', 'nacimiento'];

    foreach ($columnas as $columna) {
        if (Schema::hasColumn('users', $columna)) {
            continue;
        }

        Schema::table('users', function (Blueprint $table) use ($columna) {
            if ($columna === 'nacimiento') {
                $table->date($columna)->nullable();
            } elseif ($columna === 'cedula') {
                $table->string($columna)->nullable()->unique();
            } else {
                $table->string($columna)->nullable();
            }
        });
    }
}
};