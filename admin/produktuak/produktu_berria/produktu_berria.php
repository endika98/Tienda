<?php 

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Produktua • Berria</title>
        <style>
            .mezua-gorriz { color: red; font-weight: bold; }
            #deskontua-eremua.disabled { opacity: 0.5; pointer-events: none; }
        </style>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
    </head>
    <body>
        <h1>produktuen administrazio gunea</h1>
        <p><a href="../../index.php">Hasiera</a> &gt;</p>
        <h2>produktu berria</h2>
        
        <p class="mezua-gorriz"><?php echo $mezua ?? ''; ?></p>
        
        <form action="index.php" method="post" enctype="multipart/form-data">
            
            <p>
                <label for="nombre">Izena:</label>
                <input type="text" id="nombre" name="nombre" size="50" maxlength="255" value="<?php echo htmlspecialchars($nombre ?? ''); ?>">
            </p>
            
            <p>
                <label for="marca">Marka:</label>
                <input type="text" id="marca" name="marca" size="50" value="<?php echo htmlspecialchars($marca ?? ''); ?>">
            </p>
            
            <p>
                <label for="modelo">Modeloa:</label>
                <input type="text" id="modelo" name="modelo" size="50" value="<?php echo htmlspecialchars($modelo ?? ''); ?>">
            </p>
            
            <p>
                <label for="kategoria">Kategoria:</label>
                <select id="kategoria" name="kategoria">
                    <option value="0">--- Aukeratu Kategoria Bat ---</option>
                    <?php 
                    $kategoria_hautatua = $kategoria ?? 0;
                    foreach ($kategoriak_lista as $kat): ?>
                      <?php 
                        $kat_id = (int)$kat->getId();
                        $kat_izena = htmlspecialchars($kat->getIzena());
                        $selected = ($kategoria_hautatua == $kat_id) ? 'selected' : '';
                      ?>
                      <option value="<?php echo $kat_id; ?>" <?php echo $selected; ?>>
                        <?php echo $kat_izena; ?>
                      </option>
                    <?php endforeach; ?>
                </select>
            </p>
            
            <p>
                <label for="anio">Urtea (AAAA):</label>
                <input type="number" id="anio" name="anio" size="10" value="<?php echo htmlspecialchars($anio ?? ''); ?>">
            </p>

            <p>
                <label for="informacion">Informazioa (Xehetasunak):</label>
                <textarea name="informacion" id="informacion"><?php echo htmlspecialchars($informacion ?? ''); ?></textarea>
            </p>

            <p>
                <label for="irudia">Kargatu irudia (JPG/PNG/GIF):</label>
                <input type="file" id="irudia" name="irudia" accept="image/jpeg, image/png, image/gif">
            </p>
            
            <p>
                <label for="precio">Prezioa:</label>
                <input type="text" id="precio" name="precio" size="10" value="<?php echo htmlspecialchars($precio ?? ''); ?>">
            </p>

            <p id="deskontua-eremua">
                <label for="descuento">Deskontua (%):</label>
                <input type="number" id="descuento" name="descuento" size="5" value="<?php echo htmlspecialchars($descuento ?? 0); ?>">
            </p>

            <p>
                <label for="novedad">Produktu Berria da (Novedad):</label>
                <input type="checkbox" id="novedad" name="novedad" value="1" <?php echo ($novedad ?? 0) ? 'checked' : ''; ?>>
            </p>
            
            <p>
                <input type="submit" name="gorde" value="Gorde">
                <input type="button" value="ez, ezeztatu" onclick="window.location.href='../../index.php'">
            </p>
        </form>

        <script>
        $(document).ready(function() {
            
            const $novedadCheckbox = $('#novedad');
            const $descuentoInput = $('#descuento');
            const $descuentoContainer = $('#deskontua-eremua');

            function toggleDescuento() {
                if ($novedadCheckbox.is(':checked')) {
                    $descuentoInput.val(0);
                    $descuentoInput.prop('disabled', true);
                    $descuentoContainer.addClass('disabled');
                } else {
                    $descuentoInput.prop('disabled', false);
                    $descuentoContainer.removeClass('disabled');
                }
            }

            toggleDescuento();

            $novedadCheckbox.on('change', toggleDescuento);
            
            // AJAX Formularioa: Argazkia ez galtzeko errorea ematen badu
            $('form').on('submit', function(e) {
                e.preventDefault(); // Ez utzi orria birkargatzen
                var formData = new FormData(this);
                formData.append('gorde', 'Gorde'); // Botoiaren balioa gehitu

                $.ajax({
                    url: 'index.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'error') {
                            $('.mezua-gorriz').html(response.message);
                            $('html, body').animate({ scrollTop: 0 }, 'fast');
                        } else if (response.status === 'success') {
                            // Orrialde osoa ordezkatu erantzunarekin (arrakasta pantaila)
                            document.open();
                            document.write(response.html);
                            document.close();
                        }
                    },
                    error: function() {
                        $('.mezua-gorriz').text('Errore bat gertatu da zerbitzariarekin konektatzean.');
                    }
                });
            });
        });
        </script>
    </body>
</html>