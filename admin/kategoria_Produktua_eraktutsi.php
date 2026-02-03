<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <title>Administrazio gunea</title>
    <style>
        /* Tus estilos aquí */
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; margin-bottom: 40px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f4f4f4; }
        
        /* Estilos específicos */
        .mezua-laburpena { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .producto-tag { font-weight: bold; color: #555; }
        .address-box { font-size: 0.9em; color: #444; }
        .total-price { font-weight: bold; color: #d9534f; }
    </style>
  </head>
  <body>
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Administrazio gunea</h1>
        <p><a href="irten.php" style="color:red;">Sesiotik irten</a></p>
    </div>

    <h2>Kategoriak</h2>
    <?php if (empty($kategoriak)): ?>
        <p>Ez dago kategoria kargaturik.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($kategoriak as $kategoria): ?>
                <li><?php echo htmlspecialchars($kategoria->getIzena()) ?>
                [<a href="kategoriak/kategoria_aldatu/?id=<?php echo htmlspecialchars($kategoria->getId()) ?>">aldatu</a>]
                [<a href="kategoriak/kategoria_ezabatu/?id=<?php echo htmlspecialchars($kategoria->getId()) ?>">ezabatu</a>]
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="kategoriak/kategoria_berria/" method="post">
        <input type="submit" value="Kategoria berria">
    </form>

    <h2>Produktuak</h2>
    <?php if (empty($produktuak)): ?>
        <p>Ez dago produktu kargaturik.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($produktuak as $produktua): ?>
                <li><?php echo htmlspecialchars($produktua->getNombre()) ?> 
                    (<?php echo htmlspecialchars($produktua->getMarca()) ?>)
                [<a href="produktuak/produktua_aldatu/?id=<?php echo htmlspecialchars($produktua->getId()) ?>">aldatu</a>]
                [<a href="produktuak/produktua_ezabatu/?id=<?php echo htmlspecialchars($produktua->getId()) ?>">ezabatu</a>]
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form action="produktuak/produktu_berria/" method="post">
        <input type="submit" value="Produktu berria">
    </form>
    
    <hr>

    <h2>Mezuak / Mensajes de Contacto</h2>
    
    <?php 
    
    $nombres_productos = [];
    if (!empty($produktuak)) {
        foreach ($produktuak as $p) {
            $nombres_productos[$p->getId()] = $p->getNombre();
        }
    }
    ?>

    <?php if (empty($mezuak)): ?>
        <p>Ez dago mezu berririk / No hay mensajes nuevos.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Izena</th>
                    <th>Email</th>
                    <th>Produktua</th> <th>Mezua</th>
                    <th>Egoera</th>
                    <th>Ekintzak</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mezuak as $mezua): ?>
                <tr>
                    <td><?php echo htmlspecialchars($mezua->getFechaFormateada() ?? '-') ?></td>
                    <td><?php echo htmlspecialchars($mezua->getIzena()) . ' ' . htmlspecialchars($mezua->getAbizenak() ?? '') ?></td>
                    <td><?php echo htmlspecialchars($mezua->getEmail()) ?></td>
                    
                    <td class="producto-tag">
                        <?php 
                        $prodId = $mezua->getId_produktua();
                        if ($prodId && isset($nombres_productos[$prodId])) {
                            echo htmlspecialchars($nombres_productos[$prodId]);
                        } elseif ($prodId) {
                            echo '<span style="color:red; font-size:0.8em;">(ID: ' . $prodId . ' - Ezabatua)</span>';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <td class="mezua-laburpena" title="<?php echo htmlspecialchars($mezua->getKomentarioaren_testua()) ?>">
                        <?php echo htmlspecialchars(substr($mezua->getKomentarioaren_testua(), 0, 70)) . '...' ?>
                    </td>
                    <td style="text-align: center;">
                        <?php echo ($mezua->getErantzunda() == 1) ? '&#9989;' : '&#10060;'; ?>
                    </td>
                    <td>
                        [<a href="mezuak/mezua_aldatu/?id=<?php echo htmlspecialchars($mezua->getId()) ?>">aldatu</a>] 
                        [<a href="mezuak/mezua_ezabatu/?id=<?php echo htmlspecialchars($mezua->getId()) ?>">Ezabatu</a>]
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>

    <h2>Eskariak / Pedidos</h2>

    <?php if (empty($eskariak)): ?>
        <p>Ez dago eskaririk erregistratuta.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Kodea (ID)</th>
                    <th>Erositako Produktuak</th>
                    <th>Egoera</th>
                    <th>Ekintzak</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eskariak as $eskaria): 
                    $bezeroa = $eskaria->getBezeroa();
                ?>
                <tr>
                    <td style="text-align: center;"><strong>#<?php echo $eskaria->getId(); ?></strong></td>
                    
                   

                    <td>
                        <ul style="margin: 0; padding-left: 20px; font-size: 0.9em;">
                            <?php foreach ($eskaria->getDetaileak() as $detailea): 
                                $prod = $detailea->getProduktua();
                            ?>
                                <li>
                                    <strong><?php echo $detailea->getKopurua(); ?>x</strong> 
                                    <?php echo $prod ? htmlspecialchars($prod->getNombre()) : '(Prod. Ezabatua)'; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </td>

                    <td style="text-align: center; font-size: 1.5em;">
                        <?php echo ($eskaria->getEgoera() == 1) ? '&#9989;' : '&#10060;'; ?>
                        <br>
                        <span style="font-size: 0.4em; color: #666;">
                            <?php echo ($eskaria->getEgoera() == 1) ? 'Bidalita' : 'Pendiente'; ?>
                        </span>
                    </td>

                    <td>
                        <?php $nuevoEstado = ($eskaria->getEgoera() == 1) ? 0 : 1; ?>
                        
                        [<a href="eskariak/aldatu/?id=<?php echo $eskaria->getId(); ?>&egoera=<?php echo $nuevoEstado; ?>">Aldatu</a>]
                        <br><br>
                        [<a href="eskariak/eskaria_ezabatu/?id=<?php echo $eskaria->getId(); ?>"  
                            style="color: red;">Ezabatu</a>]
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

  </body>
</html>