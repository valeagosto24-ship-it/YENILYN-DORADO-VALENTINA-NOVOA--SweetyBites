@extends('layout.app')
@section('titulo', 'inicio')
@section('contenido')

{{-- Mensaje de bienvenida o confirmación --}}
@if (session('exito'))
    <p class="exito">{{ session('exito') }}</p>
@endif

{{-- Banner principal --}}
<div class="banner-1">
    <h4>Postres hechos con amor</h4>
    <h2>Pequeños placeres</h2>
    <h2>Grandes momentos</h2>

    <p>{{ $descripción }}</p>
    <a href="{{ route('productos') }}" class="boton-enlace">Ver productos</a>
</div>

{{-- Sección de productos destacados cargados desde la base de datos --}}
<section class="Our-product">
    <h4>nuestros</h4>
    <h2>Productos destacados</h2>

    <div class="products">
        @foreach ($productos as $producto)
            <div class="producto">
                {{-- Imagen del producto --}}
                @if ($producto->imagen)
                    <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="producto-imagen">
                @endif

                {{-- Nombre, categoría y precio del producto --}}
                <h4>{{ $producto->nombre }}</h4>
                <p class="producto-categoria">{{ $producto->categoria->nombre }}</p>
                <p class="producto-precio">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                {{-- Botón para agregar al pedido --}}
                <form method="POST" action="{{ route('pedidos.agregar', $producto->id) }}">
                    @csrf
                    <button type="submit">Agregar producto</button>
                </form>
            </div>
        @endforeach
    </div>
</section>

{{-- Segundo banner --}}
<div class="banner-2">
    <h4>Personaliza tu postre</h4>
    <h2>¡Tu antojo, tus reglas!</h2>
    <h4>Elige, combina y disfruta un postre hecho a tu medida</h4>
    <a href="{{ route('productos') }}" class="boton-enlace">Personalizar ahora</a>
</div>

{{-- Sección de garantías --}}
<section class="Our-garan">
    <div class="pag">
        <h4>Pagos seguros</h4>
        <h6>Tu compra protegida</h6>
    </div>

    <div class="prod">
        <h4>Productos frescos</h4>
        <h6>Hechos al momento</h6>
    </div>

    <div class="Atent">
        <h4>Atención personalizada</h4>
        <h6>Siempre para ti</h6>
    </div>
</section>

@endsection
