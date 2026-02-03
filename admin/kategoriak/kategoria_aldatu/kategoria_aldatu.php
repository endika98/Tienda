<!DOCTYPE html>
<html lang="eu">
<head>
  <meta charset="UTF-8">
  <title>Kategoria • Aldatu</title>
</head>
<body>
  <h1>Kategoria aldatu</h1>
  <p><a href="../../index.php">itxuli</a></p>

  <table border="0" cellpadding="4" cellspacing="0">
    <tr>
      <td><strong>ID:</strong></td>
      <td><?php echo (int)$kategoria->getId(); ?></td>
    </tr>
  </table>

  <form action="index.php" method="post">
    <input type="hidden" name="id" value="<?php echo (int)$kategoria->getId(); ?>">

    <p>
      <label>Izena<br>
        <input type="text" name="izena" value="<?php echo htmlspecialchars($kategoria->getIzena()); ?>">
      </label>
    </p>

    <p>
      <input type="submit" name="gorde" value="Gorde">
      <input type="submit" name="ezeztatu" value="Ezeztatu">
      <a href="../..">Itzuli</a>
    </p>
  </form>
</body>
</html>
