<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>kategoriak</title>
    </head>
    <body>
        <h1>kategorien administrazio gunea</h1>
        <p><a href="../..">Hasiera</a> &gt;</p>
        <h2>Kategoria berria</h2>
        <p><?php echo $mezua ?></p>
        <form action="index.php" method="post">
            <p>
                <label for="izena">Izena:</label>
                <input type="text" id="izena" name="izena" size="50" maxlength="255" value="<?php $izena ?>">
            </p>
            <input type="submit" name="gorde" value="Gorde">
            </p>
        </form>
    </body>
</html>