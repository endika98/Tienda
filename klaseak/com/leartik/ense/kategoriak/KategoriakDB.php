<?php
namespace com\leartik\ense\kategoriak;

use PDO;
use Exception;

require_once(__DIR__ . '/../DB.php');

if (!class_exists('com\leartik\ense\kategoriak\KategoriakDB')) {
    class KategoriakDB
    {
        public static function selectKategoriak()
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $erregistroak = $db->query("SELECT * FROM kategoriak ORDER BY id DESC");
                $kategoriak = array();

                while ($erregistroa = $erregistroak->fetch()) {
                    $kategoria = new Kategoria();
                    $kategoria->setId($erregistroa['id']);
                    $kategoria->setIzena($erregistroa['izena']);
                    $kategoriak[] = $kategoria;
                }

                return $kategoriak;
            } catch (Exception $e) {
                echo "<p>Salbuespena (selectKategoriak): " . $e->getMessage() . "</p>\n";
                return null;
            }
        }

        public static function selectKategoria($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $erregistroak = $db->query("SELECT * FROM kategoriak WHERE id=" . (int) $id);
                $kategoria = null;

                if ($erregistroa = $erregistroak->fetch()) {
                    $kategoria = new Kategoria();
                    $kategoria->setId($erregistroa['id']);
                    $kategoria->setIzena($erregistroa['izena']);
                }

                return $kategoria;
            } catch (Exception $e) {
                echo "<p>Salbuespena (selectKategoria): " . $e->getMessage() . "</p>\n";
                return null;
            }
        }

        public static function insertKategoria($kategoria)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "INSERT INTO kategoriak (izena) VALUES ";
                $sql .= "('" . $kategoria->getIzena() . "')";
                $emaitza = $db->exec($sql);
                return $emaitza;
            } catch (Exception $e) {
                echo "<p>Salbuespena (insertKategoria): " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }

        public static function updateKategoria($kategoria)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "UPDATE kategoriak SET ";
                $sql .= "izena='" . $kategoria->getIzena() . "' ";
                $sql .= "WHERE id=" . (int) $kategoria->getId();
                $emaitza = $db->exec($sql);
                return $emaitza; 
            } catch (Exception $e) {
                echo "<p>Salbuespena (updateKategoria): " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }

        public static function deleteKategoria($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "DELETE FROM kategoriak WHERE id=" . (int) $id;
                $emaitza = $db->exec($sql);
                return $emaitza; 
            } catch (Exception $e) {
                echo "<p>Salbuespena (deleteKategoria): " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }
    }
}
?>