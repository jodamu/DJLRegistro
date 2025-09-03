<?php

namespace App\Services;

/**
 * Servicio responsable de generar e imprimir gafetes.
 * Actualmente actúa como fachada y debe ser extendido para soportar
 * plantillas personalizadas y distintas tecnologías de impresión (PDF/ZPL).
 */
class BadgeService
{
    /**
     * Genera un contenido de gafete a partir de datos del asistente.
     * En este ejemplo se devuelve HTML simple; en una implementación real
     * debería cargarse una plantilla configurable.
     *
     * @param array $attendee
     * @return string
     */
    public function buildBadgeHtml(array $attendee): string
    {
        $html = '<h1>' . htmlspecialchars($attendee['first_name'] . ' ' . $attendee['last_name']) . '</h1>';
        $html .= '<p>' . htmlspecialchars($attendee['company'] ?? '') . '</p>';
        return $html;
    }
}