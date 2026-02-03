<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eskaria Ezabatu</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; text-align: center; }
        .box { background: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: 50px auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 1px solid #ffcccc; }
        h1 { color: #d9534f; margin-top: 0; }
        .warning { background: #fff3cd; color: #856404; padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ffeeba; }
        
        .info { text-align: left; background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        
        .btn { padding: 12px 25px; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; font-size: 1rem; color: white; display: inline-block; }
        .btn-red { background-color: #dc3545; }
        .btn-red:hover { background-color: #c82333; }
        .btn-grey { background-color: #6c757d; }
    </style>
</head>
<body>

<div class="box">
    <h1>⚠️ Ezabatu Eskaria?</h1>
    
    <div class="warning">
        Kontuz! Ekintza hau ezin da desegin.
        (¡Cuidado! Esta acción no se puede deshacer).
    </div>

    <div class="info">
        <p><strong>Eskaria ID:</strong> #<?= $eskaria->getId() ?></p>
        <p><strong>Data:</strong> <?= $eskaria->getData() ?></p>
        <?php if ($bezeroa): ?>
            <p><strong>Bezeroa:</strong> <?= $bezeroa->getIzena() ?> <?= $bezeroa->getAbizenak() ?></p>
        <?php else: ?>
            <p><strong>Bezeroa:</strong> <i>Ezezaguna</i></p>
        <?php endif; ?>
        <p><strong>Guztira:</strong> <?= number_format($eskaria->getGuztira(), 2) ?> €</p>
    </div>

    <form action="" method="POST">
        <button type="submit" name="ezabatu" class="btn btn-red">BAI, Ezabatu betirako</button>
        <br><br>
        <a href="../../index.php" class="btn btn-grey">Ez, Utzi (Volver)</a>
    </form>
</div>

</body>
</html>