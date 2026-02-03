<?php
// login/erregistroa.php
// Views logic

$ruta_base = '../';
$hero_titulo = 'Erregistroa';
$show_hero = false; // Disable big hero image
$pagina_activa = 'login';
?>
<?php include('../includes/header_publico.php'); ?>

<main
    style="max-width: 600px; margin: 60px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1);">

    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fas fa-user-plus" style="font-size: 3em; color: #34495e;"></i>
        <h2 style="margin-top: 15px; color: #2c3e50;">Sortu Kontu Berria</h2>
        <p style="color: #666;">Bete formularioa erregistratzeko</p>
    </div>

    <?php if (!empty($errorea)): ?>
        <div
            style="background: #e74c3c; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-size: 0.9em;">
            <i class="fas fa-exclamation-circle"></i> <?= $errorea ?>
        </div>
    <?php endif; ?>

    <form action="index.php" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">

        <!-- Personal Data -->
        <div
            style="grid-column: 1 / -1; margin-bottom: 5px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #1abc9c; font-weight: bold;">
            <i class="fas fa-id-card"></i> Datu Pertsonalak
        </div>

        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Izena</label>
            <input type="text" name="izena" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Izena">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Abizenak</label>
            <input type="text" name="abizenak" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Abizenak">
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Emaila</label>
            <input type="email" name="emaila" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="zure@email.com">
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Pasahitza</label>
            <input type="password" name="pasahitza" required minlength="4"
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Gutxienez 4 karaktere">
        </div>

        <!-- Address Data -->
        <div
            style="grid-column: 1 / -1; margin-top: 15px; margin-bottom: 5px; border-bottom: 1px solid #eee; padding-bottom: 5px; color: #1abc9c; font-weight: bold;">
            <i class="fas fa-map-marker-alt"></i> Bidalketa Helbidea
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Helbidea</label>
            <input type="text" name="helbidea" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Kale izena, zenbakia...">
        </div>

        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Herria</label>
            <input type="text" name="herria" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Herria">
        </div>
        <div>
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Posta
                Kodea</label>
            <input type="number" name="posta_kodea" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="48000">
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Probintzia</label>
            <input type="text" name="probintzia" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                placeholder="Adib: Bizkaia">
        </div>

        <button type="submit" name="erregistratu" class="btn"
            style="grid-column: 1 / -1; margin-top: 15px; justify-content: center;">
            Sortu Kontua
        </button>
    </form>

    <div style="margin-top: 20px; text-align: center;">
        <a href="index.php" style="color: #666; font-size: 0.9em; text-decoration: none;">&larr; Atzera (Login)</a>
    </div>

</main>

<?php include('../includes/footer.php'); ?>

<!-- Manual Footer fallback -->
<?php if (!file_exists('../includes/footer.php')): ?>
    <footer style="text-align: center; padding: 20px; color: #999; margin-top: 40px;">
        <p>&copy; <?= date('Y') ?> Rider Shop.</p>
    </footer>
<?php endif; ?>

</body>

</html>