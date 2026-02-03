<?php 

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Produktua • Gordeta</title>
    </head>
    <body>
        <h1>Administrazio gunea</h1>
        <p><a href="../../index.php">Hasiera</a> &gt;</p>
        <h2>Produktua gorde da</h2>
        <p>Produktua datu-basean arrakastaz gorde da. Sartutako datuak:</p>
        
        <table cellspacing="5" cellpadding="5" border="1">
            <tr>
                <td align="right"><strong>ID berria:</strong></td>
                <td><?php echo $azken_id ?? 'Ezezaguna'; ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Izena:</strong></td>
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
                <td align="right"><strong>Urtea:</strong></td>
                <td><?php echo (int)$produktua->getAnio(); ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Informazioa:</strong></td>
                <td><?php echo nl2br(htmlspecialchars($produktua->getInformacion())); ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Irudia:</strong></td>
                <td>
                    <?php 
                    
                    if (($irudi_kudeaketa ?? false) && ($azken_id ?? 0) > 0) {
                        
                        $irudi_bidea = "../../../img/" . $azken_id . ".jpg";
                        echo '<img src="' . $irudi_bidea . '" alt="Produktua ' . $azken_id . '" style="max-width: 150px; height: auto;"><br>';
                        echo 'Fitxategia: ' . $azken_id . '.jpg';
                    } else {
                        echo 'Ez da irudirik kargatu edo IDa ezin izan da lortu.';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td align="right"><strong>Prezioa:</strong></td>
                <td><?php echo number_format($produktua->getPrecio(), 2) . ' €'; ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Deskontua:</strong></td>
                <td><?php echo (int)$produktua->getDescuento() . ' %'; ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Novedad:</strong></td>
                <td><?php echo $produktua->getNovedad() ? 'EZ' : 'BAI'; ?></td>
            </tr>
        </table>
        
        <p><a href="../produktu_berria">Beste produktu bat sortu</a></p>
    </body>
</html>