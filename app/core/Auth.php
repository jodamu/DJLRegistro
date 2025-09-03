<?php

namespace App\Core;

use App\Config\Database;
use PDO;

/**
 * Gestión de autenticación básica con sesiones PHP. Permite iniciar sesión,
 * cerrar sesión, recuperar el usuario actual y verificar su rol.
 */
class Auth
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Intenta autenticar a un usuario con su correo y contraseña.
     *
     * @param string $email
     * @param string $password
     * @return bool
     */
    public function attempt(string $email, string $password): bool
    {
        $stmt = $this->db->prepare("SELECT u.*, r.name AS role_name FROM users u LEFT JOIN user_role ur ON u.id = ur.user_id LEFT JOIN roles r ON ur.role_id = r.id WHERE u.email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['pass_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            return true;
        }
        return false;
    }

    /**
     * Cierra la sesión del usuario actual.
     */
    public function logout(): void
    {
        unset($_SESSION['user_id']);
    }

    /**
     * Verifica si hay un usuario autenticado.
     *
     * @return bool
     */
    public function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Devuelve un arreglo con información del usuario actual y su rol.
     *
     * @return array|null
     */
    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }
        $userId = $_SESSION['user_id'];
        $stmt = $this->db->prepare("SELECT u.*, r.name AS role_name FROM users u LEFT JOIN user_role ur ON u.id = ur.user_id LEFT JOIN roles r ON ur.role_id = r.id WHERE u.id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /**
     * Determina si el usuario actual tiene alguno de los roles indicados.
     *
     * @param array|string $roles
     * @return bool
     */
    public function hasRole(array|string $roles): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }
        $userRole = $user['role_name'] ?? null;
        if (is_array($roles)) {
            return in_array($userRole, $roles, true);
        }
        return $userRole === $roles;
    }
}