<!DOCTYPE html>
<html lang="eu">
  <head>
    <meta charset="UTF-8">
    <title>Mezua • Ezabatu</title>
  </head>
  <body>
    <h1>Mezuen administrazio gunea</h1>
    <p><a href="../../index.php">Hasiera</a> &gt; Ezabatu</p>

    <h2>Mezua ezabatu</h2>
    <p style="color: red; font-weight: bold;">Ziur zaude mezu hau ezabatu nahi duzula?</p>

    <div class="ficha">
        <h3>Mezuaren datuak:</h3>
        <table>
            <tr>
                <td align="right" width="100"><strong>ID:</strong></td>
                <td><?php echo (int)$mezua->getId(); ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Igorlea:</strong></td>
                <td><?php echo htmlspecialchars($mezua->getIzena() . ' ' . $mezua->getAbizenak()); ?></td>
            </tr>
            <tr>
                <td align="right"><strong>Email:</strong></td>
                <td><?php echo htmlspecialchars($mezua->getEmail()); ?></td>
            </tr>
            <tr>
                <td align="right" valign="top"><strong>Mezua:</strong></td>
                <td><em><?php echo htmlspecialchars($mezua->getKomentarioaren_testua()); ?></em></td>
            </tr>
        </table>
    </div>

    <form action="index.php" method="post" style="margin-top:20px">
        <input type="hidden" name="id" value="<?php echo (int)$mezua->getId(); ?>">
        
        <input type="submit" name="ezabatu" value="BAI, ezabatu" class="btn-bai">
        <input type="submit" name="ezeztatu" value="EZ, ezeztatu" class="btn-ez">
    </form>
 </body>
</html>