<?php
namespace com\leartik\ense;

use PDO;
use Exception;

class DB
{
    public static function getDBConnection()
    {
        $path = __DIR__ . '/../../../../database/denda.db';

        try {
            $db = new PDO("sqlite:" . $path);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $db;
        } catch (Exception $e) {
            throw new Exception("Database connection error: " . $e->getMessage());
        }
    }
}
?>