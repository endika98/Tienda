<?php
namespace com\leartik\ense\denda;

use PDO;
use Exception;


require_once(__DIR__ . '/../DB.php');
require_once(__DIR__ . '/../bezeroak/BezeroakDB.php');
require_once(__DIR__ . '/../produktuak/ProduktuakDB.php');
require_once(__DIR__ . '/Eskaria.php');
require_once(__DIR__ . '/Detailea.php');

use com\leartik\ense\DB;
use com\leartik\ense\bezeroak\BezeroakDB;
use com\leartik\ense\produktuak\ProduktuakDB;

class EskariaDB
{


    public static function insertEskaria($idBezeroa)
    {
        try {
            $db = DB::getDBConnection();
            $sql = "INSERT INTO eskariak (id_bezeroa) VALUES (:idb)";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':idb', $idBezeroa);
            $stmt->execute();
            return $db->lastInsertId();
        } catch (Exception $e) {
            return false;
        }
    }

    public static function insertDetaileak($idEskaria, $listaProductos)
    {
        try {
            $db = DB::getDBConnection();
            $sql = "INSERT INTO eskaria_detaileak (id_eskaria, id_produktua, kopurua, prezioa) 
                    VALUES (:ide, :idp, :kop, :pre)";
            $stmt = $db->prepare($sql);

            foreach ($listaProductos as $detailea) {
                $prod = $detailea->getProduktua();
                $stmt->bindValue(':ide', $idEskaria);
                $stmt->bindValue(':idp', $prod->getId());
                $stmt->bindValue(':kop', $detailea->getKopurua());
                $stmt->bindValue(':pre', $prod->getPrecio());
                $stmt->execute();
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }




    public static function selectAllEskariak()
    {
        $eskariak = [];
        try {
            $db = DB::getDBConnection();
            $sql = "SELECT * FROM eskariak ORDER BY data DESC";
            $result = $db->query($sql);

            foreach ($result as $row) {

                $e = new Eskaria();
                $e->setId($row['id']);
                $e->setData($row['data']);

                $e->setEgoera(isset($row['egoera']) ? $row['egoera'] : 0);


                $bezeroa = BezeroakDB::selectBezeroa($row['id_bezeroa']);
                $e->setBezeroa($bezeroa);


                $detalles = self::selectDetaileakByIdEskaria($row['id']);
                $e->setDetaileak($detalles);

                $eskariak[] = $e;
            }
            return $eskariak;
        } catch (Exception $e) {
            return [];
        }
    }


    public static function selectDetaileakByIdEskaria($idEskaria)
    {
        $lista = [];
        try {
            $db = DB::getDBConnection();
            $stmt = $db->prepare("SELECT * FROM eskaria_detaileak WHERE id_eskaria = :id");
            $stmt->bindValue(':id', $idEskaria);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $d = new Detailea();
                $d->setKopurua($row['kopurua']);


                $prod = ProduktuakDB::selectProduktua($row['id_produktua']);
                $d->setProduktua($prod);

                $lista[] = $d;
            }
        } catch (Exception $e) {
        }
        return $lista;
    }


    public static function updateEgoera($id, $nuevoEstado)
    {
        try {
            $db = DB::getDBConnection();
            $stmt = $db->prepare("UPDATE eskariak SET egoera = :st WHERE id = :id");
            $stmt->bindValue(':st', $nuevoEstado);
            $stmt->bindValue(':id', $id);
            return $stmt->execute();
        } catch (Exception $e) {
            return false;
        }
    }


    public static function deleteEskaria($id)
    {
        try {
            $db = DB::getDBConnection();


            $stmt1 = $db->prepare("DELETE FROM eskaria_detaileak WHERE id_eskaria = :id");
            $stmt1->bindValue(':id', $id);
            $stmt1->execute();


            $stmt2 = $db->prepare("DELETE FROM eskariak WHERE id = :id");
            $stmt2->bindValue(':id', $id);
            return $stmt2->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public static function selectEskaria($id)
    {
        try {
            $db = DB::getDBConnection();
            $stmt = $db->prepare("SELECT * FROM eskariak WHERE id = :id");
            $stmt->bindValue(':id', $id);
            $stmt->execute();

            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $e = new Eskaria();
                $e->setId($row['id']);
                $e->setData($row['data']);
                $e->setEgoera(isset($row['egoera']) ? $row['egoera'] : 0);


                $e->setBezeroa(BezeroakDB::selectBezeroa($row['id_bezeroa']));

                $e->setDetaileak(self::selectDetaileakByIdEskaria($row['id']));

                return $e;
            }
            return null;
        } catch (Exception $e) {
            return null;
        }
    }

    public static function selectEskariakByBezeroa($idBezeroa)
    {
        $eskariak = [];
        try {
            $db = DB::getDBConnection();
            $sql = "SELECT * FROM eskariak WHERE id_bezeroa = :id ORDER BY data DESC";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idBezeroa);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $e = new Eskaria();
                $e->setId($row['id']);
                $e->setData($row['data']);
                $e->setEgoera(isset($row['egoera']) ? $row['egoera'] : 0);

                // No necesitamos cargar el bezeroa completo si ya sabemos quién es, 
                // pero por consistencia podríamos. Opcional.
                //$e->setBezeroa(BezeroakDB::selectBezeroa($row['id_bezeroa']));

                // Cargamos los detalles para mostrar totales y productos
                $detalles = self::selectDetaileakByIdEskaria($row['id']);
                $e->setDetaileak($detalles);

                $eskariak[] = $e;
            }
            return $eskariak;
        } catch (Exception $e) {
            return [];
        }
    }
}
?>