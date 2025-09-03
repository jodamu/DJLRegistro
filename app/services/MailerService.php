<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Config\Config;

/**
 * Servicio para envío de correos electrónicos mediante SMTP usando
 * la biblioteca PHPMailer. Lee la configuración desde variables de
 * entorno definidas en `.env` (SMTP_HOST, SMTP_PORT, etc.).
 */
class MailerService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->setup();
    }

    /**
     * Configura PHPMailer utilizando las variables de entorno.
     */
    private function setup(): void
    {
        $this->mailer->isSMTP();
        $this->mailer->Host       = Config::env('SMTP_HOST');
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = Config::env('SMTP_USER');
        $this->mailer->Password   = Config::env('SMTP_PASS');
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = (int) Config::env('SMTP_PORT', 587);
        $this->mailer->setFrom(Config::env('SMTP_FROM'), 'DJLEventos');
        $this->mailer->isHTML(true);
    }

    /**
     * Envía un correo electrónico sencillo.
     *
     * @param string $to     Destinatario
     * @param string $subject Asunto
     * @param string $body    Contenido HTML
     * @param string $altBody Contenido alternativo en texto plano
     *
     * @return bool
     */
    public function send(string $to, string $subject, string $body, string $altBody = ''): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $body;
            $this->mailer->AltBody = $altBody ?: strip_tags($body);
            return $this->mailer->send();
        } catch (Exception $e) {
            // En un entorno real, registrar el error
            return false;
        }
    }
}