<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class Registrocontroller extends Controller
{
    // Muestra el formulario de registro vacío
    public function mostrar()
    {
        return view('registro');
    }

    // Recibe los datos, los valida y guarda el usuario en la base de datos
    public function guardar(Request $request)
    {
        // Reglas de validación para cada campo del formulario
        $request->validate([
            'nombres'    => 'required|max:50|regex:/^[\pL\s]+$/u',
            'apellidos'  => 'required|max:50|regex:/^[\pL\s]+$/u',
            'cedula'     => 'required|numeric|digits_between:6,10|unique:users,cedula',
            'correo'     => 'required|email|max:60|unique:users,email',
            'nacimiento' => 'required|date|before:today',
            'password'   => 'required|min:8|confirmed',
        ], [
            'required'       => 'El campo :attribute es obligatorio.',
            'max'            => 'El campo :attribute no puede superar :max caracteres.',
            'min'            => 'El campo :attribute debe tener al menos :min caracteres.',
            'email'          => 'Escribe un correo válido.',
            'numeric'        => 'El campo :attribute debe contener solo números.',
            'digits_between' => 'La cédula debe tener entre :min y :max dígitos.',
            'regex'          => 'El campo :attribute solo admite letras.',
            'before'         => 'La fecha debe ser anterior a hoy.',
            'confirmed'      => 'Las contraseñas no coinciden.',
            'unique'         => 'Este :attribute ya está registrado.',
        ]);

        // Guarda el nuevo usuario en la tabla users (la contraseña se encripta en el modelo)
        User::create([
            'name'       => $request->nombres . ' ' . $request->apellidos,
            'nombres'    => $request->nombres,
            'apellidos'  => $request->apellidos,
            'cedula'     => $request->cedula,
            'email'      => $request->correo,
            'nacimiento' => $request->nacimiento,
            'password'   => $request->password,
        ]);

        // Redirige al inicio de sesión con un mensaje de éxito
        return redirect()->route('iniciosesion')->with('exito', 'Registro exitoso. Ahora puedes iniciar sesión.');
    }
}
