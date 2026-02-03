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

if (isset($_POST['gorde'])) {
    
    $nuevoEstado = isset($_POST['egoera_check']) ? 1 : 0;
    
    $emaitza = EskariaDB::updateEgoera($id, $nuevoEstado);

    if ($emaitza) {
        header("Location: eskaria_aldatu_da.php");
        exit();
    } else {
        header("Location: eskaria_ez_da_aldatu.php");
        exit();
    }
}

$bezeroa = $eskaria->getBezeroa(); 

include('eskaria_aldatu.php'); 
?>