<?php

namespace App\Core;

use App\Config\Database;
use PDO;

/**
 * Modelo base con operaciones CRUD genéricas. Cada modelo específico
 * debe establecer las propiedades `$table` y `$primaryKey` para
 * indicar la tabla y la clave primaria que utiliza.
 */
abstract class Model
{
    /** @var string Nombre de la tabla */
    protected string $table;

    /** @var string Nombre de la clave primaria */
    protected string $primaryKey = 'id';

    /** @var array Lista de campos permitidos para inserción/actualización */
    protected array $fillable = [];

    /** @var PDO Conexión PDO */
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene un registro por su ID.
     *
     * @param int $id
     * @return array|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Obtiene todos los registros de la tabla.
     *
     * @return array
     */
    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC");
        return $stmt->fetchAll();
    }

    /**
     * Inserta un nuevo registro y devuelve el ID generado.
     *
     * @param array $data
     * @return int
     */
    public function create(array $data): int
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $columns = implode(', ', array_keys($fields));
        $placeholders = implode(', ', array_map(fn($f) => ':' . $f, array_keys($fields)));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($fields);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Actualiza un registro existente.
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $fields = array_intersect_key($data, array_flip($this->fillable));
        $set = implode(', ', array_map(fn($f) => "$f = :$f", array_keys($fields)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = :id";
        $fields['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($fields);
    }

    /**
     * Elimina un registro de la tabla.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Devuelve el número total de registros en la tabla.
     *
     * @return int
     */
    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int) $stmt->fetchColumn();
    }
}