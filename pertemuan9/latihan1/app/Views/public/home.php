<?= $this->extend('public/_layout') ?>
<?= $this->section('content') ?>
<section class="bg-success bg-gradient text-white py-5">
    <div class="container py-3 text-center">
        <h1 class="display-5 fw-bold">Selamat Datang di Tokobuah</h1>
        <p class="lead mb-4">Implementasi Lengkap Latihan 1 PBKK: Konfigurasi CI4, Routing & Controller, Bootstrap View, SBAdmin Partials, Model CRUD, File Upload, dan Autentikasi User.</p>
        <a href="<?= site_url('admin/login') ?>" class="btn btn-light btn-lg fw-semibold"><i class="fas fa-user-shield me-1"></i>Masuk Admin Panel</a>
    </div>
</section>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Katalog Buah Segar</h2>
        <span class="badge bg-success fs-6"><?= count($products) ?> Produk</span>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $p): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?= base_url('upload/product/' . esc($p['image'])) ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="<?= esc($p['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold"><?= esc($p['name']) ?></h5>
                        <p class="text-success fw-bold fs-5 mb-2">Rp <?= number_format($p['price'], 0, ',', '.') ?></p>
                        <p class="card-text text-muted small flex-grow-1"><?= esc($p['description']) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
