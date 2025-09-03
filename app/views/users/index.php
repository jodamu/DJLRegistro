<?php /* @var array $users */ ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Usuarios</h1>
                </div>
                <div class="col-sm-6">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/users/create" class="btn btn-primary float-end">Nuevo usuario</a>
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
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= App\Core\Helpers::e($user['id']) ?></td>
                                    <td><?= App\Core\Helpers::e($user['name']) ?></td>
                                    <td><?= App\Core\Helpers::e($user['email']) ?></td>
                                    <td><?= App\Core\Helpers::e($user['role']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
