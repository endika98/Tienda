<?php 
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');

use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\produktuak\Produktua;
use com\leartik\ense\produktuak\ProduktuakDB;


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
        $erroreak[] = "Errorea: Prezioak zenbakizkoa eta positiboa izan behar du (Adib: 10.50).";
    }

    
    $anioInput = (int)$_POST['anio'];
    if ($anioInput < 1980 || $anioInput > 2050) {
        $erroreak[] = "Errorea: Urtea 1980 eta 2050 artean egon behar da.";
    }

    
    $descuentoInput = isset($_POST['descuento']) ? (int)$_POST['descuento'] : 0;
    if ($descuentoInput < 0 || $descuentoInput > 100) {
        $erroreak[] = "Errorea: Deskontua 0 eta 100 artean egon behar da.";
    }

    
    $irudia_subida = isset($_FILES['irudia']) && $_FILES['irudia']['error'] === UPLOAD_ERR_OK;
    if (!$irudia_subida) {
        $erroreak[] = "Errorea: Irudia hautatu behar duzu.";
    }

    if (!empty($erroreak)) {
        
        $mezua = implode("<br>", $erroreak);
        
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $mezua]);
            exit;
        }
        
        
        $nombre = $_POST['nombre'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $kategoria = $_POST['kategoria'];
        $anio = $_POST['anio'];
        $informacion = $_POST['informacion'];
        $precio = $_POST['precio']; 
        $descuento = $descuentoInput;
        $novedad = isset($_POST['novedad']) ? 1 : 0;

        $kategoriak_lista = KategoriakDB::selectKategoriak();
        include('produktu_berria.php');
        exit;
    }

    
    $produktua = new Produktua();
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
    } else {
        $produktua->setKategoria('');
    }

    
    $azken_id = ProduktuakDB::insertProduktua($produktua);

    if ($azken_id > 0) {
        
        $irudi_kudeaketa = false;
        if (isset($_FILES['irudia']) && $_FILES['irudia']['error'] === UPLOAD_ERR_OK) {
            $helmuga = __DIR__ . '/../../../img/' . $azken_id . '.jpg';
            if (move_uploaded_file($_FILES['irudia']['tmp_name'], $helmuga)) {
                $irudi_kudeaketa = true;
            }
        }
        
        
        $produktua->setId($azken_id);
        
        
        $kategoriak_lista = KategoriakDB::selectKategoriak();
        foreach($kategoriak_lista as $kat) {
            if ($kat->getId() == $produktua->getKategoriaId()) {
                $produktua->setKategoria($kat->getIzena());
                break;
            }
        }

        include('produktua_gorde_da.php');
    } else {
        include('produktua_ez_da_gorde.php');
    }

} else {
    
    $kategoriak_lista = KategoriakDB::selectKategoriak();
    include('produktu_berria.php');
}
?>