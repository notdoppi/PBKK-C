<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<!-- Hero Banner -->
<section class="hero-banner p-4 p-lg-5 mb-5 shadow-sm">
    <div class="row align-items-center position-relative" style="z-index: 1;">
        <div class="col-lg-7">
            <span class="badge bg-light text-primary fw-semibold mb-3 px-3 py-2 rounded-pill">
                <i class="bi bi-stars me-1"></i> Belanja Online Mudah & Aman
            </span>
            <h1 class="display-5 fw-bold mb-3">Selamat Datang di ShopEase</h1>
            <p class="lead opacity-75 mb-4">
                Temukan produk elektronik, fashion, aksesoris, olahraga, dan kebutuhan rumah tangga terbaik dengan stok real-time dan proses transaksi transparan.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('catalog') ?>" class="btn btn-light text-primary fw-semibold px-4 py-2">
                    <i class="bi bi-grid me-1"></i> Jelajahi Katalog
                </a>
                <?php if (! session()->get('isLoggedIn')): ?>
                    <a href="<?= site_url('register') ?>" class="btn btn-outline-light px-4 py-2">
                        Daftar Akun Gratis
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-end">
            <div class="p-4 bg-white bg-opacity-10 rounded-4 d-inline-block text-start">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <i class="bi bi-shield-check fs-2 text-info"></i>
                    <div>
                        <div class="fw-bold">Transaksi Aman</div>
                        <small class="opacity-75">Verifikasi pembayaran terpantau</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <i class="bi bi-truck fs-2 text-warning"></i>
                    <div>
                        <div class="fw-bold">Pelacakan Pesanan</div>
                        <small class="opacity-75">Update resi & status pengiriman</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-box-seam fs-2 text-success"></i>
                    <div>
                        <div class="fw-bold">Stok Terintegrasi</div>
                        <small class="opacity-75">Katalog selalu akurat & terbaru</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Populer -->
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Kategori Produk</h2>
            <p class="text-muted small mb-0">Pilih kategori sesuai kebutuhan Anda</p>
        </div>
        <a href="<?= site_url('catalog') ?>" class="btn btn-outline-primary btn-sm">Semua Produk</a>
    </div>
    <div class="row g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg">
                <a href="<?= site_url('catalog?category=' . urlencode($cat['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="category-pill p-3 text-center h-100">
                        <i class="bi bi-tag-fill text-primary fs-4 d-block mb-2"></i>
                        <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Produk Terbaru</h2>
            <p class="text-muted small mb-0">Pilihan produk aktif dari katalog ShopEase</p>
        </div>
        <a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm">
            Lihat Katalog Lengkap <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($featuredProducts as $p): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <a href="<?= site_url('product/' . $p['id_product']) ?>">
                        <img src="<?= product_image_url($p['primary_image'] ?? null) ?>"
                             class="card-img-top"
                             alt="<?= esc($p['name']) ?>">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-1">
                            <span class="badge bg-primary-subtle text-primary"><?= esc($p['category_name']) ?></span>
                            <?php if ((int) $p['stock'] === 0): ?>
                                <span class="badge bg-danger">Stok Habis</span>
                            <?php elseif ((int) $p['stock'] <= 5): ?>
                                <span class="badge bg-warning text-dark">Stok Terbatas</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="h6 fw-bold mb-1">
                            <a href="<?= site_url('product/' . $p['id_product']) ?>" class="text-decoration-none text-dark">
                                <?= esc($p['name']) ?>
                            </a>
                        </h3>
                        <p class="text-primary fw-bold fs-5 mb-2"><?= format_rupiah($p['price']) ?></p>
                        <p class="text-muted small mb-3">Stok tersedia: <?= (int) $p['stock'] ?></p>
                        <div class="mt-auto">
                            <a href="<?= site_url('product/' . $p['id_product']) ?>" class="btn btn-outline-primary btn-sm w-100">
                                Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($featuredProducts)): ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada produk tersedia saat ini.</div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
