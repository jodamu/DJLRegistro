<?php /* @var array $attendees */ ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Asistentes</h1>
                </div>
                <div class="col-sm-6">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/attendees/create" class="btn btn-primary float-end">Nuevo asistente</a>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Evento</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Email</th>
                                <th>Empresa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendees as $attendee): ?>
                                <tr>
                                    <td><?= App\Core\Helpers::e($attendee['id']) ?></td>
                                    <td><?= App\Core\Helpers::e($attendee['event_id']) ?></td>
                                    <td><?= App\Core\Helpers::e($attendee['first_name']) ?></td>
                                    <td><?= App\Core\Helpers::e($attendee['last_name']) ?></td>
                                    <td><?= App\Core\Helpers::e($attendee['email']) ?></td>
                                    <td><?= App\Core\Helpers::e($attendee['company']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>