<!DOCTYPE html>
<html lang="eu">
  <head>
    <meta charset="UTF-8">
    <title>Kategoriak • Ezabatu</title>
  </head>
  <body>
    <h1>Kategorien administrazio gunea</h1>
    <p><a href="../..">Hasiera</a></p>

    <h2>Kategoria ezabatu</h2>
    <p>Ziur zaude albiste hau ezabatu nahi duzula?</p>

    <table cellspacing="5" cellpadding="5" border="1">
      <tr>
        <td align="right"><strong>ID:</strong></td>
        <td><?php echo (int)$kategoria->getId(); ?></td>
       </tr>
      <tr>
        <td align="right"><strong>Izena</strong></td>
        <td><?php echo htmlspecialchars($kategoria->getIzena()); ?></td>
       </tr>
    </table>

    <form action="index.php" method="post" style="margin-top:12px">
    <input type="hidden" name="id" value="<?php echo (int)$kategoria->getId(); ?>"> 
    <input type="submit" name="ezabatu" value="BAI, ezabatu">
    <input type="submit" name="ezeztatu" value="EZ, ezeztatu">
    <a href="../.." style="margin-left:12px">Itzuli</a>
 </form>
 </body>
</html>