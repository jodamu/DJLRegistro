<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RBAC;
use App\Models\Event;
use App\Models\Attendee;

/**
 * Muestra indicadores rápidos al usuario autenticado.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        // Recopilar algunas métricas sencillas
        $eventModel = new Event();
        $attendeeModel = new Attendee();
        $eventCount = $eventModel->countAll();
        $attendeeCount = $attendeeModel->countAll();
        $data = [
            'eventCount'    => $eventCount,
            'attendeeCount' => $attendeeCount,
        ];
        $this->render('dashboard/index', $data);
    }
}