<?php

use App\Http\Controllers\Contactocontroller;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Nosotroscontroller;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\Productoscontroller;
use App\Http\Controllers\Registrocontroller;
use App\Http\Controllers\Sesioncontroller;
use Illuminate\Support\Facades\Route;

// Ruta principal de bienvenida de Laravel
Route::get('/', function () {
    return view('welcome');
});

// Rutas de las páginas públicas de la tienda
Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
Route::get('/productos', [Productoscontroller::class, 'index'])->name('productos');
Route::get('/nosotros', [Nosotroscontroller::class, 'index'])->name('nosotros');
Route::get('/contacto', [Contactocontroller::class, 'index'])->name('contacto');

// Rutas de registro de usuarios
Route::get('/registro', [Registrocontroller::class, 'mostrar'])->name('registro');
Route::post('/registro', [Registrocontroller::class, 'guardar'])->name('registro.guardar');

// Rutas de inicio y cierre de sesión
Route::get('/iniciosesion', [Sesioncontroller::class, 'mostrar'])->name('iniciosesion');
Route::post('/iniciosesion', [Sesioncontroller::class, 'ingresar'])->name('iniciosesion.in');
Route::post('/cerrarsesion', [Sesioncontroller::class, 'cerrar'])->name('cerrarsesion');

// Rutas de pedidos del usuario
Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos');
Route::post('/pedidos/agregar/{producto}', [PedidoController::class, 'agregar'])->name('pedidos.agregar');
Route::post('/pedidos/confirmar/{pedido}', [PedidoController::class, 'confirmar'])->name('pedidos.confirmar');
