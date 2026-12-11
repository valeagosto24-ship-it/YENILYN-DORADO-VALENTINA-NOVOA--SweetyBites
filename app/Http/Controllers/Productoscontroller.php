<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Productoscontroller extends Controller
{
    // Muestra el catálogo de productos usando los modelos de la base de datos
    public function index(Request $request)
    {
        // Nombre de la sección
        $nombreProductos = 'DELI';

        // Obtiene todas las categorías para los botones de filtro
        $categorias = Categoria::all();

        // Lee el filtro de categoría enviado por la URL (si existe)
        $categoriaActual = $request->query('categoria');

        // Consulta los productos disponibles con su categoría y sus ingredientes
        $consulta = Producto::with(['categoria', 'ingredientes'])
            ->where('disponible', true);

        // Si el usuario eligió una categoría, filtra los productos de esa categoría
        if ($categoriaActual) {
            $consulta->where('categoria_id', $categoriaActual);
        }

        // Obtiene la lista final de productos
        $productos = $consulta->get();

        // Si el usuario inició sesión, busca su pedido pendiente para mostrar cuántos productos lleva
        $pedidoActual = null;
        if (Auth::check()) {
            $pedidoActual = Pedido::with('productos')
                ->where('user_id', Auth::id())
                ->where('estado', 'pendiente')
                ->first();
        }

        // Envía todo a la vista productos
        return view('productos', [
            'nombreProductos' => $nombreProductos,
            'categorias'      => $categorias,
            'categoriaActual' => $categoriaActual,
            'productos'       => $productos,
            'pedidoActual'    => $pedidoActual,
        ]);
    }
}
