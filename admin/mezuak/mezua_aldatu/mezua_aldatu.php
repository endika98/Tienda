<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <title>Mezua • Egoera Aldatu</title>
</head>
<body>

<div class="container">
    <h1>Mezuaren egoera aldatu</h1>
    
    <div class="fila">
        <span class="label">Igorlea (Nombre):</span>
        <div class="valor"><?php echo htmlspecialchars($mezua->getIzena() . ' ' . $mezua->getAbizenak()); ?></div>
    </div>

    <div class="fila">
        <span class="label">Email / Telefonoa:</span>
        <div class="valor">
            <?php echo htmlspecialchars($mezua->getEmail()); ?> 
            <?php echo $mezua->getTelefonoa() ? ' | ' . htmlspecialchars($mezua->getTelefonoa()) : ''; ?>
        </div>
    </div>

    <div class="fila">
        <span class="label">Data:</span>
        <div class="valor"><?php echo htmlspecialchars($mezua->getFechaFormateada()); ?></div>
    </div>

    <?php if (!empty($produktua)): ?>
    <div class="fila">
        <span class="label">Lotutako Produktua:</span>
        <div class="valor">
            <strong><?php echo htmlspecialchars($produktua->getNombre()); ?></strong> (ID: <?php echo $produktua->getId(); ?>)
        </div>
    </div>
    <?php endif; ?>

    <div class="fila">
        <span class="label">Mezua:</span>
        <div class="valor mensaje-texto"><?php echo htmlspecialchars($mezua->getKomentarioaren_testua()); ?></div>
    </div>

    <form action="index.php" method="post">
        <input type="hidden" name="id" value="<?php echo (int)$mezua->getId(); ?>">
        <br>

        <div class="estado-box">
            <span class="label" style="color:#0d47a1;">Egoera / Estado:</span>
            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="erantzunda" value="1" style="transform: scale(1.5);"
                    <?php echo ($mezua->getErantzunda() == 1) ? 'checked' : ''; ?>>
                <span>Markatu <strong>Erantzunda</strong> bezala (Contestado)</span>
            </label>
        </div>

        <div style="margin-top: 20px;">
            <input type="submit" name="gorde" value="Gorde Aldaketak" class="btn btn-gorde">
            <a href="../../index.php" class="btn btn-atzera">Atzera</a>
        </div>
    </form>
</div>

</body>
</html>