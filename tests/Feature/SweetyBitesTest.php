<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SweetyBitesTest extends TestCase
{
    use RefreshDatabase;

    // Prueba que el registro guarda el usuario en la base de datos
    public function test_usuario_se_puede_registrar(): void
    {
        $response = $this->post(route('registro.guardar'), [
            'nombres'               => 'Ana Maria',
            'apellidos'             => 'Gomez Perez',
            'cedula'                => '98765432',
            'correo'                => 'ana@sweetybites.com',
            'nacimiento'            => '1999-05-10',
            'password'              => 'clave1234',
            'password_confirmation' => 'clave1234',
        ]);

        $response->assertRedirect(route('iniciosesion'));
        $this->assertDatabaseHas('users', [
            'cedula' => '98765432',
            'email'  => 'ana@sweetybites.com',
        ]);
    }

    // Prueba que el inicio de sesión autentica al usuario con cédula y contraseña correctas
    public function test_inicio_de_sesion_autentica_al_usuario(): void
    {
        $usuario = User::create([
            'name'       => 'Laura Ruiz',
            'nombres'    => 'Laura',
            'apellidos'  => 'Ruiz',
            'cedula'     => '11223344',
            'email'      => 'laura@sweetybites.com',
            'nacimiento' => '2001-03-20',
            'password'   => 'secreto123',
        ]);

        // Intento con contraseña incorrecta
        $fallo = $this->post(route('iniciosesion.in'), [
            'cedula'   => '11223344',
            'password' => 'incorrecta',
        ]);
        $fallo->assertSessionHasErrors('cedula');
        $this->assertGuest();

        // Intento con contraseña correcta
        $exito = $this->post(route('iniciosesion.in'), [
            'cedula'   => '11223344',
            'password' => 'secreto123',
        ]);
        $exito->assertRedirect(route('inicio'));
        $this->assertAuthenticatedAs($usuario);

        // Cierre de sesión
        $salir = $this->post(route('cerrarsesion'));
        $salir->assertRedirect(route('iniciosesion'));
        $this->assertGuest();
    }

    // Prueba que productos, categorías e ingredientes se cargan desde modelos y se muestran en la vista
    public function test_productos_muestra_atributos_desde_modelos_y_filtra(): void
    {
        $catFrios = Categoria::create(['nombre' => 'Fríos']);
        $catChoco = Categoria::create(['nombre' => 'Chocolate']);

        $ingrediente = Ingrediente::create([
            'nombre'      => 'Crema de leche',
            'tipo'        => 'Base',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        $prod1 = Producto::create([
            'categoria_id' => $catFrios->id,
            'nombre'       => 'Postre de tres leches',
            'descripcion'  => 'Delicioso postre frío.',
            'precio'       => 12000,
            'imagen'       => 'Images/Milk.jpg',
            'stock'        => 15,
            'disponible'   => true,
            'destacado'    => true,
        ]);
        $prod1->ingredientes()->attach($ingrediente->id);

        Producto::create([
            'categoria_id' => $catChoco->id,
            'nombre'       => 'Pudin de chocolate',
            'descripcion'  => 'Postre de cacao.',
            'precio'       => 13000,
            'imagen'       => 'Images/Pudin.jpg',
            'stock'        => 10,
            'disponible'   => true,
            'destacado'    => true,
        ]);

        // Vista general de productos con atributos
        $response = $this->get(route('productos'));
        $response->assertStatus(200);
        $response->assertSee('Postre de tres leches');
        $response->assertSee('Delicioso postre frío.');
        $response->assertSee('12.000');
        $response->assertSee('15 unidades');
        $response->assertSee('Crema de leche');
        $response->assertSee('Pudin de chocolate');

        // Filtro por categoría Fríos
        $filtrado = $this->get(route('productos', ['categoria' => $catFrios->id]));
        $filtrado->assertStatus(200);
        $filtrado->assertSee('Postre de tres leches');
        $filtrado->assertDontSee('Pudin de chocolate');

        // Página de inicio muestra destacados
        $inicio = $this->get(route('inicio'));
        $inicio->assertStatus(200);
        $inicio->assertSee('Postre de tres leches');
    }

    // Prueba que un usuario autenticado puede agregar productos a un pedido y confirmarlo
    public function test_usuario_autenticado_puede_hacer_y_confirmar_pedido(): void
    {
        $usuario = User::create([
            'name'       => 'Carlos Diaz',
            'nombres'    => 'Carlos',
            'apellidos'  => 'Diaz',
            'cedula'     => '55667788',
            'email'      => 'carlos@sweetybites.com',
            'nacimiento' => '1998-07-12',
            'password'   => 'clave1234',
        ]);

        $categoria = Categoria::create(['nombre' => 'Frutas']);
        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre'       => 'Fresas con crema',
            'descripcion'  => 'Fresas frescas.',
            'precio'       => 14000,
            'stock'        => 20,
            'disponible'   => true,
        ]);

        // Sin iniciar sesión redirige al login
        $invitado = $this->post(route('pedidos.agregar', $producto->id));
        $invitado->assertRedirect(route('iniciosesion'));

        // Autenticado agrega el producto y confirma el pedido
        $this->actingAs($usuario);
        $agregar = $this->post(route('pedidos.agregar', $producto->id));
        $agregar->assertRedirect();

        $pedido = Pedido::where('user_id', $usuario->id)->first();
        $this->assertNotNull($pedido);
        $this->assertEquals('14000.00', $pedido->total);
        $this->assertEquals('pendiente', $pedido->estado);

        $confirmar = $this->post(route('pedidos.confirmar', $pedido->id));
        $confirmar->assertRedirect();
        $this->assertEquals('confirmado', $pedido->fresh()->estado);
    }

    // Prueba que las demás páginas públicas cargan correctamente
    public function test_paginas_publicas_responden_correctamente(): void
    {
        $this->get(route('nosotros'))->assertStatus(200);
        $this->get(route('contacto'))->assertStatus(200);
        $this->get(route('registro'))->assertStatus(200);
        $this->get(route('iniciosesion'))->assertStatus(200);
    }
}
