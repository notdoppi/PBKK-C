<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Katalog Produk ShopEase</h1>
        <p class="text-muted mb-0">Temukan produk terbaik sesuai kebutuhan Anda</p>
    </div>
</div>

<!-- Filter & Search Bar -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= site_url('catalog') ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Produk</label>
                <input type="text" name="q" class="form-control" value="<?= esc($filters['q']) ?>" placeholder="Nama atau deskripsi produk...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat['slug']) ?>" <?= $filters['category'] === $cat['slug'] || $filters['category'] === (string) $cat['id_category'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Urutkan</label>
                <select name="sort" class="form-select">
                    <option value="latest" <?= $filters['sort'] === 'latest' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                    <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Nama (A-Z)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Terapkan</button>
                <a href="<?= site_url('catalog') ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Product Grid -->
<div class="row g-4">
    <?php foreach ($products as $p): ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <a href="<?= site_url('product/' . $p['id_product']) ?>">
                    <img src="<?= product_image_url($p['primary_image'] ?? null) ?>"
                         class="card-img-top" alt="<?= esc($p['name']) ?>">
                </a>
                <div class="card-body d-flex flex-column">
                    <div class="mb-1">
                        <span class="badge bg-primary-subtle text-primary"><?= esc($p['category_name']) ?></span>
                        <?php if ((int) $p['stock'] === 0): ?>
                            <span class="badge bg-danger">Stok Habis</span>
                        <?php elseif ((int) $p['stock'] <= 5): ?>
                            <span class="badge bg-warning text-dark">Sisa <?= (int) $p['stock'] ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="h6 fw-bold mb-1">
                        <a href="<?= site_url('product/' . $p['id_product']) ?>" class="text-decoration-none text-dark">
                            <?= esc($p['name']) ?>
                        </a>
                    </h2>
                    <p class="text-primary fw-bold fs-5 mb-2"><?= format_rupiah($p['price']) ?></p>
                    <p class="text-muted small mb-3">Stok: <?= (int) $p['stock'] ?></p>
                    <div class="mt-auto">
                        <a href="<?= site_url('product/' . $p['id_product']) ?>" class="btn btn-primary btn-sm w-100">
                            Detail Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm p-5 text-center">
                <i class="bi bi-search fs-1 text-muted mb-2"></i>
                <h5>Produk tidak ditemukan</h5>
                <p class="text-muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                <div><a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm">Tampilkan Semua Produk</a></div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="mt-4">
    <?= $pager->links('default', 'bootstrap_full') ?>
</div>
<?= $this->endSection() ?>
