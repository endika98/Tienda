<?php
// pedidos/pedidos.php

// 1. Imports FIRST
require_once('../klaseak/com/leartik/ense/bezeroak/Bezeroa.php');
require_once('../klaseak/com/leartik/ense/denda/Eskaria.php');
require_once('../klaseak/com/leartik/ense/denda/Detailea.php');
require_once('../klaseak/com/leartik/ense/denda/EskariaDB.php');
require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php');

use com\leartik\ense\bezeroak\Bezeroa;
use com\leartik\ense\denda\EskariaDB;

// 2. Session SECOND
session_start();

// 3. Logic
$usuario = null;
$eskariak = [];

if (isset($_SESSION['erabiltzailea'])) {
    $usuario = $_SESSION['erabiltzailea'];
    // Fetch orders if user is logged in
    $eskariak = EskariaDB::selectEskariakByBezeroa($usuario->getId());
}

// Global variables for header
$ruta_base = '../';
$pagina_activa = 'pedidos';
?>
<?php include('../includes/header_publico.php'); ?>

<main style="padding: 20px; max-width: 1000px; margin: 0 auto; min-height: 60vh;">

    <?php if ($usuario): ?>
        <!-- LOGGED IN USER VIEW -->
        <h2>Arratsalde on, <?= htmlspecialchars($usuario->getIzena()) ?>!</h2>
        <p>Hemen duzu zure eskaeren historia:</p>
        <hr style="margin-bottom: 30px;">

        <?php if (empty($eskariak)): ?>
            <div style="text-align: center; padding: 50px;">
                <p>Oraindik ez duzu eskaririk egin.</p>
                <br>
                <a href="../index.php" class="btn">Hasi erosten</a>
            </div>
        <?php else: ?>

            <div style="display: flex; flex-direction: column; gap: 30px;">
                <?php foreach ($eskariak as $eskaria): ?>
                    <div
                        style="border: 1px solid #ddd; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">

                        <!-- Header del Pedido -->
                        <div
                            style="background-color: #f2f2f2; padding: 15px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd;">
                            <div>
                                <span style="font-weight: bold; font-size: 1.1em;">Eskaria #<?= $eskaria->getId() ?></span>
                                <span style="margin: 0 10px; color: #999;">|</span>
                                <span style="color: #666;"><i class="far fa-calendar-alt"></i> <?= $eskaria->getData() ?></span>
                                <span style="margin: 0 10px; color: #999;">|</span>
                                <?php if ($eskaria->getEgoera() == 1): ?>
                                    <span style="color: green; font-weight: bold;"><i class="fas fa-check-circle"></i>
                                        Bidalita</span>
                                <?php else: ?>
                                    <span style="color: orange; font-weight: bold;"><i class="fas fa-clock"></i>
                                        Prestatzen...</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-weight: bold; font-size: 1.2em; color: #333;">
                                <?= number_format($eskaria->getGuztira(), 2) ?> €
                            </div>
                        </div>

                        <!-- Tabla de Detalles (estilo Saskia) -->
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="background-color: #fafafa; font-size: 0.9em; text-transform: uppercase; color: #666;">
                                <th style="padding: 10px; text-align: left;">Produktua</th>
                                <th style="padding: 10px; text-align: center;">Prezioa</th>
                                <th style="padding: 10px; text-align: center;">Kopurua</th>
                                <th style="padding: 10px; text-align: right;">Guztira</th>
                            </tr>

                            <?php foreach ($eskaria->getDetaileak() as $detailea): ?>
                                <?php $prod = $detailea->getProduktua(); ?>
                                <tr style="border-top: 1px solid #eee;">
                                    <td style="padding: 10px; display: flex; align-items: center; gap: 15px;">
                                        <img src="../img/<?= $prod->getId() ?>.jpg"
                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #eee;"
                                            onerror="this.src='../img/placeholder.jpg'">
                                        <span><?= htmlspecialchars($prod->getNombre()) ?></span>
                                    </td>
                                    <td style="padding: 10px; text-align: center; color: #666;">
                                        <?= number_format($prod->getPrecio(), 2) ?> €
                                    </td>
                                    <td style="padding: 10px; text-align: center; font-weight: bold;">
                                        <?= $detailea->getKopurua() ?>
                                    </td>
                                    <td style="padding: 10px; text-align: right; font-weight: bold;">
                                        <?= number_format($detailea->getGuztira(), 2) ?> €
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    <?php else: ?>
        <!-- GUEST VIEW -->
        <div
            style="text-align: center; padding: 60px 20px; border: 1px solid #eee; border-radius: 10px; background: #fafafa; margin-top: 20px;">
            <i class="fas fa-lock" style="font-size: 4em; color: #ccc; margin-bottom: 20px;"></i>
            <h2 style="margin-bottom: 10px;">Kontura sartu</h2>
            <p style="color: #666; margin-bottom: 30px;">Zure eskariak ikusteko saioa hasi behar duzu.</p>

            <a href="../login/index.php" class="btn" style="text-decoration: none;">
                <i class="fas fa-sign-in-alt"></i> Saioa Hasi
            </a>
            <br><br>
            <p style="font-size: 0.9em;">Ez duzu konturik? <a href="../login/erregistroa.php"
                    style="color: #333; font-weight: bold;">Erregistratu hemen</a></p>
        </div>
    <?php endif; ?>

</main>

<footer>
    <p>&copy; <?= date('Y') ?> Rider Shop.</p>
</footer>

</body>

</html>