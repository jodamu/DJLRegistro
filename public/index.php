<?php
// Punto de entrada para la aplicación. Todas las solicitudes pasan por este archivo.

declare(strict_types=1);

// Carga el autoloader de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Router;

// Carga variables de entorno y configura zona horaria
Config::loadEnv();

// Inicia la sesión si aún no existe
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Eliminar `/index.php` del URI para enrutamiento limpio
$uri = $_SERVER['REQUEST_URI'] ?? '/';

// Delegar al router
Router::dispatch($uri);