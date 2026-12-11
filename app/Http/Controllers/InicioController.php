<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class InicioController extends Controller
{
    // Muestra la página principal con los productos destacados desde la base de datos
    public function index()
    {
        // Título opcional para el encabezado
        $nombreProyecto = '';

        // Texto descriptivo del banner principal
        $descripción = 'Postres artesanales, frescos y personalizados para cada antojo y ocasión especial.';

        // Trae hasta 3 productos destacados y disponibles junto con su categoría
        $productos = Producto::with('categoria')
            ->where('destacado', true)
            ->where('disponible', true)
            ->take(3)
            ->get();

        // Envía los datos a la vista inicio
        return view('inicio', [
            'nombreProyecto' => $nombreProyecto,
            'descripción'    => $descripción,
            'productos'      => $productos,
        ]);
    }
}
