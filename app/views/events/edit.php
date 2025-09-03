<?php /* @var array $event */ ?>
<?php /* @var string $csrf */ ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Editar evento</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="">
                        <input type="hidden" name="_csrf" value="<?= App\Core\Helpers::e($csrf) ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= App\Core\Helpers::e($event['name']) ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Fecha inicio</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= App\Core\Helpers::e($event['start_date']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">Fecha fin</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= App\Core\Helpers::e($event['end_date']) ?>" required>
                            </div>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" <?= $event['active'] ? 'checked' : '' ?> >
                            <label class="form-check-label" for="active">Activo</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                        <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/events" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>