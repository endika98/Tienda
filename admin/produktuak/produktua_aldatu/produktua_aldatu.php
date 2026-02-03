<?php




$id = $produktua->getId();
$irudi_bidea_erlatiboa = "../../../img/" . $id . ".jpg?t=" . time(); 

$irudi_fitxategia = __DIR__ . '/../../../img/' . $id . '.jpg';
$irudi_existitzen_da = file_exists($irudi_fitxategia);


$nombre = htmlspecialchars($produktua->getNombre());
$marca = htmlspecialchars($produktua->getMarca());
$modelo = htmlspecialchars($produktua->getModelo());
$kategoria_hautatua = (int)$produktua->getKategoriaId(); 
$anio = htmlspecialchars($produktua->getAnio());
$informacion = htmlspecialchars($produktua->getInformacion());
$precio = htmlspecialchars($produktua->getPrecio());
$descuento = htmlspecialchars($produktua->getDescuento());
$novedad = (bool)$produktua->getNovedad(); 
?>
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Produktuak • Aldatu</title>
    <style>
        #deskontua-eremua.disabled { opacity: 0.5; pointer-events: none; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
</head>
<body>
    <h1>Produktuen Administrazio Gunea</h1>
    <p><a href="../../index.php">Hasiera</a></p>

    <h2>Produktua Aldatu (ID: <?php echo (int)$id; ?>)</h2>
    
    <div class="mezua-gorriz" style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px; <?php echo empty($mezua) ? 'display:none;' : ''; ?>">
        <?php echo $mezua ?? ''; ?>
    </div>

    <form action="index.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
        
        <div style="margin-bottom: 20px; padding: 10px; border: 1px dashed #ccc;">
            <h3>Irudia Kudeatu (Aldatu)</h3>
            <?php if ($irudi_existitzen_da): ?>
                <p><strong>Uneko irudia:</strong></p>
                <img src="<?php echo $irudi_bidea_erlatiboa; ?>" alt="Produktua <?php echo $id; ?>" style="max-width: 200px; height: auto; border: 1px solid #000;" onerror="this.onerror=null; this.src='../../../img/placeholder.jpg';">
                <p>Irudia aldatu nahi baduzu, behean fitxategi berria aukeratu.</p>
            <?php else: ?>
                <p style="color: gray;">Ez dago uneko irudirik produktu honetarako (ID: <?php echo $id; ?>.jpg).</p>
            <?php endif; ?>
            
            <label for="irudia">Irudi berria aukeratu (Aukerakoa):</label>
            <input type="file" id="irudia" name="irudia" accept="image/jpeg, image/png, image/gif">
            <p style="font-size: 0.9em; color: #555;">(JPEG, PNG, GIF formatuak onartzen dira)</p>
        </div>
        
        <table cellspacing="5" cellpadding="5">
            <tr>
                <td align="right"><label for="nombre">Izena (Nombre):</label></td>
                <td><input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>" size="60" required></td>
            </tr>
            
            <tr>
                <td align="right"><label for="marca">Marka:</label></td>
                <td><input type="text" id="marca" name="marca" value="<?php echo $marca; ?>" required></td>
            </tr>

            <tr>
                <td align="right"><label for="modelo">Modeloa:</label></td>
                <td><input type="text" id="modelo" name="modelo" value="<?php echo $modelo; ?>" required></td>
            </tr>

            <tr>
                <td align="right"><label for="kategoria">Kategoria:</label></td>
                <td>
                    <select id="kategoria" name="kategoria" required>
                        <option value="0">--- Aukeratu bat ---</option>
                        <?php 
                        if (isset($kategoriak) && is_array($kategoriak)):
                            foreach ($kategoriak as $kat):
                                $selected = ($kat->getId() == $kategoria_hautatua) ? 'selected' : '';
                        ?>
                                <option value="<?php echo $kat->getId(); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($kat->getIzena()); ?>
                                </option>
                        <?php 
                            endforeach;
                        endif;
                        ?>
                    </select>
                </td>
            </tr>
            
            <tr>
                <td align="right"><label for="anio">Urtea:</label></td>
                <td><input type="number" id="anio" name="anio" value="<?php echo $anio; ?>" min="1900" max="<?php echo date("Y") + 1; ?>" required></td>
            </tr>

            <tr>
                <td align="right"><label for="informacion">Informazioa:</label></td>
                <td>
                    <textarea id="informacion" name="informacion" rows="5" cols="58" required><?php echo $informacion; ?></textarea>
                </td>
            </tr>
            
            <tr>
                <td align="right"><label for="precio">Prezioa (€):</label></td>
                <td><input type="text" id="precio" name="precio" value="<?php echo $precio; ?>" required></td>
            </tr>

            <tr id="deskontua-eremua"> 
                <td align="right"><label for="descuento">Deskontua (%):</label></td>
                <td><input type="number" id="descuento" name="descuento" value="<?php echo $descuento; ?>" min="0" max="100" required></td>
            </tr>

            <tr>
                <td align="right"><label for="novedad">Berritasuna (Novedad):</label></td>
                <td><input type="checkbox" id="novedad" name="novedad" value="1" <?php echo $novedad ? 'checked' : ''; ?>> (Markatu produktu berria bada)</td>
            </tr>

            <tr>
                <td align="right"></td>
                <td>
                    <input type="submit" name="gorde" value="Aldaketak Gorde">
                    <input type="submit" name="ezeztatu" value="Ezeztatu">
                </td>
            </tr>
        </table>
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
            // Si el botón pulsado es "Ezeztatu", dejamos que envíe normal
            var val = $(document.activeElement).val();
            if (val === 'Ezeztatu') return;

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
                        $('.mezua-gorriz').html(response.message).show();
                        $('html, body').animate({ scrollTop: 0 }, 'fast');
                    } else if (response.status === 'success') {
                        document.open();
                        document.write(response.html);
                        document.close();
                    }
                },
                error: function() {
                    $('.mezua-gorriz').text('Errore bat gertatu da zerbitzariarekin konektatzean.').show();
                }
            });
        });
    });
    </script>
</body>
</html>