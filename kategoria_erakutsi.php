<?php
require('klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require('klaseak/com/leartik/ense/produktuak/Produktua.php');

require('klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
require('klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');

use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\produktuak\ProduktuakDB;

$kat = isset($_GET['kat']) ? (int) $_GET['kat'] : 0;
if ($kat <= 0) {
    header('Location: kategoriak_erakutsi.php');
    exit;
}

$kategoria = KategoriakDB::selectKategoria($kat);
if (!$kategoria) {
    http_response_code(404);
    die('Kategoria ez da aurkitu / Categoría no encontrada');
}

$produktuak = ProduktuakDB::selectProduktuakPorKategoria($kat);

if (isset($_GET['ajax_search'])) {
    $term = trim($_GET['ajax_search']);
    $filtered = [];

    if (is_array($produktuak)) {
        if ($term === '') {
            $filtered = $produktuak;
        } else {
            $termLower = strtolower($term);
            foreach ($produktuak as $p) {

                if (strpos(strtolower($p->getNombre()), $termLower) !== false) {
                    $filtered[] = $p;
                }
            }
        }
    }

    if (empty($filtered)) {
        echo '<p class="no-products-msg">Ez da emaitzarik aurkitu / No se encontraron resultados.</p>';
    } else {
        foreach ($filtered as $p) {
            echo '<article class="produktua-card">';
            echo '<a href="produktua_erakutsi.php?id=' . $p->getId() . '">';
            echo '<img class="produktua-img" src="img/' . $p->getId() . '.jpg" alt="' . htmlspecialchars($p->getNombre()) . '" onerror="this.onerror=null; this.src=\'img/placeholder.jpg\';">';
            echo '<div class="produktua-body">';
            echo '<h3 class="produktua-title">' . htmlspecialchars($p->getNombre()) . '</h3>';
            echo '<p class="produktua-info">' . htmlspecialchars($p->getInformacion()) . '</p>';
            echo '<p class="produktua-price">' . number_format($p->getPrecio(), 2) . ' €';
            if ($p->getDescuento() > 0) {
                echo ' <span class="badge-desc">(-' . $p->getDescuento() . '%)</span>';
            }
            echo '</p></div></a></article>';
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($kategoria->getIzena()); ?> • Rider Shop</title>
    <link rel="stylesheet" href="css/kategoriak.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <li><a href="produktuak_erakutsi.php"><i class="fas fa-th-large"></i> Productos</a></li>
            <li><a href="kategoriak_erakutsi.php" class="active"><i class="fas fa-tags"></i> Categorías</a></li>
            <li><a href="pedidos/pedidos.php">Pedidos</a></li>
            <li><a href="saskia/index.php">Carrito</a></li>
            <li><a href="contacto/index.php">contactar</a></li>
        </ul>
    </nav>

    <div class="hero-section">
        <div>
            <h1><?= htmlspecialchars($kategoria->getIzena()); ?></h1>
            <p>Ikusi gure produktu guztiak kategoria honetan</p>
            <div style="margin-top: 20px;">
                <input type="text" id="search-input" placeholder="Bilatu produktua... / Buscar..."
                    style="padding: 10px 15px; width: 100%; max-width: 400px; border-radius: 25px; border: none; outline: none; box-shadow: 0 2px 5px rgba(0,0,0,0.2); color: #333;">
            </div>
        </div>
    </div>
    <main id="products-container" class="kategoriak-grid">
        <?php if (!$produktuak): ?>
            <p class="no-products-msg">Kategoria honek ez du produkturik / Esta categoría no tiene productos.</p>
        <?php else: ?>
            <?php foreach ($produktuak as $p): ?>
                <article class="produktua-card">
                    <a href="produktua_erakutsi.php?id=<?= $p->getId() ?>">
                        <img class="produktua-img" src="img/<?= $p->getId(); ?>.jpg"
                            alt="<?= htmlspecialchars($p->getNombre()) ?>"
                            onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                        <div class="produktua-body">
                            <h3 class="produktua-title"><?= htmlspecialchars($p->getNombre()) ?></h3>
                            <p class="produktua-info"><?= htmlspecialchars($p->getInformacion()) ?></p>
                            <p class="produktua-price">
                                <?= number_format($p->getPrecio(), 2) ?> €
                                <?php if ($p->getDescuento() > 0): ?>
                                    <span class="badge-desc">(-<?= $p->getDescuento() ?>%)</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Lea Artibai Ikastetxea</p>
    </footer>

    <script>
        $(document).ready(function () {
            $('#search-input').on('input', function () {
                var term = $(this).val();
                var katId = <?= $kat ?>;
                $.ajax({
                    url: 'kategoria_erakutsi.php',
                    type: 'GET',
                    data: { ajax_search: term, kat: katId },
                    success: function (response) {
                        $('#products-container').html(response);
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
</body>

</html>