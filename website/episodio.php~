<?php
declare(strict_types=1);

require_once __DIR__ . '/datos/episodios.php';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/*
 * Busca el episodio solicitado.
 * Solo se aceptan identificadores presentes en el catálogo.
 */

$id = isset($_GET['id']) && is_string($_GET['id'])
    ? $_GET['id']
    : '';

$indice = null;

foreach ($episodios as $posicion => $item) {
    if ($item['id'] === $id) {
        $indice = $posicion;
        break;
    }
}

if ($indice === null) {
    http_response_code(404);
    $episodio = null;
} else {
    $episodio = $episodios[$indice];
}

$anterior = ($indice !== null && $indice > 0)
    ? $episodios[$indice - 1]
    : null;

$siguiente = ($indice !== null && $indice < count($episodios) - 1)
    ? $episodios[$indice + 1]
    : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $episodio
            ? escapar($episodio['titulo']) . ' | PIGIS La Araña'
            : 'Episodio no encontrado | PIGIS La Araña' ?>
    </title>

    <meta name="description"
          content="<?= escapar($episodio
              ? $episodio['descripcion']
              : 'Explora el catálogo de PIGIS La Araña, la serie animada creada por Daniel Reyes.') ?>">

    <meta name="theme-color" content="#110e19">

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<header class="encabezado">
    <a class="logo" href="index.php">🕷️ PIGIS LA ARAÑA</a>

    <button class="menu-toggle"
            id="menu-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="menu-principal">
        ☰ Menú
    </button>

    <nav id="menu-principal" class="menu-principal">
        <a href="index.php#inicio">Inicio</a>
        <a href="index.php#catalogo">Episodios</a>
        <a href="index.php#acerca">Acerca de</a>
    </nav>
</header>

<main class="pagina-episodio">

    <?php if ($episodio === null): ?>

        <section class="error-episodio">
            <div class="error-araña" aria-hidden="true">🕷️</div>

            <h1>¡Ups! No encontramos ese episodio.</h1>

            <p>
                Puede que el enlace sea incorrecto o que el episodio
                ya no esté disponible en el catálogo.
            </p>

            <a class="boton-principal" href="index.php#catalogo">
                ← Volver al catálogo
            </a>
        </section>

    <?php else: ?>

        <div class="migas">
            <a href="index.php">Inicio</a>
            <span aria-hidden="true">/</span>
            <a href="index.php#catalogo">Episodios</a>
            <span aria-hidden="true">/</span>
            <span><?= escapar($episodio['titulo']) ?></span>
        </div>

        <section class="reproductor-seccion">

            <div class="reproductor-video">
                <video
                    controls
                    playsinline
                    preload="metadata"
                    poster="miniaturas/<?= escapar($episodio['miniatura']) ?>">

                    <source
                        src="videos/<?= escapar($episodio['video']) ?>"
                        type="video/mp4">

                    Tu navegador no puede reproducir este video.
                    Comprueba que tu navegador esté actualizado.
                </video>
            </div>

            <div class="datos-episodio">

                <span class="etiqueta-episodio">
                    🕷️ <?= escapar($episodio['categoria']) ?>
                </span>

                <h1><?= escapar($episodio['titulo']) ?></h1>

                <p class="descripcion-episodio">
                    <?= escapar($episodio['descripcion']) ?>
                </p>

                <div class="navegacion-episodios">

                    <?php if ($anterior !== null): ?>
                        <a class="boton-secundario"
                           href="episodio.php?id=<?= rawurlencode($anterior['id']) ?>">
                            ← <?= escapar($anterior['titulo']) ?>
                        </a>
                    <?php endif; ?>

                    <a class="boton-principal"
                       href="index.php#catalogo">
                        Volver al catálogo
                    </a>

                    <?php if ($siguiente !== null): ?>
                        <a class="boton-secundario"
                           href="episodio.php?id=<?= rawurlencode($siguiente['id']) ?>">
                            <?= escapar($siguiente['titulo']) ?> →
                        </a>
                    <?php endif; ?>

                </div>

                <p class="nota-reproductor">
                    🎬 Disfruta la función. ¡Gracias por visitar
                    PIGIS La Araña!
                </p>

            </div>
        </section>

    <?php endif; ?>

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
