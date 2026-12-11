<?php

namespace App\Http\Controllers;

class Contactocontroller extends Controller
{
    // Muestra la página de contacto
    public function index()
    {
        // Nombre del proyecto para el encabezado
        $nombreProyecto = 'Sweety Bites';

        // Datos de contacto de la tienda
        $contact = [
            '+57 3259413204',
            'SweetyBites@gmail.com',
            'Cali,colombia',
        ];

        // Carga la vista contacto
        return view('contacto', [
            'nombreProyecto' => $nombreProyecto,
            'contact'        => $contact,
        ]);
    }
}
