<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/" class="brand-link">
        <span class="brand-text fw-light">DJLEventos</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <?php if (isset($user)): ?>
                    <a href="#" class="d-block">
                        <?= App\Core\Helpers::e($user['name'] ?? '') ?>
                        <small class="text-muted">(<?= App\Core\Helpers::e($user['role_name'] ?? '') ?>)</small>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/dashboard/index" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/events" class="nav-link">
                        <i class="nav-icon fas fa-calendar"></i>
                        <p>Eventos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/attendees" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Asistentes</p>
                    </a>
                </li>
                <!-- Más enlaces de menú pueden añadirse aquí -->
                 <!-- … otros enlaces … -->

<?php if ($role === 'admin'): ?>
<li class="nav-item">
    <a href="<?= rtrim(App\Config\Config::env('BASE_URL'), '/') ?>/users" class="nav-link">
        <i class="nav-icon fas fa-user-cog"></i>
        <p>Usuarios</p>
    </a>
</li>
<?php endif; ?>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>