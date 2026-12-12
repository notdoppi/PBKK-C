<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin — Toko Online CI4') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fc; }
        .sidebar { min-width: 230px; max-width: 230px; min-height: 100vh; background: #1e1b4b; }
        .sidebar .nav-link { color: rgba(255,255,255,.8); border-radius: .35rem; margin-bottom: .25rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.15); font-weight: 600; }
    </style>
</head>
<body>
<?php $uri = uri_string(); ?>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column text-white">
        <a href="<?= site_url('admin') ?>" class="text-white text-decoration-none fw-bold fs-5 mb-3 px-2"><i class="fas fa-store me-2"></i>Admin Toko</a>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link <?= ($uri === 'admin' || $uri === 'admin/dashboard') ? 'active' : '' ?>" href="<?= site_url('admin') ?>"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link <?= str_starts_with($uri, 'admin/barang') ? 'active' : '' ?>" href="<?= site_url('admin/barang') ?>"><i class="fas fa-boxes me-2"></i>Data Barang</a></li>
            <li class="nav-item"><a class="nav-link <?= str_starts_with($uri, 'admin/invoice') ? 'active' : '' ?>" href="<?= site_url('admin/invoice') ?>"><i class="fas fa-file-invoice me-2"></i>Invoices</a></li>
            <li class="nav-item mt-3"><a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-globe me-2"></i>Lihat Storefront</a></li>
        </ul>
        <div class="mt-auto">
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
        </div>
    </aside>
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><?= esc($title ?? 'Admin') ?></h5>
            <span class="small text-muted"><i class="fas fa-user-shield me-1"></i><?= esc(session()->get('shop_nama') ?? 'Admin') ?></span>
        </header>
        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show"><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
