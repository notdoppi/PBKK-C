<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Panel Pengelola - ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
<?php
$role = session()->get('role');
$uri  = uri_string();
?>
<nav class="navbar navbar-dark bg-dark px-3 shadow-sm sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarMobile">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand fw-bold mb-0" href="<?= site_url($role === 'operator' ? 'operator' : 'admin') ?>">
            <i class="bi bi-bag-heart-fill text-primary me-1"></i> ShopEase
            <span class="badge bg-primary ms-1 text-uppercase" style="font-size: 0.7rem;"><?= esc($role) ?></span>
        </a>
    </div>
    <div class="d-flex align-items-center gap-3">
        <a href="<?= site_url('/') ?>" class="btn btn-outline-light btn-sm" target="_blank">
            <i class="bi bi-shop me-1"></i> Lihat Toko
        </a>
        <span class="text-light small d-none d-sm-inline">
            <i class="bi bi-person-circle me-1"></i><?= esc(session()->get('name')) ?>
        </span>
        <form action="<?= site_url('logout') ?>" method="post" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Desktop Sidebar -->
        <aside class="col-lg-2 d-none d-lg-block admin-sidebar p-3">
            <?php
            $menu = [
                ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => $role === 'operator' ? 'operator' : 'admin', 'roles' => ['admin', 'operator'], 'exact' => true],
                ['label' => 'Produk & Stok', 'icon' => 'bi-box-seam', 'url' => 'admin/products', 'roles' => ['admin', 'operator']],
                ['label' => 'Kategori', 'icon' => 'bi-tags', 'url' => 'admin/categories', 'roles' => ['admin', 'operator']],
                ['label' => 'Pesanan & Kirim', 'icon' => 'bi-receipt-cutoff', 'url' => 'admin/orders', 'roles' => ['admin', 'operator']],
                ['label' => 'Verifikasi Bayar', 'icon' => 'bi-credit-card-2-front', 'url' => 'admin/payments', 'roles' => ['admin']],
                ['label' => 'Laporan Penjualan', 'icon' => 'bi-bar-chart-line', 'url' => 'admin/reports', 'roles' => ['admin']],
                ['label' => 'Pengguna', 'icon' => 'bi-people', 'url' => 'admin/users', 'roles' => ['admin']],
            ];
            ?>
            <ul class="nav flex-column mt-2">
                <?php foreach ($menu as $item): ?>
                    <?php if (! in_array($role, $item['roles'], true)) continue; ?>
                    <?php
                    $isActive = ! empty($item['exact'])
                        ? ($uri === $item['url'] || $uri === $item['url'] . '/dashboard')
                        : str_starts_with($uri, $item['url']);
                    ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive ? 'active' : '' ?>" href="<?= site_url($item['url']) ?>">
                            <i class="bi <?= $item['icon'] ?> me-2"></i><?= $item['label'] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start bg-dark text-light" tabindex="-1" id="adminSidebarMobile">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Navigasi ShopEase</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav flex-column">
                    <?php foreach ($menu as $item): ?>
                        <?php if (! in_array($role, $item['roles'], true)) continue; ?>
                        <li class="nav-item mb-1">
                            <a class="nav-link text-light" href="<?= site_url($item['url']) ?>">
                                <i class="bi <?= $item['icon'] ?> me-2"></i><?= $item['label'] ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <main class="col-lg-10 py-4 px-lg-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
