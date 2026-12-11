@extends('layout.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')

<div class="Session">
    {{-- Logo y lema principal --}}
    <img src="{{ asset('Images/Tres-leches.jpg') }}" alt="Logo Sweety Bites" class="logo-session">
    <p class="lema">POSTRES QUE HACEN LA VIDA MÁS DULCE</p>

    <h2>¡Bienvenido!</h2>
    <p>Inicia sesión para continuar</p>

    {{-- Muestra mensaje de éxito cuando se registra o cierra sesión --}}
    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    {{-- Muestra mensaje de error si intenta una acción sin iniciar sesión --}}
    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    {{-- Formulario de inicio de sesión --}}
    <form method="POST" action="{{ route('iniciosesion.in') }}">
        @csrf

        {{-- Campo cédula --}}
        <div class="campo-inicio">
            <label>Cédula</label>
            <input type="text" name="cedula" placeholder="Ingresa tu cédula" value="{{ old('cedula') }}">
            @error('cedula') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Campo contraseña --}}
        <div class="campo-inicio">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingresa tu contraseña">
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Iniciar sesión</button>
    </form>

    <p>o continúa con</p>

    <button type="button">Continuar con Google</button>

    {{-- Enlace al formulario de registro --}}
    <p>¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
</div>

@endsection
