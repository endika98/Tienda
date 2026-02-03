<?php
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/denda/EskariaDB.php');
use com\leartik\ense\denda\EskariaDB;

if (!isset($_GET['id'])) {
    header("Location: id_baliogabea.php");
    exit();
}

$id = $_GET['id'];
$eskaria = EskariaDB::selectEskaria($id); 

if (!$eskaria) {
    header("Location: id_baliogabea.php");
    exit();
}

if (isset($_POST['ezabatu'])) {
    
    $emaitza = EskariaDB::deleteEskaria($id);

    if ($emaitza) {
        header("Location: eskaria_ezabatu_da.php");
        exit();
    } else {
        header("Location: eskaria_ez_da_ezabatu.php");
        exit();
    }
}

$bezeroa = $eskaria->getBezeroa();

include('eskaria_ezabatu.php'); 
?>