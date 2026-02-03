<?php 


?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Produktua • Ez da gorde</title>
    </head>
    <body>
        <h1>Administrazio gunea</h1>
        <p><a href="../../index.php">Hasiera</a> &gt;</p>
        <h2>Produktu berria</h2>
        <p style="color: red; font-weight: bold;">Produktua EZ da gorde. Baliteke datu-baseko errorea edo sartutako datuekin arazoren bat egotea.</p>
        
        <p>Gordetzen saiatu zaren datuak:</p>
        <table cellspacing="5" cellpadding="5" border="1">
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
                <td align="right"><strong>Prezioa:</strong></td>
                <td><?php echo number_format((float)$produktua->getPrecio(), 2) . ' €'; ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Deskontua:</strong></td>
                <td><?php echo (int)$produktua->getDescuento() . ' %'; ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Novedad:</strong></td>
                <td><?php echo $produktua->getNovedad() ? 'BAI' : 'EZ'; ?></td>
            </tr>
        </table>

        <p><a href="../produktu_berria">Berriro saiatu produktu bat sortzen</a></p>
    </body>
</html>