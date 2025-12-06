<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('dashboard') ?>" class="brand-link">
        <i class="fas fa-industry brand-icon ml-3"></i>
        <span class="brand-text font-weight-light ml-2">Sistem Rejection</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle img-circle elevation-2"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= session()->get('nama_lengkap') ?></a>
                <small class="text-light"><?= ucfirst(str_replace('_', ' ', session()->get('role'))) ?></small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <?php $userRole = session()->get('role'); ?>

                <!-- Dashboard: accessible to all authenticated users -->
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link <?= current_url() == base_url('dashboard') ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Reports: admin, manager_produksi, qa -->
                <?php if (in_array($userRole, ['admin', 'manager_produksi', 'qa'])): ?>
                <li class="nav-header">LAPORAN & ANALISIS</li>
                <li class="nav-item">
                    <a href="<?= base_url('report') ?>" class="nav-link <?= strpos(current_url(), 'report') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Laporan</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Master Data section for admin and manager_produksi -->
                <?php if (in_array($userRole, ['admin', 'manager_produksi', 'staff_produksi'])): ?>
                <li class="nav-header">MASTER DATA</li>

                <!-- Users: admin only -->
                <?php if ($userRole === 'admin'): ?>
                <li class="nav-item">
                    <a href="<?= base_url('users') ?>" class="nav-link <?= strpos(current_url(), 'users') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Manajemen User</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Mesin: all of admin, manager, staff can view list; only admin/manager can edit/delete -->
                <?php if (in_array($userRole, ['admin', 'manager_produksi', 'staff_produksi'])): ?>
                <li class="nav-item">
                    <a href="<?= base_url('mesin') ?>" class="nav-link <?= strpos(current_url(), 'mesin') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>Data Mesin</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Batches: all of admin, manager, staff can view list; only admin/manager can edit/delete -->
                <?php if (in_array($userRole, ['admin', 'manager_produksi', 'staff_produksi'])): ?>
                <li class="nav-item">
                    <a href="<?= base_url('batches') ?>" class="nav-link <?= strpos(current_url(), 'batches') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Data Batch</p>
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>

                <!-- Rejection: admin, manager_produksi, qa -->
                <?php if (in_array($userRole, ['admin', 'manager_produksi', 'qa'])): ?>
                <li class="nav-header">PRODUKSI & QA</li>
                <li class="nav-item">
                    <a href="<?= base_url('rejection') ?>" class="nav-link <?= strpos(current_url(), 'rejection') !== false ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-times-circle"></i>
                        <p>Data Rejection</p>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>