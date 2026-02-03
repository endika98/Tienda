<?php 
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');

use com\leartik\ense\produktuak\Produktua;
use com\leartik\ense\produktuak\ProduktuakDB;
use com\leartik\ense\kategoriak\KategoriakDB;


if (!isset($_COOKIE['erabiltzailea']) || $_COOKIE['erabiltzailea'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

if (isset($_POST['ezeztatu'])) {
    header('Location: ../../index.php');
    exit;

} elseif (isset($_POST['gorde'])) {
    
    
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    
    $erroreak = [];

    
    if (empty(trim($_POST['nombre'])) || empty(trim($_POST['marca'])) || empty(trim($_POST['modelo'])) || empty(trim($_POST['informacion'])) || empty($_POST['kategoria'])) {
        $erroreak[] = "Errorea: Izena, Marka, Modeloa, Kategoria eta Informazioa derrigorrezkoak dira.";
    }

    
    $precioInput = str_replace(',', '.', $_POST['precio']);
    if (!is_numeric($precioInput) || floatval($precioInput) < 0) {
        $erroreak[] = "Errorea: Prezioak zenbakizkoa izan behar du.";
    }

    
    $anioInput = (int)$_POST['anio'];
    if ($anioInput < 1980 || $anioInput > 2050) {
        $erroreak[] = "Errorea: Urtea 1980 eta 2050 artean egon behar da.";
    }

    
    $descuentoInput = isset($_POST['descuento']) ? (int)$_POST['descuento'] : 0;
    if ($descuentoInput < 0 || $descuentoInput > 100) {
        $erroreak[] = "Errorea: Deskontua 0 eta 100 artean egon behar da.";
    }

    
    $id = $_POST['id'];
    $irudia_existitzen_da = file_exists(__DIR__ . '/../../../img/' . $id . '.jpg');
    $irudia_subida = isset($_FILES['irudia']) && $_FILES['irudia']['error'] === UPLOAD_ERR_OK;

    if (!$irudia_existitzen_da && !$irudia_subida) {
        $erroreak[] = "Errorea: Irudia hautatu behar duzu (ez dago irudirik gordeta).";
    }

    
    if (!empty($erroreak)) {
        
        $mezua = implode("<br>", $erroreak);

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $mezua]);
            exit;
        }

        
        $produktua = new Produktua();
        $produktua->setId($_POST['id']);
        $produktua->setNombre($_POST['nombre']);
        $produktua->setMarca($_POST['marca']);
        $produktua->setModelo($_POST['modelo']);
        $produktua->setKategoriaId($_POST['kategoria']);
        $produktua->setAnio($_POST['anio']);
        $produktua->setInformacion($_POST['informacion']);
        $produktua->setPrecio($_POST['precio']); 
        $produktua->setDescuento($descuentoInput);
        $produktua->setNovedad(isset($_POST['novedad']) ? 1 : 0);
        
        $kategoriak = KategoriakDB::selectKategoriak();
        include('produktua_aldatu.php');
        exit;
    }

    
    $produktua = new Produktua();
    $produktua->setId($_POST['id']);
    $produktua->setNombre($_POST['nombre']);
    $produktua->setMarca($_POST['marca']);
    $produktua->setModelo($_POST['modelo']);
    $produktua->setKategoriaId($_POST['kategoria']); 
    $produktua->setAnio($_POST['anio']);
    $produktua->setInformacion($_POST['informacion']);
    
    
    $produktua->setPrecio((float)$precioInput);
    $produktua->setDescuento($descuentoInput);
    
    $produktua->setNovedad(isset($_POST['novedad']) ? 1 : 0);

    
    $katObj = KategoriakDB::selectKategoria($_POST['kategoria']);
    if ($katObj) {
        $produktua->setKategoria($katObj->getIzena());
    }

    
    $irudia_aldatu_da = false;
    if (isset($_FILES['irudia']) && $_FILES['irudia']['error'] === UPLOAD_ERR_OK) {
        $helmuga = __DIR__ . '/../../../img/' . $produktua->getId() . '.jpg';
        if (move_uploaded_file($_FILES['irudia']['tmp_name'], $helmuga)) {
            $irudia_aldatu_da = true;
        }
    }

    
    
    
    
    if (ProduktuakDB::updateProduktua($produktua) > 0 || $irudia_aldatu_da) {
        if ($isAjax) {
            ob_start();
            include('produktua_aldatu_da.php');
            $html = ob_get_clean();
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'html' => $html]);
            exit;
        }
        include('produktua_aldatu_da.php');
    } else {
        if ($isAjax) {
            ob_start();
            include('produktua_ez_da_aldatu.php');
            $html = ob_get_clean();
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'html' => $html]);
            exit;
        }
        include('produktua_ez_da_aldatu.php');
    }

} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    $produktua = ProduktuakDB::selectProduktua($id);
    $kategoriak = KategoriakDB::selectKategoriak();

    if ($produktua) {
        
        if (!$produktua->getKategoriaId()) {
            foreach($kategoriak as $k) {
                if ($k->getIzena() == $produktua->getKategoria()) {
                    $produktua->setKategoriaId($k->getId());
                    break;
                }
            }
        }
        include('produktua_aldatu.php');
    } else {
        include('produktua_id_baliogabea.php');
    }

} else {
    include('produktua_id_baliogabea.php');
}
?>