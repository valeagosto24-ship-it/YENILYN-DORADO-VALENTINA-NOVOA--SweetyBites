<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Fuentes de Google usadas en el diseño --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=DM+Serif+Display:ital@0;1&family=Dancing+Script:wght@500;600;700&display=swap" rel="stylesheet">
    {{-- Hoja de estilos principal --}}
    <link rel="stylesheet" href="{{ asset('Css/Styles-1.css') }}">
    <title>@yield('titulo') Sweety Bites</title>
</head>
<body>

    {{-- Encabezado con logo y menú principal --}}
    <header class="encabezado">
        <img src="{{ asset('Images/Tres-leches.jpg') }}" alt="Log-SB" class="Logo">
        <h1>{{ $nombreProyecto ?? '' }}</h1>
        <nav aria-label="Navegación principal">
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('productos') }}">Productos</a>
            <a href="{{ route('nosotros') }}">Nosotros</a>
            <a href="{{ route('contacto') }}">Contacto</a>

            {{-- Si el usuario inició sesión, muestra sus pedidos y el botón salir --}}
            @auth
                <a href="{{ route('pedidos') }}">Pedidos</a>
                <span class="usuario-activo">Hola, {{ Auth::user()->nombres ?? Auth::user()->name }}</span>
                <form method="POST" action="{{ route('cerrarsesion') }}" class="form-salir">
                    @csrf
                    <button type="submit" class="boton-salir">Salir</button>
                </form>
            @else
                {{-- Si no ha iniciado sesión, muestra registro e inicio de sesión --}}
                <a href="{{ route('registro') }}">Registro</a>
                <a href="{{ route('iniciosesion') }}">Inicio Sesion</a>
            @endauth
        </nav>
    </header>

    {{-- Contenido propio de cada vista --}}
    <main>
        @yield('contenido')
    </main>

    {{-- Pie de página --}}
    <footer class="pie">
        <div class="pie-columnas">
            <div>
                <h3>Contacto</h3>
                <p>+57 325 941 3204</p>
                <p>SweetyBites@gmail.com</p>
                <p>Cali, Colombia</p>
            </div>

            <div>
                <h3>Síguenos</h3>
                <div class="redes">
                    <a href="#">IG</a>
                    <a href="#">TT</a>
                    <a href="#">FB</a>
                    <a href="#">WA</a>
                </div>
            </div>

            <div>
                <h3>¡No te pierdas nuestras novedades!</h3>
                <div class="suscripcion">
                    <input type="email" placeholder="Tu correo electrónico">
                    <button type="button">&#10148;</button>
                </div>
            </div>
        </div>

        <div class="pie-marca">
            <img src="{{ asset('Images/Tres-leches.jpg') }}" alt="Log-SB" class="Logo">
            <span>Sweety Bites</span>
        </div>
    </footer>

</body>
</html>
