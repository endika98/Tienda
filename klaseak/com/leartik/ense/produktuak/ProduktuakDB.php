<?php

namespace com\leartik\ense\produktuak;

use PDO;
use Exception;

require_once(__DIR__ . '/../DB.php');
require_once(__DIR__ . '/Produktua.php');

if (!class_exists('com\leartik\ense\produktuak\ProduktuakDB')) {
    class ProduktuakDB
    {
        
        public static function selectProduktuak()
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $erregistroak = $db->query("SELECT p.*, k.izena as kategoria_izena FROM produktuak p LEFT JOIN kategoriak k ON p.kategoria_id = k.id");
                $produktuak = array();

                while ($erregistroa = $erregistroak->fetch()) {
                    $produktua = new Produktua();
                    $produktua->setId($erregistroa['id']);
                    $produktua->setNombre($erregistroa['nombre']);
                    $produktua->setMarca($erregistroa['marca']);
                    $produktua->setModelo($erregistroa['modelo']);
                    $produktua->setKategoriaId($erregistroa['kategoria_id']);
                    $produktua->setKategoria($erregistroa['kategoria_izena']);
                    $produktua->setAnio($erregistroa['año']);
                    $produktua->setInformacion($erregistroa['informacion']);
                    $produktua->setPrecio($erregistroa['precio']);
                    $produktua->setDescuento($erregistroa['descuento']);
                    $produktua->setNovedad($erregistroa['novedad']);
                    $produktuak[] = $produktua;
                }

                return $produktuak;
            } catch (Exception $e) {
                echo "<p>Salbuespena: " . $e->getMessage() . "</p>\n";
                return null;
            }
        }

        public static function selectProduktuakPorKategoria($katId)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $erregistroak = $db->query("SELECT p.*, k.izena as kategoria_izena FROM produktuak p LEFT JOIN kategoriak k ON p.kategoria_id = k.id WHERE p.kategoria_id=" . (int) $katId . " ORDER BY p.id DESC");
                $produktuak = array();

                while ($erregistroa = $erregistroak->fetch()) {
                    $produktua = new Produktua();
                    $produktua->setId($erregistroa['id']);
                    $produktua->setNombre($erregistroa['nombre']);
                    $produktua->setMarca($erregistroa['marca']);
                    $produktua->setModelo($erregistroa['modelo']);
                    $produktua->setKategoria($erregistroa['kategoria_izena']);
                    $produktua->setAnio($erregistroa['año']);
                    $produktua->setInformacion($erregistroa['informacion']);
                    $produktua->setPrecio($erregistroa['precio']);
                    $produktua->setDescuento($erregistroa['descuento']);
                    $produktua->setNovedad($erregistroa['novedad']);
                    $produktuak[] = $produktua;
                }

                return $produktuak;
            } catch (Exception $e) {
                echo "<p>Salbuespena (selectProduktuakPorKategoria): " . $e->getMessage() . "</p>\n";
                return null;
            }
        }


        public static function selectProduktua($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $erregistroak = $db->query("SELECT p.*, k.izena as kategoria_izena FROM produktuak p LEFT JOIN kategoriak k ON p.kategoria_id = k.id WHERE p.id=" . (int) $id);
                $produktua = null;

                if ($erregistroa = $erregistroak->fetch()) {
                    $produktua = new Produktua();
                    $produktua->setId($erregistroa['id']);
                    $produktua->setNombre($erregistroa['nombre']);
                    $produktua->setMarca($erregistroa['marca']);
                    $produktua->setModelo($erregistroa['modelo']);
                    $produktua->setKategoria($erregistroa['kategoria_izena']);
                    $produktua->setAnio($erregistroa['año']);
                    $produktua->setInformacion($erregistroa['informacion']);
                    $produktua->setPrecio($erregistroa['precio']);
                    $produktua->setDescuento($erregistroa['descuento']);
                    $produktua->setNovedad($erregistroa['novedad']);
                }

                return $produktua;
            } catch (Exception $e) {
                echo "<p>Salbuespena: " . $e->getMessage() . "</p>\n";
                return null;
            }
        }

        public static function insertProduktua($produktua)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "INSERT INTO produktuak (nombre, marca, modelo, kategoria_id, kategoria_izena, año, informacion, precio, descuento, novedad) VALUES ";
                $sql = $sql . "('" . $produktua->getNombre() . "'";
                $sql = $sql . ",'" . $produktua->getMarca() . "'";
                $sql = $sql . ",'" . $produktua->getModelo() . "'";
                $sql = $sql . "," . (int)$produktua->getKategoriaId();
                $sql = $sql . ",'" . $produktua->getKategoria() . "'";
                $sql = $sql . "," . ($produktua->getAnio() !== null ? $produktua->getAnio() : "NULL");
                $sql = $sql . ",'" . $produktua->getInformacion() . "'";
                $sql = $sql . "," . (float)$produktua->getPrecio();
                $sql = $sql . "," . (int)$produktua->getDescuento();
                $sql = $sql . "," . $produktua->getNovedad() . ")";

                $emaitza = $db->exec($sql);

                if ($emaitza > 0) {
                    
                    return (int) $db->lastInsertId();
                } else {
                    return 0;
                }
            } catch (Exception $e) {
                echo "<p>Salbuespena: " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }

        public static function updateProduktua($produktua)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "UPDATE produktuak SET ";
                $sql .= "nombre='" . $produktua->getNombre() . "', ";
                $sql .= "marca='" . $produktua->getMarca() . "', ";
                $sql .= "modelo='" . $produktua->getModelo() . "', ";
                $sql .= "kategoria_id=" . (int)$produktua->getKategoriaId() . ", ";
                $sql .= "kategoria_izena='" . $produktua->getKategoria() . "', ";
                $sql .= "año=" . ($produktua->getAnio() !== null ? $produktua->getAnio() : "NULL") . ", ";
                $sql .= "informacion='" . $produktua->getInformacion() . "', ";
                $sql .= "precio=" . (float)$produktua->getPrecio() . ", ";
                $sql .= "descuento=" . (int)$produktua->getDescuento() . ", ";
                $sql .= "novedad=" . $produktua->getNovedad() . " ";
                $sql .= "WHERE id=" . (int) $produktua->getId();
                $emaitza = $db->exec($sql);
                return $emaitza; 
            } catch (Exception $e) {
                echo "<p>Salbuespena: " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }

        public static function deleteProduktua($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                $sql = "DELETE FROM produktuak WHERE id=" . (int) $id;
                $emaitza = $db->exec($sql);
                return $emaitza; 
            } catch (Exception $e) {
                echo "<p>Salbuespena: " . $e->getMessage() . "</p>\n";
                return 0;
            }
        }
    }
}