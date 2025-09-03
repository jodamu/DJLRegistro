<?php /* @var array $events */ ?>
<?php /* @var string $csrf */ ?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Nuevo asistente</h1>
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
                            <label for="event_id" class="form-label">Evento</label>
                            <select name="event_id" id="event_id" class="form-select" required>
                                <?php foreach ($events as $event): ?>
                                    <option value="<?= $event['id'] ?>"><?= App\Core\Helpers::e($event['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Nombre</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Apellido</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="document_id" class="form-label">Documento</label>
                            <input type="text" name="document_id" id="document_id" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="company" class="form-label">Empresa</label>
                            <input type="text" name="company" id="company" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="role_label" class="form-label">Rol/Función</label>
                            <input type="text" name="role_label" id="role_label" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/attendees" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>