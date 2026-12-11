@extends('layout.app')
@section('titulo', 'nosotros')
@section('contenido')
<section>

    <div class="Who">
        <h3>Conócenos</h3>
        <h2>Sobre Sweety Bites</h2>
    </div>
    
    <div class="nosotros">
        <h1>¿Quienes somos?</h1>
    </div>

    <div class="mision">
        <h2>Misión</h2>
        <p>Brindar a los clientes una plataforma web que facilite la personalización y compra de postres cuchareables, ofreciendo opciones adaptadas a sus preferencias y restricciones alimentarias. Garantizando una experiencia segura, eficiente y de calidad tanto para los clientes como para los administradores del negocio.</p>
    </div>

    <div class="vision">
        <h2>Visión</h2>
    <p>Ser una aplicación web reconocida por su innovación en la personalización y venta de postres cuchareables, convirtiéndose en un referente para emprendimientos gastronómicos que buscan ofrecer productos adaptados a las necesidades de sus clientes. Aspiramos a impulsar el crecimiento de Sweety Bites mediante soluciones tecnológicas que promuevan la calidad, la accesibilidad y la satisfacción de los usuarios.</p>
    <p>{{ $descripción }}</p>
    </div>
        
</section>
@endsection
