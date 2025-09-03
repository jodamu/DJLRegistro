<?php /* @var array $events */ ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Eventos</h1>
                </div>
                <div class="col-sm-6">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/events/create" class="btn btn-primary float-end">Crear evento</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Activo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $event): ?>
                                <tr>
                                    <td><?= App\Core\Helpers::e($event['id']) ?></td>
                                    <td><?= App\Core\Helpers::e($event['name']) ?></td>
                                    <td><?= App\Core\Helpers::e($event['start_date']) ?></td>
                                    <td><?= App\Core\Helpers::e($event['end_date']) ?></td>
                                    <td><?= $event['active'] ? 'Sí' : 'No' ?></td>
                                    <td>
                                        <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/events/edit/<?= $event['id'] ?>" class="btn btn-sm btn-secondary">Editar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>