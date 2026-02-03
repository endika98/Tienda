<?php
require('klaseak/com/leartik/ense/produktuak/Produktua.php');

require('klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');


use com\leartik\ense\produktuak\ProduktuakDB;
$produktuak = ProduktuakDB::selectProduktuak();

if (isset($_GET['ajax_search'])) {
    $term = trim($_GET['ajax_search']);
    $filtered = [];

    if (is_array($produktuak)) {
        if ($term === '') {
            $filtered = $produktuak;
        } else {
            $termLower = strtolower($term);
            $startsWith = [];
            $contains = [];

            foreach ($produktuak as $p) {
                $nameLower = strtolower($p->getNombre());
                if (strpos($nameLower, $termLower) === 0) {
                    $startsWith[] = $p;
                } elseif (strpos($nameLower, $termLower) !== false) {
                    $contains[] = $p;
                }
            }
            $filtered = array_merge($startsWith, $contains);
        }
    }

    if (empty($filtered)) {
        echo '<p class="no-products-msg">No se encontraron resultados.</p>';
    } else {
        echo '<h1><i class="fas fa-search"></i> Bilaketaren emaitzak</h1>';
        echo '<div class="cards-container">';
        foreach ($filtered as $p) {
            $precio_original = $p->getPrecio();
            $descuento_porcentaje = $p->getDescuento();
            $precio_final = $precio_original * (1 - ($descuento_porcentaje / 100));

            echo '<a href="produktua_erakutsi.php?id=' . $p->getId() . '" class="product-card">';
            if ($p->getNovedad() == 1)
                echo '<span class="novedad-tag">New</span>';
            if ($descuento_porcentaje > 0)
                echo '<span class="discount-tag">-' . (int) $descuento_porcentaje . '%</span>';

            echo '<img src="img/' . $p->getId() . '.jpg" alt="' . htmlspecialchars($p->getNombre()) . '" onerror="this.onerror=null; this.src=\'img/placeholder.jpg\';">';
            echo '<div class="product-card-body">';
            echo '<h3>' . htmlspecialchars($p->getNombre()) . '</h3>';
            echo '<p>' . htmlspecialchars(substr($p->getInformacion(), 0, 70)) . '...</p>';
            echo '<div class="price-container">';
            if ($descuento_porcentaje > 0) {
                echo '<span class="old-price">' . number_format($precio_original, 2) . ' €</span>';
                echo '<span class="price">' . number_format($precio_final, 2) . ' €</span>';
            } else {
                echo '<span class="price">' . number_format($precio_original, 2) . ' €</span>';
            }
            echo '</div></div></a>';
        }
        echo '</div>';
    }
    exit;
}

$ofertas = [];
$otros = [];

if (is_array($produktuak)) {
    foreach ($produktuak as $produktua) {

        if ((int) $produktua->getDescuento() > 0) {
            $ofertas[] = $produktua;
        } else {
            $otros[] = $produktua;
        }
    }
}

usort($ofertas, fn($a, $b) => $b->getDescuento() <=> $a->getDescuento());
?>

<?php
$pagina_activa = 'produktuak';
$show_hero = false; // Custom hero
$css_adicionales = ['produktuak.css'];
include 'includes/header_publico.php';
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="hero-section">
    <div>
        <h1>Gure Produktu guztiak</h1>
        <p>Aurkitu gure eskaintza zabala, azken produktuak eta deskontu esklusiboak.</p>
        <div style="margin-top: 20px;">
            <input type="text" id="search-input" placeholder="Bilatu produktua... / Buscar..."
                style="padding: 10px 15px; width: 100%; max-width: 400px; border-radius: 25px; border: none; outline: none; box-shadow: 0 2px 5px rgba(0,0,0,0.2); color: #333;">
        </div>
    </div>
</div>

<main class="main-grid-layout produktuak-main-grid">

    <div class="grid-alboko-menua grid-kaxa">
        <h2><i class="fas fa-info-circle"></i> Nortzuk Garen</h2>
        <a href="unete.php" class="btn-sidebar"><i class="fas fa-user-plus"></i> Únete a nosotros</a>
        <a href="sobrenosotros.php" class="btn-sidebar"><i class="fas fa-users"></i> Sobre nosotros</a>
        <a href="comollegar.php" class="btn-sidebar"><i class="fas fa-map-marker-alt"></i> Cómo llegar</a>
    </div>

    <div class="grid-eduki-nagusia grid-kaxa produktuak-edukia" id="produktuak-container">

        <h1 class="ofertas-h1"><i class="fas fa-percent"></i> Eskaintza Bereziak</h1>
        <?php if (!empty($ofertas)): ?>
            <div class="cards-container">
                <?php foreach ($ofertas as $p): ?>
                    <?php
                    $precio_original = $p->getPrecio();
                    $descuento_porcentaje = $p->getDescuento();
                    $precio_final = $precio_original * (1 - ($descuento_porcentaje / 100));
                    ?>
                    <a href="produktua_erakutsi.php?id=<?= $p->getId() ?>" class="product-card">
                        <span class="discount-tag">-<?= (int) $descuento_porcentaje ?>%</span>
                        <img src="img/<?= $p->getId(); ?>.jpg" alt="<?= htmlspecialchars($p->getNombre()) ?>"
                            onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                        <div class="product-card-body">
                            <h3><?= htmlspecialchars($p->getNombre()) ?></h3>
                            <p><?= htmlspecialchars(substr($p->getInformacion(), 0, 70)) ?>...</p>
                            <div class="price-container">
                                <span class="old-price"><?= number_format($precio_original, 2) ?> €</span>
                                <span class="price"><?= number_format($precio_final, 2) ?> €</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-products-msg">Momentuz ez dago eskaintza berezirik.</p>
        <?php endif; ?>

        <div class="section-divider"></div>

        <h1><i class="fas fa-th-list"></i> Produktu guztiak</h1>
        <?php if (!empty($otros)): ?>
            <div class="cards-container">
                <?php foreach ($otros as $p): ?>
                    <a href="produktua_erakutsi.php?id=<?= $p->getId() ?>" class="product-card">
                        <?php if ($p->getNovedad() == 1): ?>
                            <span class="novedad-tag">New</span>
                        <?php endif; ?>
                        <img src="img/<?= $p->getId(); ?>.jpg" alt="<?= htmlspecialchars($p->getNombre()) ?>"
                            onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                        <div class="product-card-body">
                            <h3><?= htmlspecialchars($p->getNombre()) ?></h3>
                            <p><?= htmlspecialchars(substr($p->getInformacion(), 0, 70)) ?>...</p>
                            <div class="price-container">
                                <span class="price"><?= number_format($p->getPrecio(), 2) ?> €</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-products-msg">Ez da produkturik aurkitu katalogoan.</p>
        <?php endif; ?>
    </div>

    <div class="grid-publizitatea grid-kaxa">
        <h2><i class="fas fa-percent"></i> Eskaintza Bereziak</h2>
        <p>Ez galdu gure deskontu bereziak! Izena eman gure buletinean eta jaso eskaintza esklusiboak.</p>
        <a href="consigueTuDescuento.php" class="btn-offer"><i class="fas fa-gift"></i> Consigue tu descuento</a>

        <div class="section-divider" style="margin: 25px 0;"></div>

        <h2><i class="fas fa-headset"></i> Kontaktua</h2>
        <p>Zalantzarik baduzu, jarri gurekin harremanetan:</p>
        <p class="contact-info"><i class="fas fa-envelope"></i> info@ridershop.com</p>
        <p class="contact-info"><i class="fas fa-phone"></i> +34 946 000 000</p>
        <a href="contacto.php" class="btn-offer btn-contact"><i class="fas fa-paper-plane"></i> Ponte en
            contacto</a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>
<script>
    $(document).ready(function () {
        $('#search-input').on('input', function () {
            var term = $(this).val();
            $.ajax({
                url: 'produktuak_erakutsi.php',
                type: 'GET',
                data: { ajax_search: term },
                success: function (response) {
                    $('#produktuak-container').html(response);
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