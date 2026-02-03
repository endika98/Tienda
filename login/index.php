<?php

require_once('../klaseak/com/leartik/ense/bezeroak/Bezeroa.php');
require_once('../klaseak/com/leartik/ense/bezeroak/BezeroakDB.php');

use com\leartik\ense\bezeroak\Bezeroa;
use com\leartik\ense\bezeroak\BezeroakDB;

session_start();

$errorea = "";
$mezua = "";


if (isset($_POST['erregistratu'])) {
    $b = new Bezeroa();
    $b->setIzena($_POST['izena']);
    $b->setAbizenak($_POST['abizenak']);
    $b->setHelbidea($_POST['helbidea']);
    $b->setHerria($_POST['herria']);
    $b->setPostaKodea($_POST['posta_kodea']);
    $b->setProbintzia($_POST['probintzia']);
    $b->setEmaila($_POST['emaila']);
    $b->setPasahitza($_POST['pasahitza']);

    $idNuevo = BezeroakDB::insertBezeroa($b);

    if ($idNuevo) {
        
        $b->setId($idNuevo);
        $_SESSION['erabiltzailea'] = $b;
        header("Location: index.php"); 
        exit();
    } else {
        $errorea = "Email hori jada existitzen da.";
        include(__DIR__ . '/erregistroa.php'); 
        exit();
    }
}


if (isset($_POST['login'])) {
    $email = $_POST['emaila'];
    $pass = $_POST['pasahitza'];

    $usuario = BezeroakDB::verificarUsuario($email, $pass);

    if ($usuario) {
        
        $_SESSION['erabiltzailea'] = $usuario;
        
        
        header("Location: ../index.php");
        exit();
    } else {
        $errorea = "Emaila edo pasahitza okerrak dira.";
        include(__DIR__ . '/saioa_hasi.php'); 
        exit();
    }
}


if (isset($_GET['akzioa']) && $_GET['akzioa'] == 'logout') {
    session_destroy();
    header("Location: ../index.php");
    exit();
}



if (isset($_GET['joan']) && $_GET['joan'] == 'erregistroa') {
    include(__DIR__ . '/erregistroa.php');
} else {
    
    include(__DIR__ . '/saioa_hasi.php');
}
?>