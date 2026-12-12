<?= view('admin/_partials/head') ?>
<?= view('admin/_partials/navbar') ?>

<div class="d-flex">
    <?= view('admin/_partials/sidebar') ?>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <div class="container-fluid p-4 flex-grow-1">
            <?= view('admin/_partials/breadcrumb', ['breadcrumb' => 'Overview']) ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 sb-card-border-primary">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-uppercase text-primary small fw-bold">Total Produk</div>
                                <div class="h3 fw-bold mb-0"><?= esc($totalProducts) ?></div>
                            </div>
                            <i class="fas fa-boxes fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 sb-card-border-success">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-uppercase text-success small fw-bold">Total Nilai Katalog</div>
                                <div class="h3 fw-bold mb-0">Rp <?= number_format($totalValue, 0, ',', '.') ?></div>
                            </div>
                            <i class="fas fa-coins fa-2x text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 sb-card-border-warning">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-uppercase text-warning small fw-bold">Pengguna Terdaftar</div>
                                <div class="h3 fw-bold mb-0"><?= esc($totalUsers) ?></div>
                            </div>
                            <i class="fas fa-users fa-2x text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-table me-2"></i>Produk Terbaru</span>
                    <a href="<?= site_url('admin/products') ?>" class="btn btn-sm btn-primary">Kelola Semua Produk</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentProducts as $p): ?>
                                <tr>
                                    <td><code><?= esc($p['product_id']) ?></code></td>
                                    <td><img src="<?= base_url('upload/product/' . esc($p['image'])) ?>" width="56" height="42" class="rounded object-fit-cover" alt=""></td>
                                    <td class="fw-semibold"><?= esc($p['name']) ?></td>
                                    <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                    <td class="small text-muted"><?= esc(mb_strimwidth($p['description'], 0, 80, '...')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?= view('admin/_partials/footer') ?>
    </div>
</div>

<?= view('admin/_partials/modal') ?>
<?= view('admin/_partials/js') ?>
