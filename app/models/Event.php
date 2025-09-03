<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modelo para la tabla `events`.
 */
class Event extends Model
{
    protected string $table = 'events';
    protected string $primaryKey = 'id';

    /**
     * Campos que se pueden insertar o actualizar.
     *
     * @var array
     */
    protected array $fillable = [
        'name',
        'start_date',
        'end_date',
        'branding',
        'settings',
        'active',
    ];
}