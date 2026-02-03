<?php
// login/saioa_hasi.php
// Logic handled by index.php, this is just the view.
// We expect $errorea to be set if there's an error.

$ruta_base = '../';
$hero_titulo = 'Hasi Saioa';
$show_hero = false; // Disable big hero image
$pagina_activa = 'login';
?>
<?php include('../includes/header_publico.php'); ?>

<main
    style="max-width: 450px; margin: 60px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1);">

    <div style="text-align: center; margin-bottom: 30px;">
        <i class="fas fa-user-circle" style="font-size: 3.5em; color: #34495e;"></i>
        <h2 style="margin-top: 15px; color: #2c3e50;">Ongi Etorri</h2>
        <p style="color: #666;">Sartu zure kontuan jarraitzeko</p>
    </div>

    <?php if (!empty($errorea)): ?>
        <div
            style="background: #e74c3c; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-size: 0.9em;">
            <i class="fas fa-exclamation-circle"></i> <?= $errorea ?>
        </div>
    <?php endif; ?>

    <form action="index.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Emaila</label>
            <div style="position: relative;">
                <i class="fas fa-envelope" style="position: absolute; left: 12px; top: 12px; color: #aaa;"></i>
                <input type="email" name="emaila" required
                    style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                    placeholder="adibidea@email.com">
            </div>
        </div>

        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #555;">Pasahitza</label>
            <div style="position: relative;">
                <i class="fas fa-lock" style="position: absolute; left: 12px; top: 12px; color: #aaa;"></i>
                <input type="password" name="pasahitza" required
                    style="width: 100%; padding: 10px 10px 10px 35px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;"
                    placeholder="••••••••">
            </div>
        </div>

        <button type="submit" name="login" class="btn" style="width: 100%; justify-content: center; margin-top: 10px;">
            <i class="fas fa-sign-in-alt"></i> Saioa Hasi
        </button>
    </form>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; text-align: center;">
        <p style="color: #666; font-size: 0.9em;">Ez daukazu konturik?</p>
        <a href="index.php?joan=erregistroa" style="color: #1abc9c; font-weight: bold; text-decoration: none;">
            Sortu kontu berria hemen
        </a>
    </div>

</main>

<?php include('../includes/footer.php'); ?>

<!-- Manual Footer fallback if include fails (but user said fix footer, assuming footer.php DOES NOT exist based on previous interactions, so manual footer is safer) -->
<?php if (!file_exists('../includes/footer.php')): ?>
    <footer style="text-align: center; padding: 20px; color: #999; margin-top: 40px;">
        <p>&copy; <?= date('Y') ?> Rider Shop.</p>
    </footer>
<?php endif; ?>

</body>

</html>