<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modelo para la tabla `roles`.
 */
class Role extends Model
{
    protected string $table = 'roles';
    protected string $primaryKey = 'id';
    protected array $fillable = [
        'name',
        'description',
    ];

    /**
     * Busca un rol por su nombre y devuelve el registro o null.
     *
     * @param string $name
     * @return array|null
     */
    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE name = :name LIMIT 1");
        $stmt->execute(['name' => $name]);
        $role = $stmt->fetch();
        return $role ?: null;
    }
}
