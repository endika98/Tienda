<?php 
require('../../../klaseak/com/leartik/ense/produktuak/Produktua.php');
require('../../../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');
require('../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require('../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');

use com\leartik\ense\produktuak\ProduktuakDB;

$admin = isset($_COOKIE['erabiltzailea']) && $_COOKIE['erabiltzailea'] === 'admin';
if (!$admin) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['ezeztatu'])) {
        include('produktua_ez_da_ezabatu.php');
        exit;
    }

    if (isset($_POST['ezabatu']) && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        $emaitza = ProduktuakDB::deleteProduktua($id);
        if ($emaitza > 0) {
            $ezabatutakoId = $id;
            include('produktua_ezabatu_da.php');
        } else {
            include('produktua_ez_da_ezabatu.php');
        }
        exit;
    }

    header('Location: ../index.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $produktua = ProduktuakDB::selectproduktua($id);
    if ($produktua) {
        include('produktua_ezabatu.php');
        exit;
    } else {
        include('produktua_id_baliogabea.php');
        exit;
    }
}

header('Location: ../index.php');
exit;