<?php




require_once('../../../klaseak/com/leartik/ense/mensajes/komentarioa.php'); 
require_once('../../../klaseak/com/leartik/ense/mensajes/komentarioa_DB.php');

use com\leartik\ense\mensajes\Komentarioa_DB;


if (!isset($_COOKIE['erabiltzailea']) || $_COOKIE['erabiltzailea'] !== "admin") {
    header("Location: ../../../index.php"); 
    exit;
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    if (isset($_POST['ezeztatu'])) {
        include('mezua_ez_da_ezabatu.php');
        exit;
    }

    
    if (isset($_POST['ezabatu']) && isset($_POST['id'])) {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        
        if ($id && Komentarioa_DB::deleteMensajePorId($id)) {
            
            include('mezua_ezabatu_da.php');
        } else {
            
            include('mezua_ez_da_ezabatu.php');
        }
        exit;
    }

    
    header('Location: ../../index.php');
    exit;
}




$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    
    $mezua = Komentarioa_DB::selectMensajePorId($id);

    if ($mezua) {
        
        include('mezua_ezabatu.php');
        exit;
    } else {
        
        include('id_baliogabea.php');
        exit;
    }
}


header('Location: ../../index.php');
exit;
?>