<?php
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once(__DIR__ . '/../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\kategoriak\Kategoria;

if (isset($_POST['ezeztatu'])) {
    header("Location: ../../index.php");
    exit();
} elseif (isset($_POST['gorde'])) {
    
    $kategoria = new Kategoria();
    $kategoria->setId($_POST['id']);
    $kategoria->setIzena($_POST['izena']);

    if (KategoriakDB::updateKategoria($kategoria)) {
        include('kategoria_aldatu_da.php');
    } else {
        include('kategoria_ez_da_aldatu.php');
    }
} elseif (isset($_GET['id'])) {
    
    $id = $_GET['id'];
    $kategoria = KategoriakDB::selectKategoria($id);
    if ($kategoria) {
        include('kategoria_aldatu.php');
    } else {
        include('id_baliogabea.php');
    }
} else {
    include('id_baliogabea.php');
}
?>