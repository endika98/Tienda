<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Saskia • Rider Shop</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <header>
        <div class="logo-container">
            <img src="../img/rideshop.jpg" alt="Logo">
            <h1>Rider Shop</h1>
        </div>
    </header>
    <nav>
        <ul>
            <li><a href="../index.php"><i class="fas fa-home"></i> Inicio</a></li>
            <li><a href="../produktuak_erakutsi.php"><i class="fas fa-th-large"></i> Productos</a></li>
            <li><a href="../kategoriak_erakutsi.php"><i class="fas fa-tags"></i> Categorías</a></li>
            <li><a href="../pedidos/pedidos.php"><i class="fas fa-box-open"></i> Pedidos</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-shopping-cart"></i> Carrito</a></li>
            <li><a href="../contacto/index.php"><i class="fas fa-envelope"></i> Contactar</a></li>
        </ul>
    </nav>

    <main style="padding: 20px;">
        <h2>Zure Saskia</h2>
        <hr>

        <?php

        if (count($saskia->getDetaileak()) > 0) {
            ?>
            <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; border-collapse: collapse;">
                <tr style="background-color: #f2f2f2;">
                    <th>Irudia</th>
                    <th>Produktua</th>
                    <th>Prezioa</th>
                    <th>Kopurua</th>
                    <th>Guztira</th>
                    <th>Ezabatu</th>
                </tr>

                <?php

                foreach ($saskia->getDetaileak() as $detailea) {
                    $prod = $detailea->getProduktua();
                    ?>
                    <tr>
                        <td style="text-align: center;">
                            <img src="../img/<?= $prod->getId() ?>.jpg" style="width: 50px;"
                                onerror="this.src='../img/placeholder.jpg'">
                        </td>
                        <td><?= $prod->getNombre() ?></td>
                        <td><?= number_format($prod->getPrecio(), 2) ?> €</td>

                        <td style="text-align: center;">
                            <div style="display: flex; justify-content: center; align-items: center; gap: 5px;">
                                <form action="index.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="id" value="<?= $prod->getId() ?>">
                                    <input type="hidden" name="action" value="restar">
                                    <button type="submit" style="cursor: pointer; padding: 2px 8px;">-</button>
                                </form>

                                <span style="font-weight: bold; min-width: 20px;"><?= $detailea->getKopurua() ?></span>

                                <form action="index.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="id" value="<?= $prod->getId() ?>">
                                    <input type="hidden" name="action" value="sumar">
                                    <button type="submit" style="cursor: pointer; padding: 2px 8px;">+</button>
                                </form>
                            </div>
                        </td>

                        <td><?= number_format($detailea->getGuztira(), 2) ?> €</td>

                        <td style="text-align: center;">
                            <form action="index.php" method="POST" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $prod->getId() ?>">
                                <input type="hidden" name="action" value="eliminar">
                                <button type="submit"
                                    style="color: red; cursor: pointer; border: none; background: none; font-size: 1.2em;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>

                <tr style="background-color: #333; color: white; font-weight: bold;">
                    <td colspan="4" style="text-align: right; padding-right: 20px;">GUZTIRA:</td>
                    <td colspan="2" style="font-size: 1.2em;">
                        <?= number_format($saskia->getGuztira(), 2) ?> €
                    </td>
                </tr>

            </table>

            <div style="margin-top: 20px; text-align: right; display: flex; justify-content: space-between;">
                <a href="../index.php" class="btn" style="background-color: #666;">Jarraitu Erosten</a>

                <form action="eskaria_tramitatu.php" method="POST">
                    <button type="submit" class="btn">Eskaria Tramitatu <i class="fas fa-arrow-right"></i></button>
                </form>
            </div>

        <?php } else { ?>
            <div style="text-align: center; padding: 50px;">
                <p>Saskia hutsik dago (El carrito está vacío).</p>
                <br>
                <a href="../index.php" class="btn">Hasi erosten</a>
            </div>
        <?php } ?>

    </main>

    <footer>
        <p>&copy; 2025 Rider Shop.</p>
    </footer>

</body>

</html>