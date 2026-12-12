<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Toko Online CI4') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<?php
$cartItems = session()->get('cart') ?? [];
$cartCount = array_sum(array_column($cartItems, 'qty'));
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-indigo shadow-sm" style="background:#4338ca;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="fas fa-shopping-bag me-2"></i>Toko Online CI4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#shopNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="shopNav">
            <form class="d-flex mx-auto my-2 my-lg-0 w-50" action="<?= site_url('/') ?>" method="get">
                <input class="form-control form-control-sm me-2" type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari produk elektronik, pakaian, olahraga...">
                <button class="btn btn-light btn-sm" type="submit"><i class="fas fa-search"></i></button>
            </form>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="btn btn-warning btn-sm fw-semibold" href="<?= site_url('cart') ?>">
                        <i class="fas fa-shopping-cart me-1"></i>Keranjang <span class="badge bg-dark ms-1"><?= $cartCount ?></span>
                    </a>
                </li>
                <?php if (session()->get('shop_logged_in')): ?>
                    <?php if ((int) session()->get('shop_role_id') === 1): ?>
                        <li class="nav-item"><a href="<?= site_url('admin') ?>" class="btn btn-light btn-sm">Admin Panel</a></li>
                    <?php endif; ?>
                    <li class="nav-item text-white small px-1">Halo, <strong><?= esc(session()->get('shop_nama')) ?></strong></li>
                    <li class="nav-item"><a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-sm">Login</a></li>
                    <li class="nav-item"><a href="<?= site_url('register') ?>" class="btn btn-light btn-sm">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="bg-dark text-white py-3 mt-5">
    <div class="container text-center small">&copy; <?= date('Y') ?> Toko Online CodeIgniter 4 — Latihan 2.2 PBKK</div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
