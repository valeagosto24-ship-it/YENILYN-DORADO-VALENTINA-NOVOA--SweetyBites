@extends('layout.app')
@section('titulo', 'Mis pedidos')
@section('contenido')

<section>
    {{-- Título de la sección --}}
    <div class="titulos">
        <h3>Tu compra</h3>
        <h2>Mis pedidos</h2>
    </div>

    {{-- Mensajes de confirmación --}}
    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    {{-- Lista de pedidos del usuario --}}
    <div class="pedidos-contenedor">
        @forelse ($pedidos as $pedido)
            <div class="pedido-tarjeta">
                <h3>Pedido #{{ $pedido->id }} - Estado: {{ ucfirst($pedido->estado) }}</h3>

                {{-- Productos dentro del pedido --}}
                <ul class="ingredientes-lista">
                    @foreach ($pedido->productos as $producto)
                        <li>
                            {{ $producto->nombre }}
                            x {{ $producto->pivot->cantidad }}
                            — ${{ number_format($producto->pivot->precio_unitario * $producto->pivot->cantidad, 0, ',', '.') }}
                        </li>
                    @endforeach
                </ul>

                {{-- Total del pedido --}}
                <p class="producto-precio">
                    <strong>Total:</strong> ${{ number_format($pedido->total, 0, ',', '.') }}
                </p>

                {{-- Botón para confirmar si el pedido sigue pendiente --}}
                @if ($pedido->estado === 'pendiente')
                    <form method="POST" action="{{ route('pedidos.confirmar', $pedido->id) }}">
                        @csrf
                        <button type="submit">Confirmar pedido</button>
                    </form>
                @endif
            </div>
        @empty
            {{-- Mensaje si aún no tiene pedidos --}}
            <p class="resumen-pedido">
                Aún no tienes pedidos. <a href="{{ route('productos') }}">Explorar productos</a>
            </p>
        @endforelse
    </div>
</section>

@endsection
