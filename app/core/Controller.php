<?php

namespace App\Core;

use App\Core\Auth;

/**
 * Clase base para todos los controladores. Provee métodos para
 * renderizar vistas y acceder a información de autenticación.
 */
class Controller
{
    /**
     * Instancia de Auth para gestionar sesiones y usuarios.
     *
     * @var Auth
     */
    protected Auth $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    /**
     * Renderiza una vista opcionalmente con un layout base de AdminLTE.
     *
     * @param string $view Ruta relativa dentro de `app/views` (sin extensión)
     * @param array  $data Datos a exponer en la vista
     * @param bool   $layout Indica si debe incluir la estructura base
     *
     * @return void
     */
    protected function render(string $view, array $data = [], bool $layout = true): void
    {
        extract($data);
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Vista no encontrada: {$view}");
        }

        if ($layout) {
            // Variables globales disponibles en layout
            $user = $this->auth->user();
            $role = $user['role'] ?? null;
            include dirname(__DIR__) . '/views/templates/header.php';
            include dirname(__DIR__) . '/views/templates/sidebar.php';
            include $viewFile;
            include dirname(__DIR__) . '/views/templates/footer.php';
        } else {
            include $viewFile;
        }
    }

    /**
     * Verifica que el usuario esté autenticado. Si no lo está, redirige
     * al formulario de login y detiene la ejecución.
     */
    protected function requireLogin(): void
    {
        if (!$this->auth->check()) {
            Helpers::redirect('/auth/login');
            exit;
        }
    }
}