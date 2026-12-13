<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Product Management & Inventory</h3>
        <p class="text-muted mb-0">Kelola katalog produk, galeri gambar, dan ketersediaan stok ShopEase</p>
    </div>
    <a href="<?= site_url('admin/products/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

<!-- Tugas 4: Dashboard Statistik Produk -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Produk</div>
            <div class="fs-4 fw-bold text-primary"><?= $stats['total_products'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Kategori</div>
            <div class="fs-4 fw-bold text-indigo"><?= $stats['total_categories'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Tersedia</div>
            <div class="fs-4 fw-bold text-success"><?= $stats['available'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3">
            <div class="text-muted small">Tidak Tersedia</div>
            <div class="fs-4 fw-bold text-secondary"><?= $stats['unavailable'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= site_url('admin/products?stock_filter=low') ?>" class="text-decoration-none">
            <div class="card stat-card p-3 border-start border-warning border-4">
                <div class="text-muted small">Stok Rendah (&le;5)</div>
                <div class="fs-4 fw-bold text-warning"><?= $stats['low_stock'] ?></div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= site_url('admin/products?stock_filter=empty') ?>" class="text-decoration-none">
            <div class="card stat-card p-3 border-start border-danger border-4">
                <div class="text-muted small">Stok Habis (0)</div>
                <div class="fs-4 fw-bold text-danger"><?= $stats['out_of_stock'] ?></div>
            </div>
        </a>
    </div>
</div>

<!-- Tugas 1 & 3: Pencarian, Filter Kategori, Filter Stok -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= site_url('admin/products') ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Nama Produk</label>
                <input type="text" name="q" class="form-control" value="<?= esc($filters['q']) ?>" placeholder="Masukkan kata kunci...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id_category'] ?>" <?= (string) $filters['category'] === (string) $cat['id_category'] ? 'selected' : '' ?>>
                            <?= esc($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Filter Inventory</label>
                <select name="stock_filter" class="form-select">
                    <option value="">Semua Stok & Status</option>
                    <option value="low" <?= $filters['stock_filter'] === 'low' ? 'selected' : '' ?>>Stok Rendah (1–5)</option>
                    <option value="empty" <?= $filters['stock_filter'] === 'empty' ? 'selected' : '' ?>>Stok Habis (0)</option>
                    <option value="inactive" <?= $filters['stock_filter'] === 'inactive' ? 'selected' : '' ?>>Tidak Tersedia</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> Filter</button>
                <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th style="min-width: 170px;">Stok (Quick Update)</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td>
                        <img src="<?= product_image_url($product['primary_image'] ?? null) ?>"
                             alt="<?= esc($product['name']) ?>" class="thumb-preview">
                    </td>
                    <td>
                        <div class="fw-semibold"><?= esc($product['name']) ?></div>
                        <small class="text-muted"><code><?= esc($product['slug']) ?></code></small>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= esc($product['category_name']) ?></span></td>
                    <td class="fw-semibold"><?= format_rupiah($product['price']) ?></td>
                    <td>
                        <form method="POST" action="<?= site_url('admin/products/stock/' . $product['id_product']) ?>" class="d-flex gap-1 align-items-center">
                            <?= csrf_field() ?>
                            <input type="number" name="stock" min="0" value="<?= (int) $product['stock'] ?>"
                                   class="form-control form-control-sm" style="width: 75px;" aria-label="Stok">
                            <button type="submit" class="btn btn-outline-primary btn-sm" title="Simpan Stok">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        <?php if ((int) $product['stock'] === 0): ?>
                            <span class="badge bg-danger mt-1">Habis</span>
                        <?php elseif ((int) $product['stock'] <= 5): ?>
                            <span class="badge bg-warning text-dark mt-1">Stok Rendah</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product['status'] === 'tersedia'): ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Tidak Tersedia</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?= site_url('admin/products/edit/' . $product['id_product']) ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form method="POST" action="<?= site_url('admin/products/delete/' . $product['id_product']) ?>"
                              class="d-inline" onsubmit="return confirm('Hapus produk ini beserta seluruh gambarnya?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada produk yang cocok dengan filter.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
