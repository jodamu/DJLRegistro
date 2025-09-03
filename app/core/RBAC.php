<?php

namespace App\Core;

/**
 * Implementación sencilla de control de acceso basado en roles (RBAC).
 * Permite validar que el usuario actual tenga uno de los roles requeridos
 * antes de ejecutar una acción.
 */
class RBAC
{
    private Auth $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    /**
     * Verifica que el usuario autenticado posea uno de los roles indicados. Si
     * no se cumple, redirige al dashboard o muestra un mensaje de error.
     *
     * @param array|string $roles
     */
    public function authorize(array|string $roles): void
    {
        if (!$this->auth->check() || !$this->auth->hasRole($roles)) {
            // Acceso denegado
            http_response_code(403);
            echo '403 - Acceso denegado';
            exit;
        }
    }
}