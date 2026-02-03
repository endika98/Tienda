<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Produktuak • Aldaketarik Ez</title>
</head>
<body>
    <h1>Produktuen Administrazio Gunea</h1>
    <p><a href="../../index.php">Hasiera</a></p>
    
    <h2>Produktua ez da aldatu</h2>
    
    <?php if (isset($_POST['ezeztatu'])): ?>
        <p>Produktuaren aldaketa ezeztatu egin da.</p>
        <p>Datuak ez dira eguneratu eta jatorrizko egoeran mantentzen dira.</p>
    <?php elseif (isset($mezua) && !empty($mezua)): ?>
        <p>Ezin izan da gorde datu-basearen errorea edo balioztapen errorea dela eta. Hau da mezu zehatza:</p>
        <p style="color: red; border: 1px solid red; padding: 10px; font-weight: bold;">
            <?php echo $mezua; ?>
        </p>
    <?php else: ?>
        <p>Ezeztatu duzu edo ez da aldaketarik egin datu-basean.</p>
    <?php endif; ?>
    
    <p><a href="../../index.php">Itzuli Produktuen Zerrendara</a></p>
</body>
</html>