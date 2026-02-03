<?php
namespace com\leartik\ense\bezeroak;

use PDO;
use Exception;

require_once(__DIR__ . '/../DB.php');

require_once(__DIR__ . '/Bezeroa.php');

if (!class_exists('com\leartik\ense\bezeroak\BezeroakDB')) {

    class BezeroakDB
    {

        
        
        
        
        private static function getDBConnection()
        {
            return \com\leartik\ense\DB::getDBConnection();
        }

        
        public static function insertBezeroa(Bezeroa $bezeroa)
        {
            try {
                $db = self::getDBConnection();

                
                $check = $db->prepare("SELECT count(*) FROM bezeroak WHERE emaila = :email");
                $check->bindValue(':email', $bezeroa->getEmaila());
                $check->execute();

                if ($check->fetchColumn() > 0) {
                    return false; 
                }

                
                $queryId = $db->query("SELECT MAX(id) FROM bezeroak");
                $maxId = $queryId->fetchColumn();
                $newId = ($maxId) ? $maxId + 1 : 1;

                
                $sql = "INSERT INTO bezeroak (id, izena, abizenak, helbidea, herria, posta_kodea, probintzia, emaila, pasahitza) 
                        VALUES (:id, :izena, :abizenak, :helbidea, :herria, :pk, :prob, :email, :pass)";

                $stmt = $db->prepare($sql);

                
                
                $hash = password_hash($bezeroa->getPasahitza(), PASSWORD_DEFAULT);

                
                $stmt->bindValue(':id', $newId);
                $stmt->bindValue(':izena', $bezeroa->getIzena());
                $stmt->bindValue(':abizenak', $bezeroa->getAbizenak());
                $stmt->bindValue(':helbidea', $bezeroa->getHelbidea());
                $stmt->bindValue(':herria', $bezeroa->getHerria());
                $stmt->bindValue(':pk', $bezeroa->getPostaKodea());
                $stmt->bindValue(':prob', $bezeroa->getProbintzia());
                $stmt->bindValue(':email', $bezeroa->getEmaila());
                $stmt->bindValue(':pass', $hash);

                $stmt->execute();

                
                return $newId;

            } catch (Exception $e) {
                
                
                return 0;
            }
        }

        
        public static function selectBezeroa($id)
        {
            try {
                $db = self::getDBConnection();
                $sql = "SELECT * FROM bezeroak WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->bindValue(':id', $id);
                $stmt->execute();

                if ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $b = new Bezeroa();
                    $b->setId($fila['id']);
                    $b->setIzena($fila['izena']);
                    $b->setAbizenak($fila['abizenak']);
                    $b->setHelbidea($fila['helbidea']);
                    $b->setHerria($fila['herria']);
                    $b->setPostaKodea($fila['posta_kodea']);
                    $b->setProbintzia($fila['probintzia']);
                    $b->setEmaila($fila['emaila']);
                    return $b;
                }
                return null;
            } catch (Exception $e) {
                return null;
            }
        }

        
        public static function verificarUsuario($email, $password)
        {
            try {
                $db = self::getDBConnection();

                
                $sql = "SELECT * FROM bezeroak WHERE emaila = :email";
                $stmt = $db->prepare($sql);
                $stmt->bindValue(':email', $email);
                $stmt->execute();

                
                if ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    
                    if (password_verify($password, $fila['pasahitza'])) {

                        
                        $b = new Bezeroa();
                        $b->setId($fila['id']);
                        $b->setIzena($fila['izena']);
                        $b->setAbizenak($fila['abizenak']);
                        $b->setHelbidea($fila['helbidea']);
                        $b->setHerria($fila['herria']);
                        $b->setPostaKodea($fila['posta_kodea']);
                        $b->setProbintzia($fila['probintzia']);
                        $b->setEmaila($fila['emaila']);
                        

                        return $b;
                    }
                }
                return null; 

            } catch (Exception $e) {
                return null;
            }
        }
    }
}
?>