<?php

namespace App\Services;

use Dompdf\Dompdf;

/**
 * Servicio para generar archivos PDF a partir de HTML utilizando Dompdf.
 */
class PDFService
{
    /**
     * Genera un PDF a partir de una plantilla HTML y devuelve el contenido binario.
     *
     * @param string $html
     * @param string $paper Tamaño de papel (ej. A4, letter)
     * @param string $orientation Orientación (portrait|landscape)
     * @return string Contenido del PDF en binario
     */
    public function render(string $html, string $paper = 'A4', string $orientation = 'portrait'): string
    {
        $dompdf = new Dompdf();
        $dompdf->setPaper($paper, $orientation);
        $dompdf->loadHtml($html);
        $dompdf->render();
        return $dompdf->output();
    }
}