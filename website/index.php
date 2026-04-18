<?php
declare(strict_types=1);

require_once __DIR__ . '/datos/episodios.php';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$categorias = [
    'Primera temporada',
    'Especiales',
    'Episodios varios',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PIGIS La Araña | Serie Animada de Daniel Reyes G.</title>
    <meta name="description"
          content="Descubre el universo de PIGIS La Araña: capítulos, especiales y animaciones creadas por Daniel Reyes G.">
    <meta name="theme-color" content="#110e19">

    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="encabezado">
    <a class="logo" href="index.php" aria-label="PIGIS La Araña, inicio">
        🕷️ PIGIS LA ARAÑA
    </a>

    <button class="menu-toggle"
            id="menu-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="menu-principal">
        ☰ Menú
    </button>

    <nav id="menu-principal" class="menu-principal">
        <a href="#inicio">Inicio</a>
        <a href="#catalogo">Episodios</a>
        <a href="#acerca">Acerca de</a>
    </nav>
</header>

<main>
    <section class="hero" id="inicio">
        <div class="hero-contenido">
            <p class="hero-etiqueta">🎬 Shialeweb.Com</p>

            <h1>PIGIS.<br>
                <span>La Araña.</span>
            </h1>

            <p class="hero-descripcion">
                Bienvenido al universo de PIGIS La Araña
                animación, humor y aventuras fuera de lo común.
                ¡Ponte cómodo y disfruta la función!
            </p>

            <a class="boton-principal" href="#catalogo">
                🕷️ Explorar episodios
            </a>
        </div>

        <div class="hero-grafico" aria-hidden="true">
            <div class="araña-decorativa">🕷️</div>
            <div class="hero-sello">ANIMACIÓN<br>INDEPENDIENTE</div>
        </div>
    </section>

    <section class="catalogo seccion" id="catalogo">
        <div class="seccion-encabezado">
            <div>
                <p class="hero-etiqueta">EL ARCHIVO ANIMADO</p>
                <h2>Catálogo de episodios</h2>
                <p>Encuentra tu capítulo favorito y disfruta la función.</p>
            </div>

            <span class="contador" id="contador">
                <?= count($episodios) ?> episodios
            </span>
        </div>

        <div class="catalogo-controles">
            <label class="buscador">
                <span aria-hidden="true">🔎</span>
                <input
                    id="buscar-episodios"
                    type="search"
                    placeholder="Buscar un episodio..."
                    autocomplete="off"
                    aria-label="Buscar episodios">
            </label>

            <div class="filtros" aria-label="Filtrar por categoría">
                <button class="filtro activo"
                        type="button"
                        data-categoria="Todos"
                        aria-pressed="true">
                    Todos
                </button>

                <?php foreach ($categorias as $categoria): ?>
                    <button class="filtro"
                            type="button"
                            data-categoria="<?= escapar($categoria) ?>"
                            aria-pressed="false">
                        <?= escapar($categoria) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rejilla-episodios" id="rejilla-episodios">
            <?php foreach ($episodios as $episodio): ?>
                <?php
                $rutaMiniatura = 'miniaturas/' . $episodio['miniatura'];
                $rutaEpisodio = 'episodio.php?id=' . rawurlencode($episodio['id']);
                ?>

                <article
                    class="tarjeta-episodio"
                    data-titulo="<?= escapar($episodio['titulo']) ?>"
                    data-categoria="<?= escapar($episodio['categoria']) ?>">

                    <a class="tarjeta-imagen"
                       href="<?= escapar($rutaEpisodio) ?>"
                       aria-label="Ver <?= escapar($episodio['titulo']) ?>">

                        <img
                            src="<?= escapar($rutaMiniatura) ?>"
                            alt="Miniatura de <?= escapar($episodio['titulo']) ?>"
                            loading="lazy"
                            width="640"
                            height="360"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                        <span class="miniatura-respaldo" aria-hidden="true">
                            🕷️
                            <span>PIGIS LA ARAÑA</span>
                        </span>

                        <span class="etiqueta-reproducir">▶ VER EPISODIO</span>
                    </a>

                    <div class="tarjeta-contenido">
                        <span class="tarjeta-categoria">
                            <?= escapar($episodio['categoria']) ?>
                        </span>

                        <h3>
                            <a href="<?= escapar($rutaEpisodio) ?>">
                                <?= escapar($episodio['titulo']) ?>
                            </a>
                        </h3>

                        <p>
                            <?= escapar($episodio['descripcion']) ?>
                        </p>

                        <a class="tarjeta-enlace"
                           href="<?= escapar($rutaEpisodio) ?>">
                            Ver ahora →
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="sin-resultados" id="sin-resultados" hidden>
            🕷️ No encontramos episodios con esa búsqueda.
            Prueba con otro título o selecciona otra categoría.
        </p>
    </section>

    <section class="acerca seccion" id="acerca">
        <div class="acerca-contenido">
            <p class="hero-etiqueta">DE LA ANIMACIÓN A TU PANTALLA</p>
            <h2>¿Qué es PIGIS La Araña?</h2>

            <p>
                PIGIS La Araña es una serie animada independiente creada
                por Daniel Reyes, con historias peculiares, humor y
                situaciones inspiradas en la imaginación y la vida cotidiana.
            </p>

            <p>
                Este sitio reúne episodios, especiales y material del
                archivo para que puedas disfrutarlos en un solo lugar.
            </p>

            <a class="boton-principal" href="#catalogo">
                Explorar el archivo
            </a>
        </div>
    </section>
</main>

<footer class="pie">
    <a class="logo" href="index.php">🕷️ PIGIS LA ARAÑA</a>
    <p>Apoyame Con Tu Donativo.</p>
    <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
<input type="hidden" name="cmd" value="_s-xclick">
<input type="hidden" name="hosted_button_id" value="M24FP5SVEF9X6">
<input type="image" src="https://www.paypalobjects.com/es_XC/MX/i/btn/btn_donateCC_LG.gif" border="0" name="submit" alt="PayPal, la forma más segura y rápida de pagar en línea.">
<img alt="" border="0" src="https://www.paypalobjects.com/es_XC/i/scr/pixel.gif" width="1" height="1">
</form>
    <p>Muchas Gracias</p>
</footer>

<script src="js/app.js" defer></script>
</body>
</html>
