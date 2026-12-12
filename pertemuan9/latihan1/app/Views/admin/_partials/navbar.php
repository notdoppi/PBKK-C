<nav class="navbar navbar-expand navbar-dark bg-dark px-3 shadow-sm">
    <a class="navbar-brand fw-bold" href="<?= site_url('admin') ?>">
        <i class="fas fa-apple-alt text-success me-2"></i>Tokobuah SBAdmin
    </a>
    <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item me-3">
            <a href="<?= site_url('/') ?>" class="nav-link text-light small"><i class="fas fa-globe me-1"></i>Lihat Situs</a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i><?= esc(session()->get('full_name') ?? 'Admin') ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted">Role: <?= esc(session()->get('role') ?? 'admin') ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= site_url('admin/logout') ?>"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
            </ul>
        </li>
    </ul>
</nav>
