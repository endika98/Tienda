<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eskaria Editatu</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .box { background: white; padding: 20px; border-radius: 8px; max-width: 700px; margin: 0 auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        
        .info-group { margin-bottom: 20px; padding: 15px; background: #e9ecef; border-radius: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: white; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        
        .actions { margin-top: 20px; text-align: center; padding-top: 20px; border-top: 1px solid #eee; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; font-size: 1rem; color: white;}
        .btn-green { background-color: #28a745; }
        .btn-grey { background-color: #6c757d; }
        
        label.check-label { display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 1.2em; cursor: pointer; }
        input[type="checkbox"] { transform: scale(1.5); }
    </style>
</head>
<body>

<div class="box">
    <h1>Eskaria Kudeatu (#<?= $eskaria->getId() ?>)</h1>

    <div class="info-group">
        <h3>👤 Bezeroa</h3>
        <?php if ($bezeroa): ?>
            <p><strong>Izena:</strong> <?= $bezeroa->getIzena() ?> <?= $bezeroa->getAbizenak() ?></p>
            <p><strong>Email:</strong> <?= $bezeroa->getEmaila() ?></p>
            <p><strong>Helbidea:</strong> <?= $bezeroa->getHelbidea() ?>, <?= $bezeroa->getPostaKodea() ?> <?= $bezeroa->getHerria() ?></p>
        <?php else: ?>
            <p style="color:red;">Bezero hau ezabatua izan da.</p>
        <?php endif; ?>
    </div>

    <h3>🛒 Erosketaren Edukia</h3>
    <table>
        <thead>
            <tr>
                <th>Produktua</th>
                <th>Kop.</th>
                <th>Prezioa</th>
                <th>Totala</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($eskaria->getDetaileak() as $linea): 
                $prod = $linea->getProduktua();
            ?>
            <tr>
                <td><?= $prod ? $prod->getNombre() : '<i>Ezabatua</i>' ?></td>
                <td><?= $linea->getKopurua() ?></td>
                <td><?= $prod ? $prod->getPrecio() : 0 ?> €</td>
                <td><?= number_format(($prod ? $prod->getPrecio() : 0) * $linea->getKopurua(), 2) ?> €</td>
            </tr>
            <?php endforeach; ?>
            <tr style="background: #eee; font-weight: bold;">
                <td colspan="3" style="text-align: right;">GUZTIRA:</td>
                <td><?= number_format($eskaria->getGuztira(), 2) ?> €</td>
            </tr>
        </tbody>
    </table>

    <form action="" method="POST" class="actions">
        
        <label class="check-label">
            <input type="checkbox" name="egoera_check" value="1" <?= ($eskaria->getEgoera() == 1) ? 'checked' : '' ?>>
            <span>Eskaria bidalita dago? (Enviado)</span>
        </label>
        
        <br><br>

        <button type="submit" name="gorde" class="btn btn-green">Gorde Aldaketak</button>
        <a href="../../index.php" class="btn btn-grey">Atzera</a>
    </form>
</div>

</body>
</html>