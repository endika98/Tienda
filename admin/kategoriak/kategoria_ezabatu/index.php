<?php
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
use com\leartik\ense\kategoriak\KategoriakDB;

if (isset($_POST['ezeztatu'])) {
    header("Location: ../../index.php");
    exit();
} elseif (isset($_POST['ezabatu'])) {
    
    $id = $_POST['id'];
    if (KategoriakDB::deleteKategoria($id)) {
        $ezabatutakoId = $id; 
        include('kategoria_ezabatu_da.php');
    } else {
        include('kategoria_ez_da_ezabatu.php');
    }
} elseif (isset($_GET['id'])) {
    
    $id = $_GET['id'];
    $kategoria = KategoriakDB::selectKategoria($id);
    if ($kategoria) {
        include('kategoria_ezabatu.php');
    } else {
        include('id_baliogabea.php');
    }
} else {
    include('id_baliogabea.php');
}
?>