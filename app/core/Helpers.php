<?php

namespace App\Core;

use App\Config\Config;

/**
 * Funciones auxiliares para toda la aplicación.
 */
class Helpers
{
    /**
     * Redirige a una ruta relativa dentro del `BASE_URL`.
     *
     * @param string $path
     */
    public static function redirect(string $path): void
    {
        $base = rtrim(Config::env('BASE_URL', ''), '/');
        header('Location: ' . $base . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Escapa datos para prevenir XSS.
     *
     * @param string|null $string
     * @return string
     */
    public static function e(?string $string): string
    {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}