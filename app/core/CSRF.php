<?php

namespace App\Core;

/**
 * Utilidad para proteger formularios de ataques CSRF generando y
 * validando tokens. Los tokens se almacenan en la sesión.
 */
class CSRF
{
    /**
     * Genera un token único y lo almacena en la sesión. Devuelve el token
     * para incluirlo en formularios como campo oculto.
     *
     * @return string
     */
    public static function generate(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION['_csrf_token'] = $token;
        return $token;
    }

    /**
     * Verifica que el token recibido coincida con el almacenado en sesión.
     *
     * @param string|null $token
     * @return bool
     */
    public static function verify(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!$token || !isset($_SESSION['_csrf_token'])) {
            return false;
        }
        $result = hash_equals($_SESSION['_csrf_token'], $token);
        // Una vez utilizado el token se invalida para evitar reutilización
        unset($_SESSION['_csrf_token']);
        return $result;
    }
}