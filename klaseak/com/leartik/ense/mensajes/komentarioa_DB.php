<?php
namespace com\leartik\ense\mensajes;

use PDO;
use Exception;

require_once(__DIR__ . '/../DB.php');





if (!class_exists('com\leartik\ense\mensajes\Komentarioa_DB')) {

    class Komentarioa_DB
    {


        
        public static function insertKomentarioa($komentarioa)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                

                
                $sql = "INSERT INTO mensajes (id, nombre, apellidos, telefono, email, mensaje, fecha_envio, estado, produktu_id) 
                        VALUES (NULL, :nombre, :apellidos, :telefono, :email, :mensaje, datetime('now', 'localtime'), 0, :produktu_id)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':nombre' => $komentarioa->getIzena(),
                    ':apellidos' => $komentarioa->getApellidos(),
                    ':telefono' => $komentarioa->getTelefono(), 
                    ':email' => $komentarioa->getEmail(),
                    ':mensaje' => $komentarioa->getKomentarioaren_testua(),
                    ':produktu_id' => $komentarioa->getId_produktua()
                ]);

                return $stmt->rowCount() > 0;

            } catch (Exception $e) {
                error_log("DB Salbuespena (Mensaje Insert): " . $e->getMessage());
                return false;
            }
        }

        
        public static function updateEstadoMensaje($id, $estado)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                

                $sql = "UPDATE mensajes SET estado = :estado WHERE id = :id";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':estado' => $estado,
                    ':id' => $id
                ]);

                return $stmt->rowCount() > 0;

            } catch (Exception $e) {
                error_log("DB Salbuespena (Mensaje Update Estado): " . $e->getMessage());
                return false;
            }
        }

        
        public static function deleteMensajePorId($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                

                $sql = "DELETE FROM mensajes WHERE id = :id";

                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $id]);

                return $stmt->rowCount() > 0;

            } catch (Exception $e) {
                error_log("DB Salbuespena (Mensaje Delete): " . $e->getMessage());
                return false;
            }
        }

        
        public static function selectMensajePorId($id)
        {
            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                

                
                $sql = "SELECT id, nombre, apellidos, telefono, email, mensaje, estado, produktu_id, fecha_envio
                        FROM mensajes WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->execute([':id' => $id]);

                $erregistroa = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($erregistroa) {
                    $komentarioa = new Komentarioa();

                    $komentarioa->setId($erregistroa['id']);
                    $komentarioa->setIzena($erregistroa['nombre']);
                    $komentarioa->setApellidos($erregistroa['apellidos']);
                    $komentarioa->setTelefono($erregistroa['telefono']); 
                    $komentarioa->setEmail($erregistroa['email']);
                    $komentarioa->setKomentarioaren_testua($erregistroa['mensaje']);
                    $komentarioa->setId_produktua($erregistroa['produktu_id']);
                    $komentarioa->setErantzunda($erregistroa['estado']);

                    
                    if (!empty($erregistroa['fecha_envio'])) {
                        $komentarioa->setFechaEnvio($erregistroa['fecha_envio']);
                    }

                    return $komentarioa;
                }

                return null;
            } catch (Exception $e) {
                error_log("DB Salbuespena (Select por ID): " . $e->getMessage());
                return null;
            }
        }

        
        public static function selectMensajes()
        {
            $mezuak = [];

            try {
                $db = \com\leartik\ense\DB::getDBConnection();
                

                
                $sql = "SELECT id, nombre, apellidos, telefono, email, mensaje, estado, produktu_id, fecha_envio
                        FROM mensajes ORDER BY fecha_envio DESC";

                $stmt = $db->prepare($sql);
                $stmt->execute();

                while ($erregistroa = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $komentarioa = new Komentarioa();

                    $komentarioa->setId($erregistroa['id']);
                    $komentarioa->setIzena($erregistroa['nombre']);
                    $komentarioa->setApellidos($erregistroa['apellidos']);
                    $komentarioa->setTelefono($erregistroa['telefono']); 
                    $komentarioa->setEmail($erregistroa['email']);
                    $komentarioa->setKomentarioaren_testua($erregistroa['mensaje']);
                    $komentarioa->setId_produktua($erregistroa['produktu_id']);
                    $komentarioa->setErantzunda($erregistroa['estado']);

                    
                    $komentarioa->setFechaEnvio($erregistroa['fecha_envio']);

                    $mezuak[] = $komentarioa;
                }

                return $mezuak;
            } catch (Exception $e) {
                error_log("DB Salbuespena (Mensaje Select): " . $e->getMessage());
                return [];
            }
        }
    }
}
?>