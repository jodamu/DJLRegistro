<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RBAC;
use App\Core\Helpers;
use App\Core\CSRF;
use App\Models\Event;

/**
 * Controlador para gestionar eventos.
 */
class EventsController extends Controller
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
        $model = new Event();
        $events = $model->all();
        $this->render('events/index', compact('events'));
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->rbac->authorize(['admin', 'coordinador']);
        $model = new Event();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } else {
                $data = [
                    'name'       => $_POST['name'] ?? '',
                    'start_date' => $_POST['start_date'] ?? '',
                    'end_date'   => $_POST['end_date'] ?? '',
                    'active'     => isset($_POST['active']) ? 1 : 0,
                ];
                $model->create($data);
                Helpers::redirect('/events');
            }
        }
        $csrf = CSRF::generate();
        $this->render('events/create', compact('csrf'));
    }

    public function edit(?int $id = null): void
    {
        $this->requireLogin();
        $this->rbac->authorize(['admin', 'coordinador']);
        $model = new Event();
        $event = $model->find((int)$id);
        if (!$event) {
            http_response_code(404);
            echo 'Evento no encontrado';
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!CSRF::verify($token)) {
                $error = 'Token CSRF inválido';
            } else {
                $data = [
                    'name'       => $_POST['name'] ?? $event['name'],
                    'start_date' => $_POST['start_date'] ?? $event['start_date'],
                    'end_date'   => $_POST['end_date'] ?? $event['end_date'],
                    'active'     => isset($_POST['active']) ? 1 : 0,
                ];
                $model->update((int)$id, $data);
                Helpers::redirect('/events');
            }
        }
        $csrf = CSRF::generate();
        $this->render('events/edit', compact('event', 'csrf'));
    }
}
