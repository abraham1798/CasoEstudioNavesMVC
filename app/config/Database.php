<?php
$configLocal = __DIR__ . "/config.local.php";
require_once (is_file($configLocal) ? $configLocal : __DIR__ . "/config.php");

class Database
{
    private static ?PDO $conexion = null;

    public static function getConnection(): PDO
    {
        if (self::$conexion instanceof PDO) {
            return self::$conexion;
        }

$puerto = defined("DB_PORT") ? DB_PORT : 3306;
$dsn = "mysql:host=" . DB_HOST . ";port=" . $puerto
     . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
     
        self::$conexion = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);

        return self::$conexion;
    }
}
