<?php

namespace App\Services;

/**
 * Servicio de generación de códigos QR. El objetivo de esta clase es
 * encapsular el proceso de creación de códigos QR. Para una implementación
 * completa podría integrarse con librerías como `endroid/qr-code`.
 */
class QRService
{
    /**
     * Genera un código QR representado como cadena base64.
     * Este método devuelve un marcador de posición que debería
     * ser reemplazado por una implementación real.
     *
     * @param string $data
     * @return string
     */
    public function generate(string $data): string
    {
        // Como placeholder, devolvemos la cadena tal cual
        return base64_encode($data);
    }
}