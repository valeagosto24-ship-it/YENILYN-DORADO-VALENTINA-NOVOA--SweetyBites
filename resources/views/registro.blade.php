@extends('layout.app')
@section('titulo', 'Registro')
@section('contenido')

<div class="cuenta">
    <h2>Crea tu cuenta</h2>
    <p class="subtitulo">Por favor completa la información para continuar con tu registro</p>

    {{-- Mensaje de éxito si el registro salió bien --}}
    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    {{-- Formulario de registro de usuario --}}
    <form method="POST" action="{{ route('registro.guardar') }}">
        @csrf

        <div class="fila">
            {{-- Campo nombres --}}
            <div class="campo">
                <label>Nombres</label>
                <input type="text" name="nombres" placeholder="Ingresa tus nombres" value="{{ old('nombres') }}">
                @error('nombres') <p class="error">{{ $message }}</p> @enderror
            </div>

            {{-- Campo apellidos --}}
            <div class="campo">
                <label>Apellidos</label>
                <input type="text" name="apellidos" placeholder="Ingresa tus apellidos" value="{{ old('apellidos') }}">
                @error('apellidos') <p class="error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Campo cédula --}}
        <div class="campo">
            <label>Cédula de ciudadanía</label>
            <input type="text" name="cedula" placeholder="Ingresa tu número de cédula" value="{{ old('cedula') }}">
            @error('cedula') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Campo correo electrónico --}}
        <div class="campo">
            <label>Correo electrónico</label>
            <input type="text" name="correo" placeholder="Ingresa tu correo" value="{{ old('correo') }}">
            @error('correo') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Campo fecha de nacimiento --}}
        <div class="campo">
            <label>Fecha de nacimiento</label>
            <input type="date" name="nacimiento" value="{{ old('nacimiento') }}">
            @error('nacimiento') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Campo contraseña --}}
        <div class="campo">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingresa una contraseña">
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Campo confirmar contraseña --}}
        <div class="campo">
            <label>Confirmar contraseña</label>
            <input type="password" name="password_confirmation" placeholder="Repite tu contraseña">
        </div>

        <button type="submit" class="boton-registro">Registrarse</button>
    </form>

    <p class="separador">o continúa con</p>

    <button type="button" class="boton-google">Continuar con Google</button>

    {{-- Enlace al inicio de sesión --}}
    <p class="iniciar">
        ¿Ya tienes cuenta? <a href="{{ route('iniciosesion') }}">Iniciar sesión</a>
    </p>
</div>

@endsection
