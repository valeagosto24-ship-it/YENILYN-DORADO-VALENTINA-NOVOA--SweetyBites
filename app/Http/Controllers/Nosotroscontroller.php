<?php

namespace App\Http\Controllers;

class Nosotroscontroller extends Controller
{
    // Muestra la página sobre nosotros
    public function index()
    {
        // Nombre del proyecto para el encabezado
        $nombreProyecto = 'Sweety Bites';

        // Descripción adicional opcional
        $descripción = '';

        // Carga la vista nosotros en minúsculas para coincidir exactamente con el archivo
        return view('nosotros', [
            'nombreProyecto' => $nombreProyecto,
            'descripción'    => $descripción,
        ]);
    }
}
