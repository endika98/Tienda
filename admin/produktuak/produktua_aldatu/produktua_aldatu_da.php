<?php



$id = $produktua->getId();
$irudi_bidea_erlatiboa = "../../../img/" . $id . ".jpg";
$irudi_existitzen_da = file_exists(__DIR__ . '/../../../img/' . $id . '.jpg');
?>
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Produktua • Aldatuta</title>
</head>
<body>
    <h1>Produktua arrakastaz aldatuta</h1>
    <p><a href="../../index.php">Itzuli produktuen zerrendara</a></p>
    
    <?php if (!empty($mezua)): ?>
        <p style="color: orange; border: 1px solid orange; padding: 10px; font-weight: bold;">
             **Oharra:** <?php echo $mezua; ?>
        </p>
    <?php endif; ?>

    <hr>
    <h3>Eguneratutako Datuak:</h3>
    
    <?php if ($irudi_existitzen_da): ?>
        <div style="margin-bottom: 10px;">
            <strong>Irudia:</strong><br>
            <img src="<?php echo $irudi_bidea_erlatiboa; ?>" alt="Produktua <?php echo $id; ?>" style="max-width: 150px; height: auto; border: 1px solid #000;" onerror="this.onerror=null; this.src='../../../img/placeholder.jpg';">
        </div>
    <?php endif; ?>

    <table cellspacing="5" cellpadding="5" border="1">
    <tr>
        <td align="right"><strong>ID:</strong></td>
        <td><?php echo (int)$produktua->getId(); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Izena (Nombre):</strong></td>
        <td><?php echo htmlspecialchars($produktua->getNombre()); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Marka:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getMarca()); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Modeloa:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getModelo()); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Kategoria:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getKategoria()); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Urtea (Año):</strong></td>
        <td><?php echo htmlspecialchars($produktua->getAnio()); ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Prezioa (€):</strong></td>
        <td><?php echo number_format((float)$produktua->getPrecio(), 2, ',', '.') . " €"; ?></td>
    </tr>
    <tr>
        <td align="right"><strong>Deskontua (%):</strong></td>
        <td><?php echo (int)$produktua->getDescuento(); ?> %</td>
    </tr>
    <tr>
        <td align="right"><strong>Berritasuna:</strong></td>
        <td><?php echo ((bool)$produktua->getNovedad() ? 'Bai (Sí)' : 'Ez (No)'); ?></td>
    </tr>
    <tr>
        <td align="right" valign="top"><strong>Informazioa:</strong></td>
        <td><?php echo nl2br(htmlspecialchars($produktua->getInformacion())); ?></td>
    </tr>
    </table>
</body>
</html>