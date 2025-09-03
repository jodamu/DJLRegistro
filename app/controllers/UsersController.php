<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RBAC;
use App\Core\Helpers;
use App\Core\CSRF;
use App\Models\User;
use App\Models\Role;

/**
 * Controlador para gestión de usuarios dentro del panel de administración.
 */
class UsersController extends Controller
{
    private RBAC $rbac;

    public function __construct()
    {
        parent::__construct();
        $this->rbac = new RBAC();
    }

    /**
     * Lista todos los usuarios registrados.
     */
    public function index(): void
    {
        $this->requireLogin();
        $this->rbac->authorize('admin');

        $userModel = new User();
        $users = $userModel->all();

        // Obtener roles de cada usuario
        $db = \App\Config\Database::getConnection();
        foreach ($users as &$user) {
            $stmt = $db->prepare('SELECT r.name
                                  FROM roles r
                                  JOIN user_role ur ON r.id = ur.role_id
                                  WHERE ur.user_id = :uid
                                  LIMIT 1');
            $stmt->execute(['uid' => $user['id']]);
            $user['role'] = $stmt->fetchColumn() ?: '-';
        }

        $this->render('users/index', compact('users'));
    }

    /**
     * Muestra formulario y crea un nuevo usuario (solo admin).
     */
    public function create(): void
    {
        $this->requireLogin();
        $this->rbac->authorize('admin');

        $userModel = new User();
        $roleModel = new Role();
        $roles = $roleModel->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } else {
                $name     = $_POST['name'] ?? '';
                $email    = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';
                $roleId   = (int)($_POST['role_id'] ?? 0);

                if (!$name || !$email || !$password || !$roleId) {
                    $error = 'Todos los campos son obligatorios';
                } else {
                    // Crear usuario
                    $userId = $userModel->create([
                        'name'      => $name,
                        'email'     => $email,
                        'pass_hash' => password_hash($password, PASSWORD_DEFAULT),
                        'status'    => 1,
                    ]);

                    // Asignar rol
                    $db = \App\Config\Database::getConnection();
                    $stmt = $db->prepare('INSERT INTO user_role (user_id, role_id) VALUES (:uid, :rid)');
                    $stmt->execute(['uid' => $userId, 'rid' => $roleId]);

                    Helpers::redirect('/users');
                }
            }
        }

        $csrf = CSRF::generate();
        $this->render('users/create', compact('roles', 'csrf'));
    }
}
