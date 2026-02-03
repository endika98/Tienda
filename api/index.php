<?php



header('Content-Type: application/json; charset=utf-8');


require_once('../klaseak/com/leartik/ense/kategoriak/Kategoria.php');
require_once('../klaseak/com/leartik/ense/kategoriak/KategoriakDB.php');
require_once('../klaseak/com/leartik/ense/produktuak/Produktua.php'); 
require_once('../klaseak/com/leartik/ense/produktuak/ProduktuakDB.php'); 

use com\leartik\ense\kategoriak\KategoriakDB;
use com\leartik\ense\produktuak\ProduktuakDB;

try {
    $response = [];

    
    $kategoriak_objs = KategoriakDB::selectKategoriak();
    $kategoriak_array = [];

    if ($kategoriak_objs) {
        foreach ($kategoriak_objs as $k) {
            
            $kategoriak_array[] = [
                'id' => $k->getId(),
                'izena' => $k->getIzena()
            ];
        }
    }

    
    $produktuak_objs = ProduktuakDB::selectProduktuak();
    $novedades_array = [];

    if ($produktuak_objs) {
        foreach ($produktuak_objs as $p) {
            
            if ($p->getNovedad() == 1) {
                $novedades_array[] = [
                    'id' => $p->getId(),
                    'nombre' => $p->getNombre(),
                    'informacion' => $p->getInformacion(),
                    'precio' => $p->getPrecio()
                ];
            }
        }
        
        $novedades_array = array_slice($novedades_array, 0, 3);
    }

    
    
    $response['kategoriak'] = $kategoriak_array; 
    $response['novedades'] = $novedades_array;

    http_response_code(200);
    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["errorea" => "Barne-errore bat gertatu da: " . $e->getMessage()]);
}
?>