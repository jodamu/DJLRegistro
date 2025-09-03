<?php

namespace App\Core;

/**
 * Router sencillo basado en convenciones. Traducirá URLs del tipo
 * `/controlador/metodo/param1/param2` a llamadas de clase y método
 * correspondientes dentro del espacio de nombres App\Controllers.
 */
class Router
{
    /**
     * Resuelve la URI solicitada y ejecuta el controlador correspondiente.
     *
     * @param string $uri
     * @return void
     */
    public static function dispatch(string $uri): void
    {
        // Eliminar cadena de consulta
        $path = parse_url($uri, PHP_URL_PATH);
        $path = trim($path, '/');

        // Ajuste para eliminar la ruta base del PATH si la aplicación se aloja en una subcarpeta.
        // Tomamos el PATH definido en la variable BASE_URL (por ejemplo 'djleventos/public')
        // y lo removemos del inicio del $path si está presente.
        $basePath = parse_url(\App\Config\Config::env('BASE_URL', ''), PHP_URL_PATH) ?? '';
        $basePath = trim($basePath, '/');
        if ($basePath !== '' && str_starts_with($path, $basePath)) {
            $path = substr($path, strlen($basePath));
            $path = trim($path, '/');
        }

        // Por defecto: dashboard/index
        $controllerName = 'DashboardController';
        $method = 'index';
        $params = [];

        if ($path !== '' && $path !== 'index.php') {
            $segments = explode('/', $path);
            $controllerName = ucfirst(array_shift($segments)) . 'Controller';
            $method = $segments[0] ?? 'index';
            $params = array_slice($segments, 1);
        }

        $controllerClass = 'App\\Controllers\\' . $controllerName;

        if (!class_exists($controllerClass)) {
            http_response_code(404);
            echo "404 - Controlador no encontrado";
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "404 - Acción no encontrada";
            return;
        }

        // Ejecutar acción con parámetros variables
        call_user_func_array([$controller, $method], $params);
    }
}