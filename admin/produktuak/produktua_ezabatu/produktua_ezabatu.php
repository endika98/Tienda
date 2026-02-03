<?php 
$id = $produktua->getId();
$irudi_bidea = "../../../img/" . $id . ".jpg"; 

$irudi_existitzen_da = file_exists($irudi_bidea);
?>
<!DOCTYPE html>
<html lang="eu">
  <head>
    <meta charset="UTF-8">
    <title>Produktuak • Ezabatu</title>
  </head>
  <body>
    <h1>produktuen administrazio gunea</h1>
    <p><a href="../..">Hasiera</a></p>

    <h2>Produktua ezabatu</h2>
    <p>Ziur zaude produktu hau ezabatu nahi duzula? / ¿Seguro que quieres borrarla?</p>

    <table cellspacing="5" cellpadding="5" border="1">
      <tr>
        <td align="right"><strong>ID:</strong></td>
        <td><?php echo (int)$id; ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Izena / Nombre:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getNombre()); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Marka / Marca:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getMarca()); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Modeloa / Modelo:</strong></td>
        <td><?php echo htmlspecialchars($produktua->getModelo()); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Informazioa / Información:</strong></td>
        <td><?php echo nl2br(htmlspecialchars($produktua->getInformacion())); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Prezioa / Precio:</strong></td>
        <td><?php echo number_format($produktua->getPrecio(), 2) . ' €'; ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Deskontua / Descuento:</strong></td>
        <td><?php echo (int)$produktua->getDescuento() . ' %'; ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Irudia / Imagen:</strong></td>
        <td>
            <?php if ($irudi_existitzen_da): ?>
                <img src="../../img/<?php echo $id; ?>.jpg" alt="Produktua <?php echo $id; ?>" style="max-width: 150px; height: auto;">
            <?php else: ?>
                Irudia ez da aurkitu.
            <?php endif; ?>
        </td>
      </tr>
    </table>

    <form action="index.php" method="post" style="margin-top:12px">
      <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
      <input type="submit" name="ezabatu" value="BAI, ezabatu">
      <input type="submit" name="ezeztatu" value="EZ, ezeztatu">
      <a href="../.." style="margin-left:12px">Itzuli</a>
    </form>
  </body>
</html>