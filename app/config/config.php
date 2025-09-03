<?php

namespace App\Config;

use Dotenv\Dotenv;

/**
 * Clase de configuración que carga variables de entorno utilizando
 * la biblioteca vlucas/phpdotenv. Permite acceder a valores
 * definidos en el archivo `.env` de manera centralizada.
 */
class Config
{
    /**
     * Indica si las variables de entorno ya se han cargado.
     *
     * @var bool
     */
    private static bool $envLoaded = false;

    /**
     * Carga las variables de entorno desde el archivo `.env` ubicado en la raíz del proyecto.
     * Este método es idempotente y solo se ejecuta una vez.
     */
    public static function loadEnv(): void
    {
        if (self::$envLoaded) {
            return;
        }

        $root = dirname(__DIR__, 2);

        // Intenta cargar .env; si no existe, intenta cargar .env.example
        if (file_exists($root . '/.env')) {
            $dotenv = Dotenv::createImmutable($root);
            $dotenv->load();
        } elseif (file_exists($root . '/.env.example')) {
            $dotenv = Dotenv::createImmutable($root, '.env.example');
            $dotenv->load();
        }

        // Configura la zona horaria a partir de la variable de entorno
        date_default_timezone_set($_ENV['TIMEZONE'] ?? 'America/Bogota');

        self::$envLoaded = true;
    }

    /**
     * Devuelve el valor de una variable de entorno. Si no existe, retorna el valor por defecto.
     *
     * @param string $key     Clave de la variable
     * @param mixed  $default Valor por defecto
     *
     * @return mixed
     */
    public static function env(string $key, mixed $default = null): mixed
    {
        self::loadEnv();
        return $_ENV[$key] ?? $default;
    }
}