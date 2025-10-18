<?php
namespace App\repository;

use PDO;
use PDOException;

class DBConnection {
    private static $connection = null;

    public static function getConnection() {
        if (self::$connection == null) {
            $host = 'localhost';
            $dbname = 'chalenge221';
            $user = 'root';
            $password = '';
            $port = 3306; 

            try {
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
                self::$connection = new PDO($dsn, $user, $password);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "Connexion réussie à MySQL !";
            } catch (PDOException $e) {
                echo "Erreur de connexion : " . $e->getMessage();
            }
        }
        return self::$connection;
    }


    
}

