<?php
require_once('../klaseak/com/leartik/ense/bezeroak/Bezeroa.php');
require_once('../klaseak/com/leartik/ense/bezeroak/BezeroakDB.php');
require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once('../klaseak/com/leartik/ense/denda/Detailea.php');
require_once('../klaseak/com/leartik/ense/denda/Saskia.php');
require_once('../klaseak/com/leartik/ense/denda/EskariaDB.php');

use com\leartik\ense\bezeroak\Bezeroa;
use com\leartik\ense\bezeroak\BezeroakDB;
use com\leartik\ense\denda\Saskia;
use com\leartik\ense\denda\EskariaDB;

session_start();

if (!isset($_SESSION['saskia']) || count($_SESSION['saskia']->getDetaileak()) == 0) {
    header("Location: index.php"); 
    exit();
}

$saskia = $_SESSION['saskia'];
$usuario = isset($_SESSION['erabiltzailea']) ? $_SESSION['erabiltzailea'] : null;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $idBezeroaFinal = null;

    if ($usuario && isset($_POST['confirmar_pedido'])) {
        $idBezeroaFinal = $usuario->getId();
    }

    elseif (!$usuario && isset($_POST['guest_checkout'])) {
        
        $b = new Bezeroa();
        $b->setIzena($_POST['izena']);
        $b->setAbizenak($_POST['abizenak']);
        $b->setEmaila($_POST['emaila']);
        $b->setHelbidea($_POST['helbidea']);
        $b->setHerria($_POST['herria']);
        $b->setPostaKodea($_POST['posta_kodea']);
        $b->setProbintzia($_POST['probintzia']);
        
        // Random password for internal user creation (guest)
        $passRandom = bin2hex(random_bytes(8)); 
        $b->setPasahitza($passRandom);

        $idNuevo = BezeroakDB::insertBezeroa($b);
        
        if ($idNuevo) {
            $idBezeroaFinal = $idNuevo;
        } else {
            $error = "Errorea: Email hori jada erabiltzen ari da. Mesedez, hasi saioa.";
        }
    }

    if ($idBezeroaFinal) {
        $idEskaria = EskariaDB::insertEskaria($idBezeroaFinal);

        if ($idEskaria) {
            EskariaDB::insertDetaileak($idEskaria, $saskia->getDetaileak());

            $_SESSION['pedido_finalizado_id'] = $idEskaria;
            $_SESSION['pedido_finalizado_items'] = $saskia->getDetaileak();
            $_SESSION['pedido_finalizado_total'] = $saskia->getGuztira();

            unset($_SESSION['saskia']);

            header("Location: eskaria_amaituta.php");
            exit();
        } else {
            $error = "Errorea pedidoa gordetzerakoan.";
        }
    }
}

// Variables setup for layout
$ruta_base = '../';
$hero_titulo = 'Tramitar Pedido';
$show_hero = false; // Clean header
$pagina_activa = 'saskia';
?>
<?php include('../includes/header_publico.php'); ?>

    <main style="max-width: 900px; margin: 40px auto; padding: 20px;">
        
        <?php if($error): ?>
            <div style="background: #e74c3c; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($usuario): ?>
            <!-- LOGGED IN VIEW -->
            <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); text-align: center; max-width: 600px; margin: 0 auto;">
                <i class="fas fa-user-check" style="font-size: 3em; color: #1abc9c; margin-bottom: 20px;"></i>
                <h2 style="color: #2c3e50; margin-bottom: 10px;">Kaixo, <?= htmlspecialchars($usuario->getIzena()) ?>!</h2>
                <p style="color: #666; margin-bottom: 30px;">Zure datuak kargatu dira. Guztia ondo badago, baieztatu eskaera.</p>

                <div style="background: #fdfdfd; padding: 20px; border: 1px solid #eee; border-radius: 8px; text-align: left; margin-bottom: 30px;">
                    <p><strong>Izena:</strong> <?= htmlspecialchars($usuario->getIzena() . ' ' . $usuario->getAbizenak()) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($usuario->getEmaila()) ?></p>
                    <p><strong>Helbidea:</strong> <?= htmlspecialchars($usuario->getHelbidea()) ?></p>
                    <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                    <p style="font-size: 1.2em; text-align: right;">
                        Ordaintzeko: <span style="font-weight: bold; color: #e74c3c;"><?= number_format($saskia->getGuztira(), 2) ?> €</span>
                    </p>
                </div>
                
                <form action="" method="POST">
                    <button type="submit" name="confirmar_pedido" class="btn" style="padding: 15px 40px; font-size: 1.1em; width: 100%;">
                        <i class="fas fa-check"></i> Eskaera Baieztatu
                    </button>
                    <br><br>
                    <a href="index.php" style="color: #999; text-decoration: none;">Atzera saskira</a>
                </form>
            </div>

        <?php else: ?>
            <!-- GUEST VIEW -->
            <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
                
                <!-- Guest Form (Left) -->
                <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1);">
                    <div style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <h2 style="color: #2c3e50; margin: 0;"><i class="fas fa-truck"></i> Bidalketa Datuak</h2>
                        <p style="color: #777; font-size: 0.9em; margin-top: 5px;">Bete datuak eskaera jasotzeko (Gonbidatua)</p>
                    </div>

                    <form action="" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Izena</label>
                            <div style="position: relative;">
                                <i class="fas fa-user" style="position: absolute; left: 10px; top: 10px; color: #ccc;"></i>
                                <input type="text" name="izena" required style="width: 100%; padding: 10px 10px 10px 30px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;" placeholder="Izena">
                            </div>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Abizenak</label>
                            <input type="text" name="abizenak" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;" placeholder="Abizenak">
                        </div>

                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Emaila</label>
                            <div style="position: relative;">
                                <i class="fas fa-envelope" style="position: absolute; left: 10px; top: 10px; color: #ccc;"></i>
                                <input type="email" name="emaila" required style="width: 100%; padding: 10px 10px 10px 30px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;" placeholder="zure@email.com">
                            </div>
                        </div>

                        <div style="grid-column: 1 / -1; height: 1px; background: #eee; margin: 10px 0;"></div>

                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Helbidea</label>
                            <div style="position: relative;">
                                <i class="fas fa-map-marker-alt" style="position: absolute; left: 10px; top: 10px; color: #ccc;"></i>
                                <input type="text" name="helbidea" required style="width: 100%; padding: 10px 10px 10px 30px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;" placeholder="Etxea, Kalea...">
                            </div>
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Herria</label>
                            <input type="text" name="herria" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Posta Kodea</label>
                            <input type="number" name="posta_kodea" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9em;">Probintzia</label>
                            <input type="text" name="probintzia" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                        </div>

                        <button type="submit" name="guest_checkout" class="btn" style="grid-column: 1 / -1; margin-top: 15px; width: 100%; justify-content: center; background-color: #27ae60;">
                            <i class="fas fa-shopping-cart"></i> Eskaera Amaitu
                        </button>
                    </form>
                </div>

                <!-- Login Option (Right Sidebar) -->
                <div>
                    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); position: sticky; top: 20px;">
                        <h3 style="color: #34495e; margin-top: 0; font-size: 1.2em;">Jada bezeroa zara?</h3>
                        <p style="color: #666; font-size: 0.9em; margin-bottom: 20px;">Hasi saioa zure datuak automatikoki betetzeko eta denbora aurrezteko.</p>
                        
                        <a href="../login/index.php" class="btn" style="display: flex; justify-content: center; align-items: center; width: 100%; background: #3498db; box-sizing: border-box;">
                            <i class="fas fa-sign-in-alt"></i> Saioa Hasi
                        </a>

                        <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                        
                        <div style="text-align: center;">
                            <p style="margin: 0; font-size: 0.9em; color: #888;">Laburpena</p>
                            <p style="margin: 5px 0 0; font-size: 1.5em; font-weight: bold; color: #e74c3c;">
                                <?= number_format($saskia->getGuztira(), 2) ?> €
                            </p>
                            <p style="font-size: 0.8em; color: #aaa; margin-top: 5px;">(BEZ barne)</p>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>

    </main>

    <?php include('../includes/footer.php'); ?>

</body>
</html>