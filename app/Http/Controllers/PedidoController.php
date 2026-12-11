<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;

class PedidoController extends Controller
{
    // Muestra los pedidos del usuario que inició sesión
    public function index()
    {
        // Verifica que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('iniciosesion')
                ->with('error', 'Inicia sesión para ver tus pedidos.');
        }

        // Busca todos los pedidos del usuario con sus productos
        $pedidos = Pedido::with('productos')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Muestra la vista de pedidos
        return view('pedidos', [
            'pedidos' => $pedidos,
        ]);
    }

    // Agrega un producto al pedido pendiente del usuario
    public function agregar(Producto $producto)
    {
        // Verifica que el usuario esté autenticado antes de pedir
        if (!Auth::check()) {
            return redirect()->route('iniciosesion')
                ->with('error', 'Inicia sesión para agregar productos a tu pedido.');
        }

        // Busca un pedido pendiente del usuario o crea uno nuevo
        $pedido = Pedido::firstOrCreate(
            ['user_id' => Auth::id(), 'estado' => 'pendiente'],
            ['total' => 0]
        );

        // Revisa si el producto ya estaba en el pedido
        $productoEnPedido = $pedido->productos()
            ->where('producto_id', $producto->id)
            ->first();

        if ($productoEnPedido) {
            // Si ya estaba, suma 1 a la cantidad
            $nuevaCantidad = $productoEnPedido->pivot->cantidad + 1;
            $pedido->productos()->updateExistingPivot($producto->id, [
                'cantidad' => $nuevaCantidad,
            ]);
        } else {
            // Si es nuevo en el pedido, lo agrega con cantidad 1
            $pedido->productos()->attach($producto->id, [
                'cantidad'        => 1,
                'precio_unitario' => $producto->precio,
            ]);
        }

        // Recalcula el total del pedido sumando cada producto
        $total = 0;
        foreach ($pedido->productos()->get() as $item) {
            $total += $item->pivot->cantidad * $item->pivot->precio_unitario;
        }
        $pedido->update(['total' => $total]);

        // Vuelve atrás con un mensaje de confirmación
        return back()->with('exito', 'Producto "' . $producto->nombre . '" agregado a tu pedido.');
    }

    // Confirma un pedido pendiente
    public function confirmar(Pedido $pedido)
    {
        // Asegura que el pedido pertenezca al usuario conectado
        if (!Auth::check() || $pedido->user_id !== Auth::id()) {
            return redirect()->route('iniciosesion')
                ->with('error', 'No tienes permiso para confirmar este pedido.');
        }

        // Cambia el estado del pedido a confirmado
        $pedido->update(['estado' => 'confirmado']);

        // Vuelve a la lista de pedidos con mensaje de éxito
        return back()->with('exito', '¡Pedido #' . $pedido->id . ' confirmado con éxito!');
    }
}
