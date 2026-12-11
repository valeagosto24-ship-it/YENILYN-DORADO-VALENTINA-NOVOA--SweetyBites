<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Sesioncontroller extends Controller
{
    // Muestra el formulario de inicio de sesión
    public function mostrar()
    {
        return view('sesion');
    }

    // Valida los datos y autentica al usuario en el sistema
    public function ingresar(Request $request)
    {
        // Valida que la cédula y la contraseña cumplan las reglas
        $request->validate([
            'cedula'   => 'required|numeric|digits_between:6,10',
            'password' => 'required|min:8|max:50',
        ], [
            'required'       => 'El campo :attribute es obligatorio.',
            'numeric'        => 'La cédula debe contener solo números.',
            'digits_between' => 'La cédula debe tener entre :min y :max dígitos.',
            'min'            => 'La contraseña debe tener al menos :min caracteres.',
            'max'            => 'El campo :attribute no puede superar :max caracteres.',
        ]);

        // Intenta iniciar sesión buscando el usuario por cédula y verificando la contraseña
        if (Auth::attempt(['cedula' => $request->cedula, 'password' => $request->password])) {
            // Regenera la sesión para proteger al usuario
            $request->session()->regenerate();

            // Redirige a la página de inicio con mensaje de bienvenida
            return redirect()->route('inicio')->with('exito', '¡Bienvenido, ' . Auth::user()->name . '!');
        }

        // Si las credenciales fallan, regresa con un mensaje de error
        return back()->withErrors([
            'cedula' => 'La cédula o la contraseña son incorrectos.',
        ])->onlyInput('cedula');
    }

    // Cierra la sesión del usuario actual
    public function cerrar(Request $request)
    {
        // Saca al usuario del sistema
        Auth::logout();

        // Borra los datos de la sesión actual
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Vuelve a la vista de inicio de sesión
        return redirect()->route('iniciosesion')->with('exito', 'Has cerrado sesión correctamente.');
    }
}
