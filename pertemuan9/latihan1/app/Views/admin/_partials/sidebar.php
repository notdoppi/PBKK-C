<?php $uri = uri_string(); ?>
<aside class="sb-sidebar p-3 d-flex flex-column">
    <div class="text-uppercase text-secondary small fw-bold mb-2 px-2">Menu Utama</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($uri === 'admin' || $uri === 'admin/overview') ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
                <i class="fas fa-tachometer-alt me-2"></i>Overview
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= str_starts_with($uri, 'admin/products') ? 'active' : '' ?>" href="<?= site_url('admin/products') ?>">
                <i class="fas fa-boxes me-2"></i>Products (CRUD)
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $uri === 'admin/products/add' ? 'active' : '' ?>" href="<?= site_url('admin/products/add') ?>">
                <i class="fas fa-plus-circle me-2"></i>Tambah Produk
            </a>
        </li>
    </ul>
    <hr class="border-secondary">
    <div class="text-uppercase text-secondary small fw-bold mb-2 px-2">Halaman Publik</div>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>"><i class="fas fa-home me-2"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('about') ?>"><i class="fas fa-info-circle me-2"></i>About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('contact') ?>"><i class="fas fa-envelope me-2"></i>Contact</a></li>
    </ul>
</aside>
