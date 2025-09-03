<?php

namespace App\Models;

use App\Core\Model;

/**
 * Modelo para la tabla `attendees`.
 */
class Attendee extends Model
{
    protected string $table = 'attendees';
    protected string $primaryKey = 'id';

    protected array $fillable = [
        'event_id',
        'first_name',
        'last_name',
        'email',
        'document_id',
        'company',
        'role_label',
        'photo',
        'status',
    ];
}