<?php
class Database {
    private static $pdo = null;
    public static function getConnection() {
        if (self::$pdo === null) {
            $host = 'localhost';
            $db = 'crud_produk_db';
            $user = 'root';  
            $pass = 'AsuKayang69';    
            $charset = 'utf8mb4';
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            //TTD Putu
            try {
                self::$pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>