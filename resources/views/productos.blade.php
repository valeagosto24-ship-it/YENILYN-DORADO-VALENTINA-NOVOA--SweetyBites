@extends('layout.app')
@section('titulo', 'productos')
@section('contenido')
<section>
    {{-- Encabezado de la página de productos --}}
    <div class="titulos">
        <h3>Nuestro menú</h3>
        <h2>Todos nuestros productos</h2>
    </div>

    {{-- Mensaje cuando se agrega un producto al pedido --}}
    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    {{-- Resumen rápido si el usuario tiene un pedido pendiente --}}
    @if ($pedidoActual && $pedidoActual->productos->count() > 0)
        <p class="resumen-pedido">
            Tienes {{ $pedidoActual->productos->sum('pivot.cantidad') }} producto(s) en tu pedido actual.
            <a href="{{ route('pedidos') }}">Ver mi pedido</a>
        </p>
    @endif

    {{-- Botones para filtrar productos por categoría --}}
    <div class="modulos">
        <div class="filtros">
            <a href="{{ route('productos') }}" class="{{ !$categoriaActual ? 'filtro-activo' : '' }}">
                Todos
            </a>
            @foreach ($categorias as $categoria)
                <a href="{{ route('productos', ['categoria' => $categoria->id]) }}"
                   class="{{ (string) $categoriaActual === (string) $categoria->id ? 'filtro-activo' : '' }}">
                    {{ $categoria->nombre }}
                </a>
            @endforeach
        </div>
    </div>

    <br>

    {{-- Lista de productos con todos sus atributos --}}
    <div class="post">
        @forelse ($productos as $producto)
            <div class="producto">
                {{-- Imagen del producto --}}
                @if ($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-imagen">
                @endif

                {{-- Nombre del producto --}}
                <h3>{{ $producto->nombre }}</h3>

                {{-- Categoría a la que pertenece --}}
                <p class="producto-categoria">
                    <strong>Categoría:</strong> {{ $producto->categoria->nombre }}
                </p>

                {{-- Descripción del producto --}}
                <p class="producto-descripcion">{{ $producto->descripcion }}</p>

                {{-- Precio y stock disponible --}}
                <p class="producto-precio">
                    <strong>Precio:</strong> ${{ number_format($producto->precio, 0, ',', '.') }}
                </p>
                <p class="producto-stock">
                    <strong>Disponibles:</strong> {{ $producto->stock }} unidades
                </p>

                {{-- Lista de ingredientes del producto --}}
                @if ($producto->ingredientes->count() > 0)
                    <div class="ingredientes-caja">
                        <strong>Ingredientes:</strong>
                        <ul class="ingredientes-lista">
                            @foreach ($producto->ingredientes as $ingrediente)
                                <li>
                                    {{ $ingrediente->nombre }}
                                    @if ($ingrediente->es_alergeno)
                                        <span class="alergeno">(alérgeno)</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Formulario para agregar este producto al pedido --}}
                <form method="POST" action="{{ route('pedidos.agregar', $producto->id) }}">
                    @csrf
                    <button type="submit">Agregar producto</button>
                </form>
            </div>
        @empty
            {{-- Mensaje si no hay productos en esa categoría --}}
            <p>No hay productos disponibles en esta categoría.</p>
        @endforelse
    </div>

</section>
@endsection
