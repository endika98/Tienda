<?php

require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once('../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');
require_once('../klaseak/com/leartik/ense/denda/Detailea.php');
require_once('../klaseak/com/leartik/ense/denda/Saskia.php');


session_start();

use com\leartik\ense\produktuak\ProduktuakDB;
use com\leartik\ense\denda\Detailea;
use com\leartik\ense\denda\Saskia;


if (!isset($_SESSION['saskia'])) {
    $saskia = new Saskia();
    $_SESSION['saskia'] = $saskia;
} else {
    $saskia = $_SESSION['saskia'];
}






if (isset($_POST['gehitu'])) {
    
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $kopurua = filter_input(INPUT_POST, 'kopurua', FILTER_VALIDATE_INT);

    if ($id && $kopurua) {
        $produktua = ProduktuakDB::selectProduktua($id);

        if ($produktua) {
            $detailea = new Detailea();
            $detailea->setProduktua($produktua);
            $detailea->setKopurua($kopurua);

            
            
            $saskia->detaileaGehitu($detailea);

            $_SESSION['saskia'] = $saskia;
        }
    }
}


if (isset($_POST['action']) && isset($_POST['id'])) {
    
    $action = $_POST['action'];
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    
    $detailea = $saskia->getDetaileaByProduktuaId($id);

    
    if ($id) {
        switch ($action) {
            case 'sumar':
                if ($detailea) {
                    $detailea->setKopurua($detailea->getKopurua() + 1);
                }
                break;

            case 'restar':
                if ($detailea) {
                    $nuevaCantidad = $detailea->getKopurua() - 1;
                    if ($nuevaCantidad > 0) {
                        $detailea->setKopurua($nuevaCantidad);
                    } else {
                        
                        $saskia->detaileaEzabatu($id);
                    }
                }
                break;

            case 'eliminar':
                
                $saskia->detaileaEzabatu($id);
                break;
        }
        
        
        $_SESSION['saskia'] = $saskia;
    }

    
    
    header("Location: index.php");
    exit();
}


include('saskia_erakutsi.php');
?>