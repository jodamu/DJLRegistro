<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modelo para la tabla `users`.
 */
class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    protected array $fillable = [
        'name',
        'email',
        'pass_hash',
        'status',
    ];
}