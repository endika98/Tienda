<?php 
require_once('../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php'); 
require_once('../klaseak/com/leartik/ense/mensajes/komentarioa.php'); 
require_once('../klaseak/com/leartik/ense/denda/EskariaDB.php');

require_once('../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
require_once('../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php'); 
require_once('../klaseak/com/leartik/ense/mensajes/komentarioa_DB.php');

use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\produktuak\ProduktuakDB;
use com\leartik\ense\mensajes\Komentarioa_DB;
use com\leartik\ense\denda\EskariaDB;

$login_mezua = ""; 
$admin = false;

if (isset($_POST['sartu'])) {
    if ($_POST['erabiltzailea'] === "admin" && $_POST['pasahitza'] === "admin") {
        $admin = true;
        setcookie("erabiltzailea", "admin", time() + 86400, "/"); 
    } else {
        $login_mezua = "Datuak ez dira zuzenak.";
    }
} else if (isset($_COOKIE['erabiltzailea']) && $_COOKIE['erabiltzailea'] === "admin") {
    $admin = true;
}

if ($admin === true) {
    try {
        $kategoriak = KategoriakDB::selectKategoriak(); 
        $produktuak = ProduktuakDB::selectProduktuak(); 
        $mezuak = Komentarioa_DB::selectMensajes();

        $eskariak = EskariaDB::selectAllEskariak();

        include('kategoria_Produktua_eraktutsi.php'); 

    } catch (Exception $e) {
        echo "Errorea: " . $e->getMessage();
    }
} else {
    include('login.php');
}
?>