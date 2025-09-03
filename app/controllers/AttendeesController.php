<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RBAC;
use App\Core\Helpers;
use App\Core\CSRF;
use App\Models\Attendee;
use App\Models\Event;

/**
 * Controlador para gestión de asistentes.
 */
class AttendeesController extends Controller
{
    private RBAC $rbac;

    public function __construct()
    {
        parent::__construct();
        $this->rbac = new RBAC();
    }

    public function index(): void
    {
        $this->requireLogin();
        $this->rbac->authorize(['admin', 'coordinador']);
        $model = new Attendee();
        $attendees = $model->all();
        $this->render('attendees/index', compact('attendees'));
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->rbac->authorize(['admin', 'coordinador']);
        $eventModel = new Event();
        $events = $eventModel->all();
        $model = new Attendee();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } else {
                $data = [
                    'event_id'    => (int)($_POST['event_id'] ?? 0),
                    'first_name'  => $_POST['first_name'] ?? '',
                    'last_name'   => $_POST['last_name'] ?? '',
                    'email'       => $_POST['email'] ?? '',
                    'document_id' => $_POST['document_id'] ?? null,
                    'company'     => $_POST['company'] ?? null,
                    'role_label'  => $_POST['role_label'] ?? null,
                    'status'      => 1,
                ];
                $model->create($data);
                Helpers::redirect('/attendees');
            }
        }
        $csrf = CSRF::generate();
        $this->render('attendees/create', compact('events', 'csrf'));
    }
}
