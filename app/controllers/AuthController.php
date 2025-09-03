<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Core\CSRF;

/**
 * Controlador para gestionar autenticación: login y logout.
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión y procesa el login.
     */
    public function login(): void
    {
        // Si ya está autenticado redirige al dashboard
        if ($this->auth->check()) {
            Helpers::redirect('/dashboard/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } elseif ($this->auth->attempt($email, $password)) {
                Helpers::redirect('/dashboard/index');
            } else {
                $error = 'Credenciales incorrectas';
            }
            // Si llega aquí, muestra error
            $csrf = CSRF::generate();
            $this->render('auth/login', compact('error', 'csrf'), false);
            return;
        }
        // GET: mostrar formulario
        $csrf = CSRF::generate();
        $this->render('auth/login', compact('csrf'), false);
    }

    /**
     * Cierra la sesión y redirige al formulario de login.
     */
    public function logout(): void
    {
        $this->auth->logout();
        Helpers::redirect('/auth/login');
    }

    public function register(): void
    {
        // Comprobar si ya existe algún usuario; en ese caso, redirigir al login
        $userModel = new \App\Models\User();
        if ($userModel->countAll() > 0) {
            Helpers::redirect('/auth/login');
        }

        // Procesar envío del formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } else {
                $name     = $_POST['name'] ?? '';
                $email    = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                if (!$name || !$email || !$password) {
                    $error = 'Todos los campos son obligatorios';
                } else {
                    $passHash = password_hash($password, PASSWORD_DEFAULT);
                    $userId = $userModel->create([
                        'name'      => $name,
                        'email'     => $email,
                        'pass_hash' => $passHash,
                        'status'    => 1,
                    ]);

                    // Asignar rol de admin
                    $roleModel = new \App\Models\Role();
                    $role = $roleModel->findByName('admin');
                    if ($role) {
                        $roleId = $role['id'];
                        $db = \App\Config\Database::getConnection();
                        $stmt = $db->prepare('INSERT INTO user_role (user_id, role_id) VALUES (:user_id, :role_id)');
                        $stmt->execute(['user_id' => $userId, 'role_id' => $roleId]);
                    }

                    // Autenticar y redirigir al dashboard
                    $this->auth->attempt($email, $password);
                    Helpers::redirect('/dashboard/index');
                    return;
                }
            }

            $csrf = CSRF::generate();
            $this->render('auth/register', compact('error', 'csrf'), false);
            return;
        }

        $csrf = CSRF::generate();
        $this->render('auth/register', compact('csrf'), false);
    }
}