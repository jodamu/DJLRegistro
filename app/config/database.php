<?php

namespace App\Config;

use PDO;
use PDOException;

/**
 * Gestiona la creación de conexiones PDO a la base de datos MySQL.
 */
class Database
{
    /**
     * Crea una nueva instancia de conexión PDO utilizando los valores
     * de las variables de entorno. Lanza una excepción si no puede
     * establecer la conexión.
     *
     * @return PDO
     */
    public static function getConnection(): PDO
    {
        Config::loadEnv();
        $host = Config::env('DB_HOST', 'localhost');
        $db   = Config::env('DB_DATABASE', 'djleventos');
        $user = Config::env('DB_USERNAME', 'root');
        $pass = Config::env('DB_PASSWORD', '');

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $db);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw new PDOException('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }
}