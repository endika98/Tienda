<?php
require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once('../klaseak/com/leartik/ense/denda/Detailea.php');

session_start();

if (!isset($_SESSION['pedido_finalizado_id'])) {
    header("Location: ../index.php");
    exit();
}

$ref = $_SESSION['pedido_finalizado_id'];
$items = $_SESSION['pedido_finalizado_items'];
$total = $_SESSION['pedido_finalizado_total'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eskaria Eginda • Rider Shop</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .success-box { text-align: center; padding: 40px; }
        .success-icon { font-size: 5em; color: #28a745; margin-bottom: 20px; }
        .order-summary { max-width: 600px; margin: 30px auto; text-align: left; border: 1px solid #eee; padding: 20px; }
    </style>
</head>
<body>
    <header>
        <div class="logo-container"><img src="../img/rideshop.jpg"><h1>Rider Shop</h1></div>
    </header>

    <main class="success-box">
        
        <i class="fas fa-check-circle success-icon"></i>
        <h1>Eskerrik asko! Zure eskaera jaso dugu.</h1>
        <p style="font-size: 1.2em;">Zure erreferentzia zenbakia:</p>
        <h2 style="font-size: 3em; margin: 10px 0; color: #333;">#<?= $ref ?></h2>
        
        <div class="order-summary">
            <h3><i class="fas fa-list"></i> Erosketaren laburpena:</h3>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($items as $detailea): 
                    $p = $detailea->getProduktua();
                ?>
                <li style="border-bottom: 1px solid #eee; padding: 10px 0; display: flex; justify-content: space-between;">
                    <span>
                        <strong><?= $detailea->getKopurua() ?>x</strong> 
                        <?= htmlspecialchars($p->getNombre()) ?>
                    </span>
                    <span><?= number_format($detailea->getGuztira(), 2) ?> €</span>
                </li>
                <?php endforeach; ?>
            </ul>
            <div style="text-align: right; font-size: 1.5em; margin-top: 20px; border-top: 2px solid #333; padding-top: 10px;">
                <strong>Totala: <?= number_format($total, 2) ?> €</strong>
            </div>
        </div>

        <a href="../index.php" class="btn-primary">Itzuli Dendara</a>

    </main>
</body>
</html>