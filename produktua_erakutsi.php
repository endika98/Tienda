<?php
require('klaseak/com/leartik/ense/produktuak/Produktua.php');

require('klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');

use com\leartik\ense\produktuak\ProduktuakDB;


$produktuaId = $_GET['id'] ?? null;

if (!$produktuaId) {

    header("Location: produktuak_erakutsi.php");
    exit();
}

try {


    $producto = ProduktuakDB::selectProduktua($produktuaId);

    if (!$producto) {

        header("Location: produktuak_erakutsi.php");
        exit();
    }


    $precio_original = $producto->getPrecio();
    $descuento_porcentaje = $producto->getDescuento();
    $precio_final = $precio_original * (1 - ($descuento_porcentaje / 100));

} catch (\Exception $e) {

    die("Errorea datu-basean: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($producto->getNombre()) ?> • Rider Shop</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="css/produktua.css">
</head>

<body>
    <header>
        <div class="logo-container">
            <img src="img/rideshop.jpg" alt="Rider Shop Logoa">
            <h1>Rider Shop</h1>
        </div>
        <div class="top-right-nav">
            <a href="login/index.php">login</a>
            <a href="login/erregistroa.php">registrate</a>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="produktuak_erakutsi.php" class="active"><i class="fas fa-th-large"></i> Productos</a></li>
            <li><a href="kategoriak_erakutsi.php"><i class="fas fa-tags"></i> Categorías</a></li>
            <li><a href="pedidos/pedidos.php"><i class="fas fa-box-open"></i> Pedidos</a></li>
            <li><a href="saskia/index.php"><i class="fas fa-shopping-cart"></i> Carrito</a></li>
            <li><a href="contacto/index.php"><i class="fas fa-envelope"></i> Contactar</a></li>
        </ul>
    </nav>

    <div class="hero-section">
        <div>
            <h1><?= htmlspecialchars($producto->getNombre()) ?></h1>
        </div>
    </div>

    <main class="main-grid-layout">

        <div class="grid-alboko-menua grid-kaxa">
            <h2><i class="fas fa-info-circle"></i> Nortzuk Garen</h2>
            <a href="unete.php" class="btn-sidebar"><i class="fas fa-user-plus"></i> Únete a nosotros</a>
            <a href="sobrenosotros.php" class="btn-sidebar"><i class="fas fa-users"></i> Sobre nosotros</a>
            <a href="comollegar.php" class="btn-sidebar"><i class="fas fa-map-marker-alt"></i> Cómo llegar</a>
        </div>

        <div class="grid-eduki-nagusia grid-kaxa">

            <div class="product-detail-grid">

                <div class="product-image-container">
                    <?php if ($descuento_porcentaje > 0): ?>
                        <span class="discount-tag-detail">-<?= (int) $descuento_porcentaje ?>%</span>
                    <?php endif; ?>
                    <img src="img/<?= htmlspecialchars($producto->getId()) ?>.jpg"
                        alt="<?= htmlspecialchars($producto->getNombre()) ?>"
                        onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                </div>

                <div class="product-info-flex">
                    <h2><?= htmlspecialchars($producto->getNombre()) ?></h2>

                    <?php if ($producto->getNovedad() == 1): ?>
                        <span class="novedad-tag-detail">🆕 Berritasuna</span>
                    <?php endif; ?>

                    <?php if ($descuento_porcentaje > 0): ?>
                        <div class="price-offer-box">
                            <span class="old-price-detail"><?= number_format($precio_original, 2) ?> €</span>
                            <span class="price-detail"><?= number_format($precio_final, 2) ?> €</span>
                        </div>
                    <?php else: ?>
                        <span class="price-detail price-no-discount"><?= number_format($precio_original, 2) ?> €</span>
                    <?php endif; ?>

                    <div class="section-divider"></div>

                    <h3><i class="fas fa-list-alt"></i> Ficha Técnica</h3>
                    <ul class="product-data-list">
                        <li><strong>Marka (Marca):</strong> <?= htmlspecialchars($producto->getMarca()) ?></li>
                        <li><strong>Eredua (Modelo):</strong> <?= htmlspecialchars($producto->getModelo()) ?></li>
                        <li><strong>Kategoria:</strong> <?= htmlspecialchars($producto->getKategoria()) ?></li>
                        <li><strong>Urtea (Año):</strong> <?= htmlspecialchars($producto->getAnio()) ?></li>
                    </ul>

                    <div class="section-divider"></div>

                    <h3><i class="fas fa-info-circle"></i> Deskribapen osoa</h3>
                    <p><?= nl2br(htmlspecialchars($producto->getInformacion())) ?></p>

                    <form class="action-buttons-flex" action="saskia/index.php" method="POST">
                        <input type="hidden" name="id" value="<?= $producto->getId() ?>">
                        <input type="number" name="kopurua" value="1" min="1" class="qty-input">
                        <button type="submit" name="gehitu" class="btn-primary">
                            <i class="fas fa-shopping-cart"></i> Gehitu Saskira
                        </button>
                        <button type="button" class="btn-secondary">
                            <i class="fas fa-heart"></i> Gorde
                        </button>

                    </form>
                </div>
            </div>

        </div>

        <div class="grid-publizitatea grid-kaxa">
            <h2><i class="fas fa-percent"></i> Eskaintza Abantailak</h2>
            <p>Aprobetcha gure deskontu esklusiboak. Erosi gehiago, ordaindu gutxiago!</p>
            <a href="#" class="btn-offer">50% DESKONTUA - DENBORA MUGATUA!</a>
            <a href="#" class="btn-offer btn-contact">DOAKO BIDALKETA 50€-tik gorakoetan</a>

            <h2><i class="fas fa-headset"></i> Kontaktua</h2>
            <p>Dudarik baduzu, jarri gurekin harremanetan:</p>
            <span class="contact-info">📞 +34 943 XXX XXX</span>
        </div>

    </main>

    <footer>
        &copy; <?= date('Y'); ?> Rider Shop | Web Design by [Zure Izena] | Pribatutasun Politika
    </footer>

</body>

</html>