<?php

if (!isset($ruta_base))
    $ruta_base = './';
if (!isset($pagina_activa))
    $pagina_activa = '';
if (!isset($hero_titulo))
    $hero_titulo = 'Rider Shop';
if (!isset($hero_azpititulo))
    $hero_azpititulo = '';
if (!isset($hero_clase))
    $hero_clase = '';


function active($pagina, $actual)
{
    return $pagina === $actual ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($hero_titulo) ?> • Rider Shop</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <link rel="stylesheet" href="<?= $ruta_base ?>css/index.css">


    <?php if (isset($css_adicionales) && is_array($css_adicionales)): ?>
        <?php foreach ($css_adicionales as $css): ?>
            <link rel="stylesheet" href="<?= $ruta_base ?>css/<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>

<body>
    <header>
        <div class="logo-container">
            <img src="<?= $ruta_base ?>img/rideshop.jpg" alt="Rider Shop Logoa">
            <h1>Rider Shop</h1>
        </div>
        <div class="top-right-nav">
            <a href="<?= $ruta_base ?>login/index.php">login</a>
            <a href="<?= $ruta_base ?>login/erregistroa.php">registrate</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="<?= $ruta_base ?>index.php" class="<?= active('inicio', $pagina_activa) ?>"><i
                        class="fas fa-home"></i> Inicio</a></li>
            <li><a href="<?= $ruta_base ?>produktuak_erakutsi.php"
                    class="<?= active('produktuak', $pagina_activa) ?>"><i class="fas fa-th-large"></i> Productos</a>
            </li>
            <li><a href="<?= $ruta_base ?>kategoriak_erakutsi.php"
                    class="<?= active('kategoriak', $pagina_activa) ?>"><i class="fas fa-tags"></i> Categorías</a></li>
            <li><a href="<?= $ruta_base ?>pedidos/pedidos.php" class="<?= active('pedidos', $pagina_activa) ?>"><i
                        class="fas fa-box-open"></i> Pedidos</a></li>
            <li><a href="<?= $ruta_base ?>saskia/index.php" class="<?= active('saskia', $pagina_activa) ?>"><i
                        class="fas fa-shopping-cart"></i> Carrito</a></li>
            <li><a href="<?= $ruta_base ?>contacto/index.php" class="<?= active('contacto', $pagina_activa) ?>"><i
                        class="fas fa-envelope"></i> Contactar</a></li>
        </ul>
    </nav>


    <?php
    // Default show_hero to true if not set
    if (!isset($show_hero))
        $show_hero = true;

    if ($show_hero):
        ?>
        <section class="hero-section <?= $hero_clase ?>">
            <div class="hero-content">
                <h1><?= $hero_titulo ?></h1>

                <?php if (!empty($hero_azpititulo)): ?>
                    <p><?= $hero_azpititulo ?></p>
                <?php endif; ?>

                <?php if (isset($hero_boton_html)): ?>
                    <?= $hero_boton_html ?>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>