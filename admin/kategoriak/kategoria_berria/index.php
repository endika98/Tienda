<?php 
require('../../../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require('../../../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');

use com\leartik\ense\kategoriak\Kategoria;
use com\leartik\ense\kategoriak\KategoriakDB;

$admin = (isset($_COOKIE['erabiltzailea']) && $_COOKIE['erabiltzailea'] === "admin");

if ($admin) {
    if (isset($_POST['gorde'])) { 
        $izena = isset($_POST['izena']) ? trim($_POST['izena']) : '';
        if (strlen($izena) > 0) {

            
            $kategoria = new Kategoria();
            $kategoria->setIzena($izena);

            
            $ok = KategoriakDB::insertKategoria($kategoria);

            if ($ok > 0) {
                include('kategoria_gorde_da.php');
            } else {
                include('kategoria_ez_da_gorde.php');
            }
        } else {
            $mezua = "Izena jarri behar zaio";
            include('kategoria_berria.php');
        }
    } else {
        $izena = "";
        $mezua = "";
        include('kategoria_berria.php');
    }
} else {
    header('Location: ../index.php');
    exit;
}
