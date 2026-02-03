<?php 
?>
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Errorea • ID Baliogabea</title>
</head>
<body>
    <h1>produktuen administrazio gunea</h1>
    <p><a href="../..">Hasiera</a></p>
    
    <h2>Errorea: Produktu ID Baliogabea</h2>
    
    <?php if (isset($id)): ?>
        <p>Ezin izan da produktu bat aurkitu <strong>ID <?php echo htmlspecialchars($id); ?></strong> zenbakiarekin datu-basean.</p>
        <p>Baliteke produktua dagoeneko ezabatuta egotea edo IDa okerra izatea.</p>
    <?php else: ?>
        <p>Produktuaren IDa ez da zehaztu, edo eskatutako IDa ez da baliagarria.</p>
    <?php endif; ?>
    
    <p>Mesedez, itzuli <a href="../..">hasierara</a>.</p>
</body>
</html>