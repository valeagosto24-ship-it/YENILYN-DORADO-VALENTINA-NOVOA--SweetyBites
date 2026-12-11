<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // Llena la base de datos con datos iniciales de prueba
    public function run(): void
    {
        // Crea un usuario de prueba con cédula para poder iniciar sesión
        $usuario = User::create([
            'name'       => 'Usuario Prueba',
            'nombres'    => 'Usuario',
            'apellidos'  => 'Prueba',
            'cedula'     => '12345678',
            'email'      => 'prueba@sweetybites.com',
            'nacimiento' => '2000-01-15',
            'password'   => 'password123',
        ]);

        // Crea las categorías principales
        $frios = Categoria::create([
            'nombre'      => 'Fríos',
            'descripcion' => 'Postres frescos servidos fríos.',
        ]);

        $chocolate = Categoria::create([
            'nombre'      => 'Chocolate',
            'descripcion' => 'Postres elaborados con cacao y chocolate.',
        ]);

        $frutas = Categoria::create([
            'nombre'      => 'Frutas',
            'descripcion' => 'Postres con frutas naturales.',
        ]);

        // Crea los ingredientes disponibles
        $lecheCondensada = Ingrediente::create([
            'nombre'      => 'Leche condensada',
            'tipo'        => 'Base',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        $cremaLeche = Ingrediente::create([
            'nombre'      => 'Crema de leche',
            'tipo'        => 'Base',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        $granola = Ingrediente::create([
            'nombre'      => 'Granola artesanal',
            'tipo'        => 'Topping',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        $miel = Ingrediente::create([
            'nombre'      => 'Miel natural',
            'tipo'        => 'Endulzante',
            'es_alergeno' => false,
            'disponible'  => true,
        ]);

        $cacao = Ingrediente::create([
            'nombre'      => 'Cacao oscuro',
            'tipo'        => 'Base',
            'es_alergeno' => false,
            'disponible'  => true,
        ]);

        $chispas = Ingrediente::create([
            'nombre'      => 'Chispas de chocolate',
            'tipo'        => 'Topping',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        $fresas = Ingrediente::create([
            'nombre'      => 'Fresas frescas',
            'tipo'        => 'Fruta',
            'es_alergeno' => false,
            'disponible'  => true,
        ]);

        $galleta = Ingrediente::create([
            'nombre'      => 'Galleta triturada',
            'tipo'        => 'Topping',
            'es_alergeno' => true,
            'disponible'  => true,
        ]);

        // Crea los 5 productos en la base de datos y relaciona sus ingredientes
        $tresLeches = Producto::create([
            'categoria_id' => $frios->id,
            'nombre'       => 'Postre de tres leches',
            'descripcion'  => 'Bizcocho esponjoso bañado en mezcla cremosa de tres leches.',
            'precio'       => 12000,
            'imagen'       => 'Images/Milk.jpg',
            'stock'        => 15,
            'disponible'   => true,
            'destacado'    => true,
        ]);
        $tresLeches->ingredientes()->attach([$lecheCondensada->id, $cremaLeche->id]);

        $postreGranola = Producto::create([
            'categoria_id' => $frios->id,
            'nombre'       => 'Postre de granola',
            'descripcion'  => 'Cremoso postre frío acompañado de granola crocante y miel.',
            'precio'       => 11000,
            'imagen'       => 'Images/Granola.jpg',
            'stock'        => 12,
            'disponible'   => true,
            'destacado'    => true,
        ]);
        $postreGranola->ingredientes()->attach([$cremaLeche->id, $granola->id, $miel->id]);

        $pudin = Producto::create([
            'categoria_id' => $chocolate->id,
            'nombre'       => 'Pudin de chocolate',
            'descripcion'  => 'Suave pudín cuchareable de cacao oscuro con chispas.',
            'precio'       => 13000,
            'imagen'       => 'Images/Pudin.jpg',
            'stock'        => 10,
            'disponible'   => true,
            'destacado'    => true,
        ]);
        $pudin->ingredientes()->attach([$cacao->id, $cremaLeche->id, $chispas->id]);

        $fresasCrema = Producto::create([
            'categoria_id' => $frutas->id,
            'nombre'       => 'Fresas con crema',
            'descripcion'  => 'Fresas frescas seleccionadas con crema dulce de la casa.',
            'precio'       => 14000,
            'imagen'       => 'Images/lupa.png',
            'stock'        => 20,
            'disponible'   => true,
            'destacado'    => false,
        ]);
        $fresasCrema->ingredientes()->attach([$fresas->id, $cremaLeche->id, $lecheCondensada->id]);

        $especialChoco = Producto::create([
            'categoria_id' => $chocolate->id,
            'nombre'       => 'Especial de chocolate',
            'descripcion'  => 'Doble capa de chocolate intenso con base de galleta.',
            'precio'       => 15000,
            'imagen'       => 'Images/Choco.jpg',
            'stock'        => 8,
            'disponible'   => true,
            'destacado'    => false,
        ]);
        $especialChoco->ingredientes()->attach([$cacao->id, $chispas->id, $galleta->id]);

        // Crea un pedido de ejemplo para el usuario de prueba
        $pedido = Pedido::create([
            'user_id' => $usuario->id,
            'total'   => 12000,
            'estado'  => 'confirmado',
            'notas'   => 'Pedido de ejemplo inicial',
        ]);
        $pedido->productos()->attach($tresLeches->id, [
            'cantidad'        => 1,
            'precio_unitario' => 12000,
        ]);
    }
}
