<?php
require('../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require('../klaseak/com/leartik/ense/produktuak/Produktua.php');
require('../klaseak/com/leartik/ense/mensajes/komentarioa.php');

require('../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
require('../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');
require('../klaseak/com/leartik/ense/mensajes/komentarioa_DB.php');

use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\produktuak\ProduktuakDB;
use com\leartik\ense\mensajes\Komentarioa_DB;




$kategoriak = KategoriakDB::selectKategoriak();
$produktuak = ProduktuakDB::selectProduktuak();


$mezua = "";
$izena = "";
$abizenak = "";
$telf = "";
$email = "";
$mezua_testua = "";
$id_kategoria_selektatua = null;
$id_produktua_selektatua = null;



if (isset($_POST['gorde'])) {
    
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    
    $izena = trim($_POST['izena'] ?? '');
    $abizenak = trim($_POST['abizenak'] ?? '');
    $telf = trim($_POST['telf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mezua_testua = trim($_POST['mezua_testua'] ?? '');

    $id_kategoria_raw = $_POST['id_kategoria'] ?? '0';
    $id_produktua_raw = $_POST['id_produktua'] ?? '0';

    $id_kategoria_selektatua = filter_var($id_kategoria_raw, FILTER_VALIDATE_INT);
    $id_produktua_selektatua = filter_var($id_produktua_raw, FILTER_VALIDATE_INT);

    if ($id_kategoria_selektatua === false || $id_kategoria_selektatua === null)
        $id_kategoria_selektatua = 0;
    if ($id_produktua_selektatua === false || $id_produktua_selektatua === null)
        $id_produktua_selektatua = 0;


    
    if (
        strlen($izena) > 0 &&
        strlen($abizenak) > 0 &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        strlen($mezua_testua) > 0
    ) {

        
        $komentarioa = new \com\leartik\ense\mensajes\Komentarioa();

        
        
        
        $komentarioa->setIzena($izena); 
        $komentarioa->setApellidos($abizenak); 
        $komentarioa->setTelefono($telf); 
        $komentarioa->setEmail($email); 

        
        if ($id_produktua_selektatua > 0) {
            $komentarioa->setId_produktua($id_produktua_selektatua);
        }

        
        $komentarioa->setKomentarioaren_testua($mezua_testua);

        
        if (Komentarioa_DB::insertKomentarioa($komentarioa)) { 

            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'message' => 'Mezua ondo bidali da!']);
                exit;
            }

            
            include('komentarioa_gorde_da.php');
            exit;

        } else {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Errorea datuak gordetzean. Saiatu berriro.']);
                exit;
            }
            
            $mezua = "Errorea datuak gordetzean. Saiatu berriro."; 
            include('komentarioa_ez_da_gorde.php');
            exit;
        }
    } else {
        
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Mesedez, bete izena, abizenak, email baliodun bat eta mezua.']);
            exit;
        }
        $mezua = "Mesedez, bete izena, abizenak, email baliodun bat eta mezua.";
        
        include('komentario_berria.php');
    }
} else {
    
    
    include('komentario_berria.php');
}
?>