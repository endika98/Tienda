<!DOCTYPE html>
    <head>
        <meta charset="UTF-8">
        <title>Albisteak</title>
    </head>
    <body>
        <h1>Administrazio gunea</h1>
        <p><?php echo $login_mezua ?></p> 
        <form action="" method="post">
            <p>
                <label for="erabiltzailea">erabiltzailea</label>
                <input type="text" name="erabiltzailea" id="erabiltzailea">
            </p>
            <p>
                <label for="pasahitza">pasahitza</label>
                <input type="password" name="pasahitza" id="pasahitza">
            </p>
            <p>
                <input type="submit" name="sartu" value="Sartu">
            </p>
        </form>
    </body>
</html>