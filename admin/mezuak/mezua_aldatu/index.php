<?php
require_once('../../../klaseak/com/leartik/ense/mensajes/komentarioa.php');
require_once('../../../klaseak/com/leartik/ense/mensajes/komentarioa_DB.php');

require_once('../../../klaseak/com/leartik/ense/produktuak/Produktua.php');
require_once('../../../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');

use com\leartik\ense\mensajes\Komentarioa_DB;
use com\leartik\ense\produktuak\ProduktuakDB;


if (!isset($_COOKIE['erabiltzailea']) || $_COOKIE['erabiltzailea'] !== "admin") {
    header("Location: ../../../index.php"); 
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    if (isset($_POST['ezeztatu'])) {
        header("Location: ../../index.php");
        exit;
    }

    if (isset($_POST['gorde']) && isset($_POST['id'])) {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        
        
        
        $nuevo_estado = isset($_POST['erantzunda']) ? 1 : 0;

        if ($id && Komentarioa_DB::updateEstadoMensaje($id, $nuevo_estado)) {
            
            include('mezua_aldatu_da.php');
        } else {
            
            include('mezua_ez_da_aldatu.php');
        }
        exit;
    }
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $mezua = Komentarioa_DB::selectMensajePorId($id);

    if ($mezua) {
        
        $produktua = null;
        if ($mezua->getId_produktua()) {
            $produktua = ProduktuakDB::selectProduktua($mezua->getId_produktua());
        }

        include('mezua_aldatu.php');
        exit;
    } else {
        include('id_baliogabea.php');
        exit;
    }
}

header('Location: ../../index.php');
exit;
?>