<?php





use com\leartik\ense\produktuak\ProduktuakDB;



$host = $_SERVER['HTTP_HOST'];
if ($host === 'localhost' || $host === '127.0.0.1') {
    define('API_URL', 'http://localhost/erronka01/api/index.php');
} else {
    
    define('API_URL', 'http://127.0.0.1/api/index.php');
}




class ProductoAPI
{
    private $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function getId()
    {
        return $this->data['id'] ?? null;
    }
    public function getNombre()
    {
        return $this->data['nombre'] ?? '';
    }
    public function getInformacion()
    {
        return $this->data['informacion'] ?? '';
    }
    public function getPrecio()
    {
        return $this->data['precio'] ?? 0;
    }
    
    public function getIrudia()
    {
        return $this->getId() . ".jpg";
    }
    
    public function getNovedad()
    {
        return 1;
    }
}

class KategoriaAPI
{
    private $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function getId()
    {
        return $this->data['id'] ?? null;
    }
    public function getIzena()
    {
        return $this->data['izena'] ?? '';
    }
    public function getIrudia()
    {
        return $this->getId() . ".jpg";
    }
}





if (isset($_GET['id'])) {
    
    
    

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null) {
        
        require_once('klaseak/com/leartik/ense/produktuak/Produktua.php');
        require_once('klaseak/com/leartik/ense/produktuak/ProduktuakDB.php');

        
        $produktua = ProduktuakDB::selectProduktua($id);

        if ($produktua) {
            include('produktua_erakutsi.php');
        } else {
            include('produktua_id_baliogabea.php');
        }
    } else {
        include('produktua_id_baliogabea.php');
    }

} else {
    
    
    

    $novedadeak = [];
    $kategoria_nabarmenduak = [];

    try {
        
        
        $jsonContent = @file_get_contents(API_URL);

        if ($jsonContent !== false) {
            
            $data = json_decode($jsonContent, true);

            
            if (isset($data['novedades']) && is_array($data['novedades'])) {
                foreach ($data['novedades'] as $item) {
                    $novedadeak[] = new ProductoAPI($item);
                }
            }

            
            if (isset($data['kategoriak']) && is_array($data['kategoriak'])) {
                $todasLasCategorias = $data['kategoriak'];
                
                $top3 = array_slice($todasLasCategorias, 0, 3);

                foreach ($top3 as $item) {
                    $kategoria_nabarmenduak[] = new KategoriaAPI($item);
                }
            }
        }
    } catch (Exception $e) {
        
        error_log("API Error: " . $e->getMessage());
    }

    
    
    
    include('hasiera_erakutsi.php');
}
?>