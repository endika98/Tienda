<!DOCTYPE html>
<html lang="eu">
<head>
  <meta charset="UTF-8">
  <title>Kategoria • Aldatuta</title>
</head>
<body>
  <h1>Kategoria aldatuta</h1>
  <p><a href="../../index.php">Itzuli albisteen zerrendara</a></p>
  <br>
      <table cellspacing="5" cellpadding="5" border="1">
      <tr>
        <td align="right"><strong>ID:</strong></td>
        <td><?php echo (int)$kategoria->getId(); ?></td>
      </tr>
      <tr>
        <td align="right"><strong>Izena:</strong></td>
        <td><?php echo nl2br(htmlspecialchars($kategoria->getIzena())); ?></td>
      </tr>
    </table>
</body>
</html>
