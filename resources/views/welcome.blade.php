<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinaria Huellitas | Bienvenida</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <header class="cabecera">
        <div class="logo">
            <span>🐾 Veterinaria Huellitas</span>
        </div>
        <nav class="menu-principal">
            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="#">Servicios</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <section class="imagen-principal">
        <img src="{{ asset('img/husky.jpg') }}" alt="Perrito atendido en la veterinaria Huellitas">
        <div class="texto-superpuesto">
            <h1>Cuidamos a tu mejor amigo</h1>
            <p>Atención veterinaria con calidez humana</p>
        </div>
    </section>

    <main class="contenedor-mosaico">
        <article class="mosaico">
            <h2>Consulta general</h2>
            <p>Chequeos preventivos y diagnóstico.</p>
        </article>
        <article class="mosaico">
            <h2>Vacunación</h2>
            <p>Calendario completo de vacunas.</p>
        </article>
        <article class="mosaico">
            <h2>Emergencias 24h</h2>
            <p>Atención inmediata cuando más lo necesitas.</p>
        </article>
    </main>

    <footer class="pie-pagina">
        <p><i>©Todos los derechos reservados © Veterinaria Huellitas</i></p>
    </footer>

</body>
</html>


